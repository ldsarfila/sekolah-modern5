<?php
/**
 * Student Data Sync dari Portal Siswa
 * Mengambil data siswa dari WordPress Users dengan role 'siswa'
 * dan menyinkronkannya ke table sekolah_siswa
 * 
 * @package Sekolah_Pro
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get all registered student users from WordPress
 * Returns array of user objects with 'siswa' role
 */
function sekolah_get_registered_students() {
    $args = array(
        'role' => 'siswa',
        'orderby' => 'display_name',
        'order' => 'ASC'
    );
    
    $students = new WP_User_Query($args);
    return $students->get_results();
}

/**
 * Sync student from WordPress User to sekolah_siswa table
 * Jika sudah ada, update. Jika belum, insert.
 */
function sekolah_sync_student_from_user($user_id) {
    global $wpdb;
    
    $user = get_userdata($user_id);
    if (!$user || !in_array('siswa', $user->roles)) {
        return false;
    }
    
    $table = $wpdb->prefix . 'sekolah_siswa';
    
    // Check if student already in table
    $existing = $wpdb->get_row($wpdb->prepare(
        "SELECT id FROM $table WHERE user_id = %d",
        $user_id
    ));
    
    // User meta fields
    $student_data = array(
        'user_id' => $user_id,
        'nama_siswa' => $user->display_name,
        'NIS' => get_user_meta($user_id, 'nis', true) ?: '',
        'jenis_kelamin' => get_user_meta($user_id, 'jenis_kelamin', true) ?: '',
        'kelas' => get_user_meta($user_id, 'kelas', true) ?: '',
        'tempat_lahir' => get_user_meta($user_id, 'tempat_lahir', true) ?: '',
        'tanggal_lahir' => get_user_meta($user_id, 'tanggal_lahir', true) ?: null,
        'alamat' => get_user_meta($user_id, 'alamat', true) ?: '',
        'no_hp' => get_user_meta($user_id, 'no_hp', true) ?: '',
        'status' => 'aktif'
    );
    
    // Remove empty fields
    $student_data = array_filter($student_data, function($val) {
        return $val !== '' && $val !== null;
    });
    
    if ($existing) {
        // Update existing
        $wpdb->update(
            $table,
            $student_data,
            array('id' => $existing->id),
            array_fill(0, count($student_data), '%s'),
            array('%d')
        );
        return 'updated';
    } else {
        // Insert new
        $wpdb->insert($table, $student_data);
        return 'inserted';
    }
}

/**
 * Bulk sync all registered students
 * Dijalankan dari admin button click
 */
function sekolah_bulk_sync_students() {
    $registered_students = sekolah_get_registered_students();
    
    $synced = 0;
    $updated = 0;
    $failed = 0;
    
    foreach ($registered_students as $user) {
        $result = sekolah_sync_student_from_user($user->ID);
        if ($result === 'inserted') {
            $synced++;
        } elseif ($result === 'updated') {
            $updated++;
        } else {
            $failed++;
        }
    }
    
    return array(
        'total' => count($registered_students),
        'inserted' => $synced,
        'updated' => $updated,
        'failed' => $failed
    );
}

/**
 * AJAX Handler untuk Sync All Students
 */
add_action('wp_ajax_sekolah_sync_students', function() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized');
    }
    
    check_ajax_referer('sekolah_nonce', 'nonce');
    
    $result = sekolah_bulk_sync_students();
    
    wp_send_json_success($result);
});

/**
 * AJAX Handler untuk Sync Single Student
 */
add_action('wp_ajax_sekolah_sync_single_student', function() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized');
    }
    
    check_ajax_referer('sekolah_nonce', 'nonce');
    
    $user_id = intval($_POST['user_id'] ?? 0);
    if (!$user_id) {
        wp_send_json_error('Invalid user ID');
    }
    
    $result = sekolah_sync_student_from_user($user_id);
    
    if ($result) {
        wp_send_json_success(array('status' => $result));
    } else {
        wp_send_json_error('Failed to sync student');
    }
});

/**
 * Get list of registered students (for display in admin)
 * Returns array with sync status for each user
 */
function sekolah_get_sync_status() {
    global $wpdb;
    
    $registered = sekolah_get_registered_students();
    $table = $wpdb->prefix . 'sekolah_siswa';
    
    $status = array();
    
    foreach ($registered as $user) {
        $in_table = $wpdb->get_row($wpdb->prepare(
            "SELECT id, nama_siswa FROM $table WHERE user_id = %d",
            $user->ID
        ));
        
        $status[] = array(
            'user_id' => $user->ID,
            'user_login' => $user->user_login,
            'display_name' => $user->display_name,
            'user_email' => $user->user_email,
            'synced' => !empty($in_table),
            'synced_name' => $in_table->nama_siswa ?? '-',
            'sync_button' => !empty($in_table) ? 'update' : 'insert'
        );
    }
    
    return $status;
}

/**
 * Display Sync Portal Siswa Panel in Admin
 */
function sekolah_display_sync_panel() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $registered = sekolah_get_registered_students();
    $sync_status = sekolah_get_sync_status();
    
    ?>
    <div style="background: #f0f7ff; padding: 20px; border-radius: 8px; border: 2px solid #0066cc; margin: 20px 0;">
        <h3 style="margin-top: 0; color: #0066cc;">🔄 Sinkronisasi Data dari Portal Siswa</h3>
        
        <p>Ambil data siswa dari <?php echo count($registered); ?> pengguna terdaftar dengan role "Siswa" dan sinkronkan ke Data Siswa Admin.</p>
        
        <button id="btn-sync-all-students" class="button button-primary button-large" style="margin-bottom: 20px;">
            ⚡ Sinkronkan Semua Siswa Sekarang
        </button>
        
        <div id="sync-progress" style="display: none; padding: 15px; background: white; border-radius: 4px; margin-bottom: 15px;">
            <strong>Proses Sinkronisasi...</strong><br>
            <div class="progress" style="height: 20px; background: #ddd; border-radius: 4px; margin-top: 10px;">
                <div id="sync-progress-bar" style="width: 0%; height: 100%; background: #0066cc; border-radius: 4px; transition: width 0.3s;"></div>
            </div>
            <p id="sync-status-text" style="margin-top: 10px; font-size: 14px;">Memulai sinkronisasi...</p>
        </div>
        
        <div id="sync-result" style="display: none; padding: 15px; background: white; border-radius: 4px; border-left: 4px solid #28a745;">
            <strong style="color: #28a745;">✓ Sinkronisasi Selesai!</strong><br>
            <div id="sync-result-text" style="margin-top: 10px; font-size: 14px;"></div>
        </div>
        
        <!-- Registered Students List -->
        <h4 style="margin-top: 30px;">📋 Daftar Pengguna Siswa Terdaftar (<?php echo count($registered); ?>)</h4>
        <div style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; border-radius: 4px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="position: sticky; top: 0; background: #f5f5f5;">
                    <tr style="border-bottom: 1px solid #ddd;">
                        <th style="padding: 10px; text-align: left; width: 30%;">Username</th>
                        <th style="padding: 10px; text-align: left; width: 30%;">Nama Ditampilkan</th>
                        <th style="padding: 10px; text-align: left; width: 25%;">Status Sinkronisasi</th>
                        <th style="padding: 10px; text-align: center; width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sync_status as $status): ?>
                        <tr style="border-bottom: 1px solid #f0f0f0;">
                            <td style="padding: 10px;"><strong><?php echo esc_html($status['user_login']); ?></strong></td>
                            <td style="padding: 10px;"><?php echo esc_html($status['display_name']); ?></td>
                            <td style="padding: 10px;">
                                <?php if ($status['synced']): ?>
                                    <span style="background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 3px; font-size: 12px;">
                                        ✓ Tersinkronisasi (<?php echo esc_html($status['synced_name']); ?>)
                                    </span>
                                <?php else: ?>
                                    <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 3px; font-size: 12px;">
                                        ⟳ Belum Sinkronisasi
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 10px; text-align: center;">
                                <button class="btn-sync-single button button-small" data-user-id="<?php echo esc_attr($status['user_id']); ?>">
                                    Sinkronkan
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
    (function($) {
        const nonce = '<?php echo wp_create_nonce('sekolah_nonce'); ?>';
        
        $('#btn-sync-all-students').on('click', function() {
            const $btn = $(this);
            $btn.prop('disabled', true);
            
            $('#sync-progress').show();
            $('#sync-result').hide();
            
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                data: {
                    action: 'sekolah_sync_students',
                    nonce: nonce
                },
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        $('#sync-status-text').html(
                            '<strong>Hasil Sinkronisasi:</strong><br>' +
                            '✓ Ditambahkan: ' + data.inserted + ' siswa<br>' +
                            '↻ Diperbarui: ' + data.updated + ' siswa<br>' +
                            '✕ Gagal: ' + data.failed + ' siswa<br>' +
                            '<strong>Total: ' + data.total + ' siswa</strong>'
                        );
                        
                        $('#sync-progress').hide();
                        $('#sync-result').show();
                        $('#sync-result-text').html(
                            '✓ Ditambahkan: <strong>' + data.inserted + '</strong> siswa<br>' +
                            '↻ Diperbarui: <strong>' + data.updated + '</strong> siswa<br>' +
                            '✕ Gagal: <strong>' + data.failed + '</strong> siswa<br><br>' +
                            '<em>Total ' + data.total + ' siswa diproses. Silakan refresh halaman untuk melihat perubahan.</em>'
                        );
                        
                        // Auto reload after 3 seconds
                        setTimeout(() => {
                            location.reload();
                        }, 3000);
                    } else {
                        alert('Error: ' + response.data);
                        $btn.prop('disabled', false);
                        $('#sync-progress').hide();
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat sinkronisasi');
                    $btn.prop('disabled', false);
                    $('#sync-progress').hide();
                }
            });
        });
        
        // Single sync button
        $('.btn-sync-single').on('click', function() {
            const userId = $(this).data('user-id');
            const $btn = $(this);
            $btn.prop('disabled', true).text('Proses...');
            
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                data: {
                    action: 'sekolah_sync_single_student',
                    user_id: userId,
                    nonce: nonce
                },
                success: function(response) {
                    if (response.success) {
                        $btn.text('✓ Selesai').css('color', 'green');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        alert('Error: ' + response.data);
                        $btn.prop('disabled', false).text('Sinkronkan');
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan');
                    $btn.prop('disabled', false).text('Sinkronkan');
                }
            });
        });
    })(jQuery);
    </script>
    <?php
}
