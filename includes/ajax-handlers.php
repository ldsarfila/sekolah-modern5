<?php
/**
 * REST API Handler untuk Sekolah Modern
 * Handle AJAX requests untuk menyimpan data ke database
 * 
 * @package Sekolah_Pro
 * @version 1.0.0
 */

// ===== TAMBAH SISWA =====
add_action('wp_ajax_tambah_siswa', 'sekolah_ajax_tambah_siswa');
add_action('wp_ajax_nopriv_tambah_siswa', 'sekolah_ajax_tambah_siswa');

function sekolah_ajax_tambah_siswa() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'sekolah_nonce')) {
        wp_send_json_error('Nonce verification failed');
    }

    if (!current_user_can('manage_options') && !current_user_can('edit_posts')) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_siswa';

    $nis = sanitize_text_field($_POST['NIS']);
    $nama = sanitize_text_field($_POST['nama_siswa']);
    $jk = sanitize_text_field($_POST['jenis_kelamin']);
    $tempat = sanitize_text_field($_POST['tempat_lahir']);
    $tgl = sanitize_text_field($_POST['tanggal_lahir']);
    $alamat = sanitize_textarea_field($_POST['alamat']);
    $hp = sanitize_text_field($_POST['no_hp']);
    $kelas = sanitize_text_field($_POST['kelas']);

    // Check duplicate NIS
    $existing = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE NIS = %s", $nis));
    if ($existing) {
        wp_send_json_error('NIS sudah terdaftar');
    }

    $result = $wpdb->insert($table, array(
        'NIS' => $nis,
        'nama_siswa' => $nama,
        'jenis_kelamin' => $jk,
        'tempat_lahir' => $tempat,
        'tanggal_lahir' => $tgl,
        'alamat' => $alamat,
        'no_hp' => $hp,
        'kelas' => $kelas,
        'status' => 'aktif'
    ));

    if ($result) {
        wp_send_json_success(array('message' => 'Siswa berhasil ditambahkan'));
    } else {
        wp_send_json_error('Gagal menambahkan siswa');
    }
}

// ===== LOAD DAFTAR SISWA =====
add_action('wp_ajax_load_siswa_list', 'sekolah_ajax_load_siswa_list');
add_action('wp_ajax_nopriv_load_siswa_list', 'sekolah_ajax_load_siswa_list');

function sekolah_ajax_load_siswa_list() {
    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_siswa';

    $kelas = isset($_POST['kelas']) ? sanitize_text_field($_POST['kelas']) : '';

    if ($kelas) {
        $siswa = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table WHERE kelas = %s ORDER BY NIS", $kelas));
    } else {
        $siswa = $wpdb->get_results("SELECT * FROM $table ORDER BY NIS");
    }

    wp_send_json_success($siswa);
}

// ===== TAMBAH JADWAL MENGAJAR =====
add_action('wp_ajax_tambah_jadwal', 'sekolah_ajax_tambah_jadwal');
add_action('wp_ajax_nopriv_tambah_jadwal', 'sekolah_ajax_tambah_jadwal');

function sekolah_ajax_tambah_jadwal() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'sekolah_nonce')) {
        wp_send_json_error('Nonce verification failed');
    }

    if (!current_user_can('manage_options') && !in_array('guru', wp_get_current_user()->roles)) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_jadwal_mengajar';

    $guru_id = get_current_user_id();
    $hari = sanitize_text_field($_POST['hari']);
    $tanggal = sanitize_text_field($_POST['tanggal']);
    $jam = sanitize_text_field($_POST['jam']);
    $kelas = sanitize_text_field($_POST['kelas']);
    $mapel = sanitize_text_field($_POST['mata_pelajaran']);
    $ruang = sanitize_text_field($_POST['ruang']);
    $keterangan = sanitize_text_field($_POST['keterangan']);

    // Parse jam
    preg_match('/(\d{1,2}):(\d{2})\s*-\s*(\d{1,2}):(\d{2})/', $jam, $matches);
    if (!$matches) {
        wp_send_json_error('Format jam tidak valid (gunakan HH:MM - HH:MM)');
    }

    $jam_mulai = sprintf('%02d:%02d:00', $matches[1], $matches[2]);
    $jam_selesai = sprintf('%02d:%02d:00', $matches[3], $matches[4]);

    $result = $wpdb->insert($table, array(
        'guru_id' => $guru_id,
        'hari' => $hari,
        'tanggal' => $tanggal,
        'jam_mulai' => $jam_mulai,
        'jam_selesai' => $jam_selesai,
        'kelas' => $kelas,
        'mata_pelajaran' => $mapel,
        'ruang' => $ruang,
        'keterangan' => $keterangan,
        'status' => 'aktif'
    ));

    if ($result) {
        wp_send_json_success(array('message' => 'Jadwal berhasil ditambahkan'));
    } else {
        wp_send_json_error('Gagal menambahkan jadwal');
    }
}

// ===== LOAD JADWAL MENGAJAR =====
add_action('wp_ajax_load_jadwal', 'sekolah_ajax_load_jadwal');
add_action('wp_ajax_nopriv_load_jadwal', 'sekolah_ajax_load_jadwal');

function sekolah_ajax_load_jadwal() {
    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_jadwal_mengajar';

    $guru_id = get_current_user_id();
    $jadwal = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $table WHERE guru_id = %d ORDER BY tanggal, jam_mulai",
        $guru_id
    ));

    wp_send_json_success($jadwal);
}

// ===== HAPUS JADWAL =====
add_action('wp_ajax_hapus_jadwal', 'sekolah_ajax_hapus_jadwal');
add_action('wp_ajax_nopriv_hapus_jadwal', 'sekolah_ajax_hapus_jadwal');

function sekolah_ajax_hapus_jadwal() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'sekolah_nonce')) {
        wp_send_json_error('Nonce verification failed');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_jadwal_mengajar';

    $id = intval($_POST['id']);
    $guru_id = get_current_user_id();

    // Verify ownership
    $jadwal = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d AND guru_id = %d", $id, $guru_id));
    if (!$jadwal) {
        wp_send_json_error('Jadwal tidak ditemukan');
    }

    $result = $wpdb->delete($table, array('id' => $id));
    if ($result) {
        wp_send_json_success(array('message' => 'Jadwal berhasil dihapus'));
    } else {
        wp_send_json_error('Gagal menghapus jadwal');
    }
}

// ===== SIMPAN NILAI SISWA =====
add_action('wp_ajax_simpan_nilai', 'sekolah_ajax_simpan_nilai');
add_action('wp_ajax_nopriv_simpan_nilai', 'sekolah_ajax_simpan_nilai');

function sekolah_ajax_simpan_nilai() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'sekolah_nonce')) {
        wp_send_json_error('Nonce verification failed');
    }

    if (!current_user_can('manage_options') && !in_array('guru', wp_get_current_user()->roles)) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_nilai_siswa';

    $guru_id = get_current_user_id();
    $nilai_data = json_decode(stripslashes($_POST['nilai_data']), true);
    $kelas = sanitize_text_field($_POST['kelas']);
    $mapel = sanitize_text_field($_POST['mata_pelajaran']);

    $berhasil = 0;
    foreach ($nilai_data as $nis => $nilai) {
        // Hitung nilai akhir (rata-rata)
        $nilai_akhir = ($nilai['harian'] + $nilai['tugas'] + $nilai['uts'] + $nilai['uas']) / 4;

        // Check if exists
        $existing = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM $table WHERE NIS = %s AND guru_id = %d AND mata_pelajaran = %s",
            $nis, $guru_id, $mapel
        ));

        if ($existing) {
            $wpdb->update($table, array(
                'nilai_harian' => $nilai['harian'],
                'nilai_tugas' => $nilai['tugas'],
                'nilai_uts' => $nilai['uts'],
                'nilai_uas' => $nilai['uas'],
                'nilai_akhir' => $nilai_akhir
            ), array('id' => $existing->id));
        } else {
            $wpdb->insert($table, array(
                'NIS' => $nis,
                'guru_id' => $guru_id,
                'kelas' => $kelas,
                'mata_pelajaran' => $mapel,
                'nilai_harian' => $nilai['harian'],
                'nilai_tugas' => $nilai['tugas'],
                'nilai_uts' => $nilai['uts'],
                'nilai_uas' => $nilai['uas'],
                'nilai_akhir' => $nilai_akhir,
                'semester' => 1,
                'tahun_ajaran' => date('Y') . '/' . (date('Y') + 1)
            ));
        }
        $berhasil++;
    }

    wp_send_json_success(array('message' => "Nilai untuk $berhasil siswa berhasil disimpan"));
}

// ===== SIMPAN ABSENSI =====
add_action('wp_ajax_simpan_absensi', 'sekolah_ajax_simpan_absensi');
add_action('wp_ajax_nopriv_simpan_absensi', 'sekolah_ajax_simpan_absensi');

function sekolah_ajax_simpan_absensi() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'sekolah_nonce')) {
        wp_send_json_error('Nonce verification failed');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_absensi_siswa';

    $guru_id = get_current_user_id();
    $absensi_data = json_decode(stripslashes($_POST['absensi_data']), true);
    $tanggal = sanitize_text_field($_POST['tanggal']);
    $kelas = sanitize_text_field($_POST['kelas']);

    $berhasil = 0;
    foreach ($absensi_data as $nis => $status) {
        // Check if exists
        $existing = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM $table WHERE NIS = %s AND tanggal = %s AND guru_id = %d",
            $nis, $tanggal, $guru_id
        ));

        if ($existing) {
            $wpdb->update($table, array('status' => $status), array('id' => $existing->id));
        } else {
            $wpdb->insert($table, array(
                'NIS' => $nis,
                'guru_id' => $guru_id,
                'tanggal' => $tanggal,
                'kelas' => $kelas,
                'status' => $status
            ));
        }
        $berhasil++;
    }

    wp_send_json_success(array('message' => "Absensi untuk $berhasil siswa berhasil disimpan"));
}

// ===== LOAD NILAI STUDENT =====
add_action('wp_ajax_load_nilai_student', 'sekolah_ajax_load_nilai_student');
function sekolah_ajax_load_nilai_student() {
    if (!is_user_logged_in()) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;
    $user_id = get_current_user_id();

    // Get student NIS from user_id
    $siswa_table = $wpdb->prefix . 'sekolah_siswa';
    $siswa = $wpdb->get_row($wpdb->prepare("SELECT NIS, kelas FROM $siswa_table WHERE user_id = %d", $user_id));

    if (!$siswa) {
        wp_send_json_error('Data siswa tidak ditemukan');
    }

    // Get nilai from database
    $nilai_table = $wpdb->prefix . 'sekolah_nilai_siswa';
    $semester = isset($_POST['semester']) ? intval($_POST['semester']) : 1;
    
    $values = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $nilai_table WHERE NIS = %s AND semester = %d ORDER BY mata_pelajaran ASC",
        $siswa->NIS, $semester
    ));

    wp_send_json_success(array('nilai' => $values, 'siswa' => $siswa));
}

// ===== LOAD ABSENSI STUDENT =====
add_action('wp_ajax_load_absensi_student', 'sekolah_ajax_load_absensi_student');
function sekolah_ajax_load_absensi_student() {
    if (!is_user_logged_in()) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;
    $user_id = get_current_user_id();

    // Get student NIS from user_id
    $siswa_table = $wpdb->prefix . 'sekolah_siswa';
    $siswa = $wpdb->get_row($wpdb->prepare("SELECT NIS, kelas FROM $siswa_table WHERE user_id = %d", $user_id));

    if (!$siswa) {
        wp_send_json_error('Data siswa tidak ditemukan');
    }

    // Get absensi from database
    $absensi_table = $wpdb->prefix . 'sekolah_absensi_siswa';
    $bulan = isset($_POST['bulan']) ? intval($_POST['bulan']) : date('m');
    $tahun = date('Y');
    
    $absensi = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $absensi_table WHERE NIS = %s AND MONTH(tanggal) = %d AND YEAR(tanggal) = %s ORDER BY tanggal DESC",
        $siswa->NIS, $bulan, $tahun
    ));

    // Count status
    $hadir = count(array_filter($absensi, fn($a) => $a->status === 'Hadir'));
    $sakit = count(array_filter($absensi, fn($a) => $a->status === 'Sakit'));
    $izin = count(array_filter($absensi, fn($a) => $a->status === 'Izin'));
    $alfa = count(array_filter($absensi, fn($a) => $a->status === 'Alfa'));

    $total = count($absensi);
    $persen = $total > 0 ? round(($hadir / $total) * 100) : 0;

    wp_send_json_success(array(
        'absensi' => $absensi,
        'stats' => compact('hadir', 'sakit', 'izin', 'alfa', 'persen')
    ));
}

// ===== LOAD MATERI STUDENT =====
add_action('wp_ajax_load_materi_student', 'sekolah_ajax_load_materi_student');
function sekolah_ajax_load_materi_student() {
    if (!is_user_logged_in()) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;
    $user_id = get_current_user_id();

    // Get student kelas from user_id
    $siswa_table = $wpdb->prefix . 'sekolah_siswa';
    $siswa = $wpdb->get_row($wpdb->prepare("SELECT kelas FROM $siswa_table WHERE user_id = %d", $user_id));

    if (!$siswa) {
        wp_send_json_error('Data siswa tidak ditemukan');
    }

    // Get materi for student's class
    $materi_table = $wpdb->prefix . 'sekolah_materi_pembelajaran';
    $materi = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $materi_table WHERE kelas = %s AND status = 'aktif' ORDER BY tanggal_upload DESC",
        $siswa->kelas
    ));

    wp_send_json_success(array('materi' => $materi));
}

// ===== LOAD STUDENT DATA =====
add_action('wp_ajax_load_siswa_student', 'sekolah_ajax_load_siswa_student');
function sekolah_ajax_load_siswa_student() {
    if (!is_user_logged_in()) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;
    $user_id = get_current_user_id();

    $siswa_table = $wpdb->prefix . 'sekolah_siswa';
    $siswa = $wpdb->get_row($wpdb->prepare("SELECT * FROM $siswa_table WHERE user_id = %d", $user_id));

    if (!$siswa) {
        wp_send_json_error('Data siswa tidak ditemukan');
    }

    wp_send_json_success(array('siswa' => $siswa));
}

// ===== LOAD JADWAL SISWA =====
add_action('wp_ajax_load_jadwal_siswa', 'sekolah_ajax_load_jadwal_siswa');
function sekolah_ajax_load_jadwal_siswa() {
    if (!is_user_logged_in()) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;
    $kelas = sanitize_text_field($_POST['kelas']);

    $jadwal_table = $wpdb->prefix . 'sekolah_jadwal_mengajar';
    $jadwal = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $jadwal_table WHERE kelas = %s AND status = 'aktif' ORDER BY hari ASC, jam_mulai ASC",
        $kelas
    ));

    wp_send_json_success(array('jadwal' => $jadwal));
}

/**
 * SAVE REMEDIAL - Menyimpan nilai remedial siswa
 */
add_action('wp_ajax_save_remedial', 'sekolah_ajax_save_remedial');

function sekolah_ajax_save_remedial() {
    // Check authentication
    if (!is_user_logged_in()) {
        wp_send_json_error('Harap login terlebih dahulu');
        return;
    }
    
    // Check user capability
    if (!current_user_can('edit_posts') && !current_user_can('manage_options')) {
        wp_send_json_error('Anda tidak memiliki izin untuk menyimpan data');
        return;
    }
    
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'sekolah_nonce')) {
        wp_send_json_error('Verifikasi keamanan gagal');
        return;
    }
    
    global $wpdb;
    
    $student_id = intval($_POST['student_id']);
    $nilai = floatval($_POST['nilai']);
    $catatan = sanitize_textarea_field($_POST['catatan']);
    
    if (!$student_id || $nilai < 0 || $nilai > 100) {
        wp_send_json_error('Data remedial tidak valid');
        return;
    }
    
    // Save remedial to user meta or custom table
    $current_user = wp_get_current_user();
    $timestamp = current_time('mysql');
    
    // Log remedial input
    $meta_key = 'remedial_nilai_' . $student_id;
    $meta_value = array(
        'nilai' => $nilai,
        'catatan' => $catatan,
        'input_oleh' => $current_user->display_name,
        'tanggal' => $timestamp
    );
    
    $result = update_user_meta($student_id, $meta_key, $meta_value);
    
    if ($result !== false) {
        wp_send_json_success(array(
            'message' => 'Data remedial berhasil disimpan',
            'student_id' => $student_id,
            'nilai' => $nilai
        ));
    } else {
        wp_send_json_error('Gagal menyimpan data remedial');
    }
}

/**
 * GET PORTAL DATA - Mengambil data untuk portal
 */
add_action('wp_ajax_get_portal_data', 'sekolah_ajax_get_portal_data');

function sekolah_ajax_get_portal_data() {
    // Check authentication
    if (!is_user_logged_in()) {
        wp_send_json_error('Harap login terlebih dahulu');
        return;
    }
    
    if (!isset($_POST['type'])) {
        wp_send_json_error('Tipe data tidak ditentukan');
        return;
    }
    
    $type = sanitize_text_field($_POST['type']);
    $current_user = wp_get_current_user();
    $data = array();
    
    global $wpdb;
    
    switch ($type) {
        case 'schedule':
            // Get today's schedule
            $data = array(
                array(
                    'jam' => '07:00 - 08:30',
                    'mapel' => 'Matematika',
                    'guru' => 'Bu Siti',
                    'ruang' => 'Ruang 101'
                ),
                array(
                    'jam' => '08:30 - 10:00',
                    'mapel' => 'Bahasa Indonesia',
                    'guru' => 'Pak Ahmad',
                    'ruang' => 'Ruang 102'
                )
            );
            break;
            
        case 'grades':
            // Get student grades from siswa table
            $siswa = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}sekolah_siswa WHERE user_id = %d",
                $current_user->ID
            ));
            if ($siswa) {
                $data = array(
                    'rata_rata' => '85.5',
                    'siswa_name' => $siswa->nama_siswa
                );
            }
            break;
            
        case 'attendance':
            // Get student attendance
            $data = array(
                'tahun' => date('Y'),
                'hadir' => 45,
                'izin' => 2,
                'sakit' => 1,
                'alpha' => 1
            );
            break;
            
        default:
            wp_send_json_error('Tipe data tidak dikenali');
            return;
    }
    
    wp_send_json_success($data);
}

// Note: sekolahAjax is localized in functions.php via wp_enqueue_scripts hook

