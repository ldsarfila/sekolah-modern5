<?php
/**
 * Admin Page untuk Input Jadwal Pelajaran
 *
 * @package Sekolah_Pro
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;
$table_name = $wpdb->prefix . 'sekolah_jadwal_mengajar';
$message = '';
$error = '';

// Handle form submission
if (isset($_POST['submit_jadwal']) && check_admin_referer('sekolah_jadwal_action', 'sekolah_jadwal_nonce')) {
    
    $hari = sanitize_text_field($_POST['hari']);
    $jam = sanitize_text_field($_POST['jam']);
    $kelas = sanitize_text_field($_POST['kelas']);
    $mata_pelajaran = sanitize_text_field($_POST['mata_pelajaran']);
    $ruang = sanitize_text_field($_POST['ruang']);
    
    if (!empty($hari) && !empty($jam) && !empty($kelas) && !empty($mata_pelajaran)) {
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'hari' => $hari,
                'jam' => $jam,
                'kelas' => $kelas,
                'mata_pelajaran' => $mata_pelajaran,
                'ruang' => $ruang
            ),
            array('%s', '%s', '%s', '%s', '%s')
        );
        
        if ($result) {
            $message = 'Jadwal berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan jadwal: ' . $wpdb->last_error;
        }
    } else {
        $error = 'Harap isi semua field yang wajib (Hari, Jam, Kelas, Mata Pelajaran)';
    }
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete']) && check_admin_referer('delete_jadwal_' . $_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $result = $wpdb->delete($table_name, array('id' => $delete_id), array('%d'));
    
    if ($result) {
        $message = 'Jadwal berhasil dihapus!';
        echo '<script>window.location.href="?page=sekolah-jadwal-pelajaran&message=deleted";</script>';
        exit;
    }
}

// Get all jadwal
$jadwal = $wpdb->get_results("SELECT * FROM $table_name ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jam ASC");
?>

<div class="wrap">
    <h1 class="wp-heading-inline"><?php echo esc_html__('Jadwal Pelajaran', 'sekolah-pro'); ?></h1>
    
    <?php if ($message): ?>
        <div class="notice notice-success is-dismissible">
            <p><?php echo esc_html($message); ?></p>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="notice notice-error is-dismissible">
            <p><?php echo esc_html($error); ?></p>
        </div>
    <?php endif; ?>
    
    <!-- Form Input Jadwal -->
    <div class="card" style="max-width: 100%; margin-top: 20px; padding: 20px;">
        <h2>Tambah Jadwal Baru</h2>
        <form method="post" action="">
            <?php wp_nonce_field('sekolah_jadwal_action', 'sekolah_jadwal_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="hari">Hari *</label></th>
                    <td>
                        <select name="hari" id="hari" required style="min-width: 150px;">
                            <option value="">Pilih Hari</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="jam">Jam Ke- *</label></th>
                    <td>
                        <select name="jam" id="jam" required style="min-width: 150px;">
                            <option value="">Pilih Jam</option>
                            <option value="1">Jam 1 (07:30 - 08:30)</option>
                            <option value="2">Jam 2 (08:30 - 09:30)</option>
                            <option value="3">Jam 3 (09:45 - 10:45)</option>
                            <option value="4">Jam 4 (10:45 - 11:45)</option>
                            <option value="5">Jam 5 (12:30 - 13:30)</option>
                            <option value="6">Jam 6 (13:30 - 14:30)</option>
                        </select>
                        <p class="description">Pilih jam pelajaran (1-6)</p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="kelas">Kelas *</label></th>
                    <td>
                        <select name="kelas" id="kelas" required style="min-width: 200px;">
                            <option value="">Pilih Kelas</option>
                            <option value="VII-A">VII-A</option>
                            <option value="VII-B">VII-B</option>
                            <option value="VII-C">VII-C</option>
                            <option value="VIII-A">VIII-A</option>
                            <option value="VIII-B">VIII-B</option>
                            <option value="VIII-C">VIII-C</option>
                            <option value="IX-A">IX-A</option>
                            <option value="IX-B">IX-B</option>
                            <option value="IX-C">IX-C</option>
                        </select>
                        <p class="description">Pilih kelas (SMP)</p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="mata_pelajaran">Mata Pelajaran *</label></th>
                    <td>
                        <select name="mata_pelajaran" id="mata_pelajaran" required style="min-width: 250px;">
                            <option value="">Pilih Mata Pelajaran</option>
                            <option value="Pendidikan Agama">Pendidikan Agama</option>
                            <option value="Pendidikan Pancasila">Pendidikan Pancasila</option>
                            <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                            <option value="Matematika">Matematika</option>
                            <option value="IPA">IPA</option>
                            <option value="IPS">IPS</option>
                            <option value="Bahasa Inggris">Bahasa Inggris</option>
                            <option value="PJOK">PJOK</option>
                            <option value="Informatika">Informatika</option>
                            <option value="Seni Budaya">Seni Budaya</option>
                            <option value="Prakarya">Prakarya</option>
                            <option value="Bahasa Daerah">Bahasa Daerah</option>
                        </select>
                        <p class="description">Pilih mata pelajaran atau ketik manual</p>
                        <input type="text" name="mata_pelajaran_manual" id="mata_pelajaran_manual" class="regular-text" style="margin-top: 5px;" placeholder="Atau ketik manual...">
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="ruang">Ruang</label></th>
                    <td>
                        <select name="ruang" id="ruang" style="min-width: 150px;">
                            <option value="">Pilih Ruang</option>
                            <option value="Ruang 1">Ruang 1</option>
                            <option value="Ruang 2">Ruang 2</option>
                            <option value="Ruang 3">Ruang 3</option>
                            <option value="Ruang 4">Ruang 4</option>
                            <option value="Ruang 5">Ruang 5</option>
                            <option value="Lab IPA">Lab IPA</option>
                            <option value="Lab Komputer">Lab Komputer</option>
                            <option value="Perpustakaan">Perpustakaan</option>
                            <option value="Aula">Aula</option>
                            <option value="Lapangan">Lapangan</option>
                        </select>
                        <p class="description">Pilih ruang (opsional)</p>
                    </td>
                </tr>
            </table>
            
            <p class="submit">
                <button type="submit" name="submit_jadwal" class="button button-primary">Simpan Jadwal</button>
            </p>
        </form>
    </div>
    
    <!-- Daftar Jadwal -->
    <div class="card" style="max-width: 100%; margin-top: 20px; padding: 20px;">
        <h2>Daftar Jadwal Pelajaran</h2>
        
        <?php if (empty($jadwal)): ?>
            <p>Belum ada jadwal pelajaran. Silakan tambahkan jadwal baru.</p>
        <?php else: ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th width="10%">Hari</th>
                        <th width="10%">Jam</th>
                        <th width="15%">Kelas</th>
                        <th width="30%">Mata Pelajaran</th>
                        <th width="15%">Ruang</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $current_hari = '';
                    foreach ($jadwal as $j): 
                        // Group by hari
                        if ($current_hari !== $j->hari):
                            $current_hari = $j->hari;
                        endif;
                    ?>
                        <tr>
                            <td>
                                <strong><?php echo esc_html($j->hari); ?></strong>
                            </td>
                            <td><?php echo esc_html($j->jam); ?></td>
                            <td><?php echo esc_html($j->kelas); ?></td>
                            <td><?php echo esc_html($j->mata_pelajaran); ?></td>
                            <td><?php echo esc_html($j->ruang ?: '-'); ?></td>
                            <td>
                                <a href="#" class="button button-small edit-jadwal" data-id="<?php echo $j->id; ?>">Edit</a>
                                <a href="<?php echo wp_nonce_url('?page=sekolah-jadwal-pelajaran&delete=' . $j->id, 'delete_jadwal_' . $j->id); ?>" 
                                   class="button button-small button-link-delete" 
                                   onclick="return confirm('Yakin ingin menghapus jadwal ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Handle manual input for mata pelajaran
    $('#mata_pelajaran_manual').on('input', function() {
        if ($(this).val()) {
            $('#mata_pelajaran').prop('disabled', true).val('');
        } else {
            $('#mata_pelajaran').prop('disabled', false);
        }
    });
    
    $('#mata_pelajaran').on('change', function() {
        if ($(this).val()) {
            $('#mata_pelajaran_manual').prop('disabled', true).val('');
        } else {
            $('#mata_pelajaran_manual').prop('disabled', false);
        }
    });
    
    // Handle form submission - combine mata pelajaran values
    $('form').on('submit', function() {
        var mapelSelect = $('#mata_pelajaran').val();
        var mapelManual = $('#mata_pelajaran_manual').val();
        
        if (mapelManual) {
            $('<input>').attr({
                type: 'hidden',
                name: 'mata_pelajaran',
                value: mapelManual
            }).appendTo(this);
        } else if (!mapelSelect) {
            alert('Harap pilih atau isi mata pelajaran');
            return false;
        }
        
        return true;
    });
});
</script>

<style>
.card {
    background: #fff;
    border: 1px solid #ccd0d4;
    border-radius: 4px;
    box-shadow: 0 1px 1px rgba(0,0,0,.04);
}
.wp-list-table th {
    font-weight: 600;
}
.wp-list-table td {
    vertical-align: middle;
}
.button-link-delete {
    color: #a00 !important;
    border-color: #a00 !important;
}
.button-link-delete:hover {
    background: #a00 !important;
    color: #fff !important;
    border-color: #a00 !important;
}
</style>