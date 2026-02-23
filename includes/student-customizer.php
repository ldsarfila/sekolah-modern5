<?php
/**
 * Student Data Management via Customizer
 * 
 * Provides admin interface to manage student data (add, edit, delete)
 * through WordPress Customizer panel
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Student Management Section to Customizer
 */
function sekolah_customizer_student_data($wp_customize) {
    // Add Panel
    $wp_customize->add_panel('sekolah_student_data', array(
        'title'       => __('🎓 Data Siswa', 'sekolah-pro'),
        'description' => __('Kelola data siswa di sini', 'sekolah-pro'),
        'capability'  => 'manage_options',
        'priority'    => 25,
    ));

    // Add Section: Student Manager
    $wp_customize->add_section('sekolah_student_manager', array(
        'title'       => __('Tambah / Edit Siswa', 'sekolah-pro'),
        'panel'       => 'sekolah_student_data',
        'description' => __('Kelola data siswa sekolah', 'sekolah-pro'),
    ));

    // Add Section: Student List
    $wp_customize->add_section('sekolah_student_list', array(
        'title'       => __('Daftar Siswa', 'sekolah-pro'),
        'panel'       => 'sekolah_student_data',
        'description' => __('Lihat dan hapus data siswa', 'sekolah-pro'),
    ));

    // ===== STUDENT FORM FIELDS =====

    // Student Info Heading
    $wp_customize->add_setting('sekolah_student_form_heading', array(
        'sanitize_callback' => 'sanitize_text_field',
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_form_heading',
            array(
                'label'       => __('📝 Form Input Siswa', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'hidden',
            )
        )
    );

    // NIS Field
    $wp_customize->add_setting('sekolah_student_nis', array(
        'sanitize_callback' => 'sanitize_text_field',
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_nis',
            array(
                'label'       => __('Nomor Induk Siswa (NIS)', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'text',
                'input_attrs' => array(
                    'placeholder' => '001234567',
                ),
            )
        )
    );

    // Student Name
    $wp_customize->add_setting('sekolah_student_name', array(
        'sanitize_callback' => 'sanitize_text_field',
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_name',
            array(
                'label'       => __('Nama Siswa', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'text',
                'input_attrs' => array(
                    'placeholder' => 'Masukkan nama lengkap siswa',
                ),
            )
        )
    );

    // Gender
    $wp_customize->add_setting('sekolah_student_gender', array(
        'sanitize_callback' => 'sanitize_text_field',
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_gender',
            array(
                'label'       => __('Jenis Kelamin', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'select',
                'choices'     => array(
                    ''     => __('Pilih Jenis Kelamin', 'sekolah-pro'),
                    'L'    => __('Laki-laki', 'sekolah-pro'),
                    'P'    => __('Perempuan', 'sekolah-pro'),
                ),
            )
        )
    );

    // Class Selection
    $wp_customize->add_setting('sekolah_student_class', array(
        'sanitize_callback' => 'sanitize_text_field',
        'type' => 'option',
    ));
    
    $classes = array('' => __('Pilih Kelas', 'sekolah-pro'));
    foreach (sekolah_get_valid_classes() as $class) {
        $classes[$class] = $class;
    }
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_class',
            array(
                'label'       => __('Kelas', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'select',
                'choices'     => $classes,
            )
        )
    );

    // Birth Place
    $wp_customize->add_setting('sekolah_student_birth_place', array(
        'sanitize_callback' => 'sanitize_text_field',
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_birth_place',
            array(
                'label'       => __('Tempat Lahir', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'text',
                'input_attrs' => array(
                    'placeholder' => 'misal: Jakarta',
                ),
            )
        )
    );

    // Birth Date
    $wp_customize->add_setting('sekolah_student_birth_date', array(
        'sanitize_callback' => 'sanitize_text_field',
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_birth_date',
            array(
                'label'       => __('Tanggal Lahir', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'text',
                'input_attrs' => array(
                    'type'        => 'date',
                    'placeholder' => 'YYYY-MM-DD',
                ),
            )
        )
    );

    // Address
    $wp_customize->add_setting('sekolah_student_address', array(
        'sanitize_callback' => 'sanitize_textarea_field',
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_address',
            array(
                'label'       => __('Alamat', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'textarea',
                'input_attrs' => array(
                    'placeholder' => 'Masukkan alamat lengkap siswa',
                ),
            )
        )
    );

    // Phone Number
    $wp_customize->add_setting('sekolah_student_phone', array(
        'sanitize_callback' => 'sanitize_text_field',
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_phone',
            array(
                'label'       => __('Nomor HP / Telepon', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'text',
                'input_attrs' => array(
                    'placeholder' => '08xxxxxxxxxx',
                ),
            )
        )
    );

    // Status
    $wp_customize->add_setting('sekolah_student_status', array(
        'sanitize_callback' => 'sanitize_text_field',
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_status',
            array(
                'label'       => __('Status', 'sekolah-pro'),
                'section'     => 'sekolah_student_manager',
                'type'        => 'select',
                'choices'     => array(
                    ''           => __('Pilih Status', 'sekolah-pro'),
                    'aktif'      => __('Aktif', 'sekolah-pro'),
                    'lulus'      => __('Lulus', 'sekolah-pro'),
                    'pindah'     => __('Pindah', 'sekolah-pro'),
                    'keluar'     => __('Keluar', 'sekolah-pro'),
                ),
            )
        )
    );

    // ===== SUBMIT BUTTON (Custom HTML) =====
    $wp_customize->add_setting('sekolah_student_submit_button', array(
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_submit_button',
            array(
                'label'   => __('Action', 'sekolah-pro'),
                'section' => 'sekolah_student_manager',
                'type'    => 'hidden',
            )
        )
    );

    // ===== STUDENT LIST SECTION =====
    $wp_customize->add_setting('sekolah_student_list_display', array(
        'type' => 'option',
    ));
    
    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'sekolah_student_list_display',
            array(
                'label'   => __('📋 Daftar Siswa Terdaftar', 'sekolah-pro'),
                'section' => 'sekolah_student_list',
                'type'    => 'hidden',
            )
        )
    );
}

add_action('customize_register', 'sekolah_customizer_student_data');

/**
 * AJAX Handler untuk Save Student Data
 */
add_action('wp_ajax_sekolah_save_student', function() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(__('Unauthorized access', 'sekolah-pro'));
    }

    check_ajax_referer('sekolah_student_nonce');

    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_siswa';

    // Sanitize inputs
    $nis = sanitize_text_field($_POST['nis'] ?? '');
    $nama_siswa = sanitize_text_field($_POST['nama_siswa'] ?? '');
    $jenis_kelamin = sanitize_text_field($_POST['jenis_kelamin'] ?? '');
    $kelas = sanitize_text_field($_POST['kelas'] ?? '');
    $tempat_lahir = sanitize_text_field($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir = sanitize_text_field($_POST['tanggal_lahir'] ?? '');
    $alamat = sanitize_textarea_field($_POST['alamat'] ?? '');
    $no_hp = sanitize_text_field($_POST['no_hp'] ?? '');
    $status = sanitize_text_field($_POST['status'] ?? 'aktif');
    $student_id = intval($_POST['student_id'] ?? 0);

    // Validation
    if (empty($nis) || empty($nama_siswa) || empty($kelas)) {
        wp_send_json_error(__('NIS, Nama Siswa, dan Kelas harus diisi', 'sekolah-pro'));
    }

    // Normalize kelas
    $kelas = sekolah_normalize_class($kelas);
    if (!sekolah_is_valid_class($kelas)) {
        wp_send_json_error(__('Format kelas tidak valid', 'sekolah-pro'));
    }

    // Check if updating or creating
    if ($student_id > 0) {
        // UPDATE
        $updated = $wpdb->update(
            $table,
            array(
                'NIS'             => $nis,
                'nama_siswa'      => $nama_siswa,
                'jenis_kelamin'   => $jenis_kelamin,
                'kelas'           => $kelas,
                'tempat_lahir'    => $tempat_lahir,
                'tanggal_lahir'   => $tanggal_lahir,
                'alamat'          => $alamat,
                'no_hp'           => $no_hp,
                'status'          => $status,
            ),
            array('id' => $student_id),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );

        if ($updated !== false) {
            wp_send_json_success(array(
                'message' => __('Data siswa berhasil diperbarui', 'sekolah-pro'),
                'student_id' => $student_id,
            ));
        } else {
            wp_send_json_error(__('Gagal memperbarui data siswa', 'sekolah-pro'));
        }
    } else {
        // CREATE - Check if NIS already exists
        $existing = $wpdb->get_var(
            $wpdb->prepare("SELECT id FROM $table WHERE NIS = %s", $nis)
        );

        if ($existing) {
            wp_send_json_error(__('NIS sudah terdaftar', 'sekolah-pro'));
        }

        // Insert new student
        $inserted = $wpdb->insert(
            $table,
            array(
                'NIS'             => $nis,
                'nama_siswa'      => $nama_siswa,
                'jenis_kelamin'   => $jenis_kelamin,
                'kelas'           => $kelas,
                'tempat_lahir'    => $tempat_lahir,
                'tanggal_lahir'   => $tanggal_lahir,
                'alamat'          => $alamat,
                'no_hp'           => $no_hp,
                'status'          => $status,
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );

        if ($inserted) {
            wp_send_json_success(array(
                'message' => __('Data siswa berhasil ditambahkan', 'sekolah-pro'),
                'student_id' => $wpdb->insert_id,
            ));
        } else {
            wp_send_json_error(__('Gagal menambahkan data siswa', 'sekolah-pro'));
        }
    }
});

add_action('wp_ajax_nopriv_sekolah_save_student', function() {
    wp_send_json_error(__('Unauthorized', 'sekolah-pro'));
});

/**
 * AJAX Handler untuk Get Student List
 */
add_action('wp_ajax_sekolah_get_students', function() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(__('Unauthorized access', 'sekolah-pro'));
    }

    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_siswa';

    // Get the actual name column in database
    $name_column = sekolah_get_student_name_column();

    $students = $wpdb->get_results(
        "SELECT * FROM $table ORDER BY $name_column ASC"
    );

    if ($students) {
        wp_send_json_success($students);
    } else {
        wp_send_json_error(__('Tidak ada data siswa', 'sekolah-pro'));
    }
});

add_action('wp_ajax_nopriv_sekolah_get_students', function() {
    wp_send_json_error(__('Unauthorized', 'sekolah-pro'));
});

/**
 * AJAX Handler untuk Delete Student
 */
add_action('wp_ajax_sekolah_delete_student', function() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(__('Unauthorized access', 'sekolah-pro'));
    }

    check_ajax_referer('sekolah_student_nonce');

    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_siswa';

    $student_id = intval($_POST['student_id'] ?? 0);

    if (!$student_id) {
        wp_send_json_error(__('ID Siswa tidak valid', 'sekolah-pro'));
    }

    $deleted = $wpdb->delete(
        $table,
        array('id' => $student_id),
        array('%d')
    );

    if ($deleted) {
        wp_send_json_success(__('Data siswa berhasil dihapus', 'sekolah-pro'));
    } else {
        wp_send_json_error(__('Gagal menghapus data siswa', 'sekolah-pro'));
    }
});

add_action('wp_ajax_nopriv_sekolah_delete_student', function() {
    wp_send_json_error(__('Unauthorized', 'sekolah-pro'));
});

/**
 * AJAX Handler untuk Get Single Student (untuk edit)
 */
add_action('wp_ajax_sekolah_get_student', function() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(__('Unauthorized access', 'sekolah-pro'));
    }

    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_siswa';

    $student_id = intval($_POST['student_id'] ?? 0);

    if (!$student_id) {
        wp_send_json_error(__('ID Siswa tidak valid', 'sekolah-pro'));
    }

    $student = $wpdb->get_row(
        $wpdb->prepare("SELECT * FROM $table WHERE id = %d", $student_id)
    );

    if ($student) {
        wp_send_json_success($student);
    } else {
        wp_send_json_error(__('Data siswa tidak ditemukan', 'sekolah-pro'));
    }
});

add_action('wp_ajax_nopriv_sekolah_get_student', function() {
    wp_send_json_error(__('Unauthorized', 'sekolah-pro'));
});
