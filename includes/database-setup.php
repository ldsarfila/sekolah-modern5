<?php
/**
 * Database Setup untuk Sekolah Modern
 * Membuat custom tables untuk menyimpan data siswa, jadwal, nilai, dll
 * 
 * @package Sekolah_Pro
 * @version 1.0.0
 */

// ===== CREATE CUSTOM TABLES =====
function sekolah_create_tables() {
    global $wpdb;
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Table: Siswa
    $table_siswa = $wpdb->prefix . 'sekolah_siswa';
    $sql_siswa = "CREATE TABLE IF NOT EXISTS $table_siswa (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        NIS varchar(50) NOT NULL UNIQUE,
        user_id bigint(20),
        nama_siswa varchar(255) NOT NULL,
        jenis_kelamin varchar(20),
        tempat_lahir varchar(255),
        tanggal_lahir date,
        alamat text,
        no_hp varchar(20),
        kelas varchar(50),
        status varchar(20) DEFAULT 'aktif',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY nis (NIS),
        KEY kelas (kelas),
        KEY user_id (user_id)
    ) $charset_collate;";
    
    // Table: Jadwal Mengajar
    $table_jadwal = $wpdb->prefix . 'sekolah_jadwal_mengajar';
    $sql_jadwal = "CREATE TABLE IF NOT EXISTS $table_jadwal (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        guru_id bigint(20) NOT NULL,
        hari varchar(50) NOT NULL,
        tanggal date NOT NULL,
        jam_mulai time NOT NULL,
        jam_selesai time NOT NULL,
        kelas varchar(50) NOT NULL,
        mata_pelajaran varchar(255) NOT NULL,
        ruang varchar(100),
        keterangan varchar(100),
        status varchar(20) DEFAULT 'aktif',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY guru_id (guru_id),
        KEY tanggal (tanggal),
        KEY kelas (kelas)
    ) $charset_collate;";
    
    // Table: Nilai Siswa
    $table_nilai = $wpdb->prefix . 'sekolah_nilai_siswa';
    $sql_nilai = "CREATE TABLE IF NOT EXISTS $table_nilai (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        NIS varchar(50) NOT NULL,
        guru_id bigint(20) NOT NULL,
        kelas varchar(50) NOT NULL,
        mata_pelajaran varchar(255) NOT NULL,
        nilai_harian float,
        nilai_tugas float,
        nilai_uts float,
        nilai_uas float,
        nilai_akhir float,
        keterangan varchar(255),
        semester int(1),
        tahun_ajaran varchar(10),
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY NIS (NIS),
        KEY guru_id (guru_id),
        KEY kelas (kelas),
        KEY tahun_ajaran (tahun_ajaran)
    ) $charset_collate;";
    
    // Table: Absensi Siswa
    $table_absensi = $wpdb->prefix . 'sekolah_absensi_siswa';
    $sql_absensi = "CREATE TABLE IF NOT EXISTS $table_absensi (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        NIS varchar(50) NOT NULL,
        guru_id bigint(20) NOT NULL,
        tanggal date NOT NULL,
        kelas varchar(50) NOT NULL,
        status varchar(20) NOT NULL,
        keterangan varchar(255),
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY NIS (NIS),
        KEY tanggal (tanggal),
        KEY kelas (kelas),
        UNIQUE KEY unique_absensi (NIS, tanggal, guru_id)
    ) $charset_collate;";
    
    // Table: Elearning (Learning Materials)
    $table_materi = $wpdb->prefix . 'sekolah_materi_pembelajaran';
    $sql_materi = "CREATE TABLE IF NOT EXISTS $table_materi (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        guru_id bigint(20) NOT NULL,
        kelas varchar(50) NOT NULL,
        mata_pelajaran varchar(255) NOT NULL,
        judul varchar(255) NOT NULL,
        deskripsi text,
        file_path varchar(500),
        file_type varchar(50),
        file_size bigint(20),
        tanggal_upload date NOT NULL,
        status varchar(20) DEFAULT 'aktif',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY guru_id (guru_id),
        KEY kelas (kelas),
        KEY tanggal_upload (tanggal_upload)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    
    dbDelta($sql_siswa);
    dbDelta($sql_jadwal);
    dbDelta($sql_nilai);
    dbDelta($sql_absensi);
    dbDelta($sql_materi);
}

// ===== INSERT INITIAL DATA SISWA =====
function sekolah_insert_initial_siswa_data() {
    global $wpdb;
    
    $table = $wpdb->prefix . 'sekolah_siswa';
    
    // Check if data already exists
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table");
    if ($count > 0) {
        return;
    }
    
    $initial_data = array(
        array('NIS' => '10001', 'nama_siswa' => 'Ahmad Rivandi', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2008-01-05', 'alamat' => 'Jl. Merdeka No. 10', 'no_hp' => '081234567890', 'kelas' => 'X-IPA-1'),
        array('NIS' => '10002', 'nama_siswa' => 'Budi Santoso', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2008-02-12', 'alamat' => 'Jl. Sudirman No. 20', 'no_hp' => '081987654321', 'kelas' => 'X-IPA-1'),
        array('NIS' => '10003', 'nama_siswa' => 'Citra Dewi', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2008-03-18', 'alamat' => 'Jl. Gatot Subroto No. 30', 'no_hp' => '089876543210', 'kelas' => 'X-IPA-1'),
        array('NIS' => '10004', 'nama_siswa' => 'Diana Kusuma', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2008-04-22', 'alamat' => 'Jl. Ahmad Yani No. 40', 'no_hp' => '085612345678', 'kelas' => 'X-IPA-1'),
        array('NIS' => '10005', 'nama_siswa' => 'Eka Pratama', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2008-05-30', 'alamat' => 'Jl. Imam Bonjol No. 50', 'no_hp' => '082456789012', 'kelas' => 'X-IPA-1'),
        array('NIS' => '10006', 'nama_siswa' => 'Farah Habib', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2008-06-14', 'alamat' => 'Jl. Flores No. 60', 'no_hp' => '087123456789', 'kelas' => 'X-IPA-2'),
        array('NIS' => '10007', 'nama_siswa' => 'Ginting Hendra', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Medan', 'tanggal_lahir' => '2008-07-09', 'alamat' => 'Jl. Pattimura No. 70', 'no_hp' => '081345678901', 'kelas' => 'X-IPA-2'),
        array('NIS' => '10008', 'nama_siswa' => 'Hana Indriani', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Surabaya', 'tanggal_lahir' => '2008-08-25', 'alamat' => 'Jl. Hos Cokro No. 80', 'no_hp' => '082234567890', 'kelas' => 'X-IPA-2'),
        array('NIS' => '10009', 'nama_siswa' => 'Ilham Jaya', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '2008-09-11', 'alamat' => 'Jl. Diponegoro No. 90', 'no_hp' => '086567890123', 'kelas' => 'X-IPA-2'),
        array('NIS' => '10010', 'nama_siswa' => 'Jelita Kusuma', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2008-10-19', 'alamat' => 'Jl. Kartini No. 100', 'no_hp' => '085678901234', 'kelas' => 'X-IPA-2'),
        array('NIS' => '10011', 'nama_siswa' => 'Karim Luqman', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '2008-11-03', 'alamat' => 'Jl. Jenderal Sudirman No. 110', 'no_hp' => '087890123456', 'kelas' => 'X-IPS-1'),
        array('NIS' => '10012', 'nama_siswa' => 'Lina Mardiana', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2008-12-27', 'alamat' => 'Jl. Gatot Subroto No. 120', 'no_hp' => '082789012345', 'kelas' => 'X-IPS-1'),
        array('NIS' => '10013', 'nama_siswa' => 'Miftah Nur', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2009-01-15', 'alamat' => 'Jl. Habibie No. 130', 'no_hp' => '081290345678', 'kelas' => 'X-IPS-1'),
        array('NIS' => '10014', 'nama_siswa' => 'Nur Aini', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Cirebon', 'tanggal_lahir' => '2009-02-22', 'alamat' => 'Jl. Gunung Sahari No. 140', 'no_hp' => '086890012345', 'kelas' => 'X-IPS-1'),
        array('NIS' => '10015', 'nama_siswa' => 'Oki Permadi', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Purwokerto', 'tanggal_lahir' => '2009-03-08', 'alamat' => 'Jl. Hayam Wuruk No. 150', 'no_hp' => '085390012345', 'kelas' => 'X-IPS-2'),
        array('NIS' => '10016', 'nama_siswa' => 'Prima Ratna', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Klaten', 'tanggal_lahir' => '2009-04-16', 'alamat' => 'Jl. Jenderal Ahmad Yani No. 160', 'no_hp' => '082490012345', 'kelas' => 'X-IPS-2'),
        array('NIS' => '10017', 'nama_siswa' => 'Qismah Riyanti', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2009-05-24', 'alamat' => 'Jl. Imam Bonjol No. 170', 'no_hp' => '087490012345', 'kelas' => 'X-IPS-2'),
        array('NIS' => '10018', 'nama_siswa' => 'Randi Sugiono', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Malang', 'tanggal_lahir' => '2009-06-11', 'alamat' => 'Jl. Kaliurang No. 180', 'no_hp' => '081590012345', 'kelas' => 'X-IPS-2'),
        array('NIS' => '10019', 'nama_siswa' => 'Sinta Teguh', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2009-07-19', 'alamat' => 'Jl. Lenteng Agung No. 190', 'no_hp' => '086590012345', 'kelas' => 'X-IPS-2'),
        array('NIS' => '10020', 'nama_siswa' => 'Taufik Udi', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2009-08-07', 'alamat' => 'Jl. Matraman No. 200', 'no_hp' => '085690012345', 'kelas' => 'X-IPA-1'),
        array('NIS' => '10021', 'nama_siswa' => 'Utari Vika', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2009-09-13', 'alamat' => 'Jl. Merbabu No. 210', 'no_hp' => '082690012345', 'kelas' => 'X-IPA-1'),
        array('NIS' => '10022', 'nama_siswa' => 'Vivian Wicaksono', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2009-10-29', 'alamat' => 'Jl. Nusantara No. 220', 'no_hp' => '087690012345', 'kelas' => 'X-IPA-1'),
        array('NIS' => '10023', 'nama_siswa' => 'Wahyu Yusmanto', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2009-11-20', 'alamat' => 'Jl. Panjang No. 230', 'no_hp' => '081690012345', 'kelas' => 'X-IPA-1'),
        array('NIS' => '10024', 'nama_siswa' => 'Xandra Zahra', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2009-12-05', 'alamat' => 'Jl. Qadafi No. 240', 'no_hp' => '085790012345', 'kelas' => 'X-IPA-2'),
        array('NIS' => '10025', 'nama_siswa' => 'Yoga Agus', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '2010-01-12', 'alamat' => 'Jl. Raden Saleh No. 250', 'no_hp' => '086790012345', 'kelas' => 'X-IPA-2'),
        array('NIS' => '10026', 'nama_siswa' => 'Yana Budi', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2010-02-18', 'alamat' => 'Jl. Setia Budi No. 260', 'no_hp' => '082790012345', 'kelas' => 'X-IPA-2'),
        array('NIS' => '10027', 'nama_siswa' => 'Zainul Citra', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2010-03-26', 'alamat' => 'Jl. Tanjungsari No. 270', 'no_hp' => '087790012345', 'kelas' => 'X-IPA-2'),
        array('NIS' => '10028', 'nama_siswa' => 'Anisa Dinda', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Surabaya', 'tanggal_lahir' => '2010-04-10', 'alamat' => 'Jl. Urip Sumoharjo No. 280', 'no_hp' => '081790012345', 'kelas' => 'X-IPS-1'),
        array('NIS' => '10029', 'nama_siswa' => 'Bima Eswara', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '2010-05-17', 'alamat' => 'Jl. Vereenigde Oost No. 290', 'no_hp' => '085890012345', 'kelas' => 'X-IPS-1'),
        array('NIS' => '10030', 'nama_siswa' => 'Citra Fatimah', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-06-23', 'alamat' => 'Jl. Wahid Hasyim No. 300', 'no_hp' => '086890012345', 'kelas' => 'X-IPS-1'),
        array('NIS' => '10031', 'nama_siswa' => 'Dini Gunawan', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2010-07-31', 'alamat' => 'Jl. Xenia No. 310', 'no_hp' => '082890012345', 'kelas' => 'X-IPS-1'),
        array('NIS' => '10032', 'nama_siswa' => 'Erik Hendra', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2010-08-14', 'alamat' => 'Jl. Yachya No. 320', 'no_hp' => '087890012345', 'kelas' => 'X-IPS-2'),
        array('NIS' => '10033', 'nama_siswa' => 'Fina Indri', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2010-09-21', 'alamat' => 'Jl. Zainal Abidin No. 330', 'no_hp' => '081890012345', 'kelas' => 'X-IPS-2'),
        array('NIS' => '10034', 'nama_siswa' => 'Gandi Joko', 'jenis_kelamin' => 'Laki-Laki', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2010-10-09', 'alamat' => 'Jl. Ahmad Dahlan No. 340', 'no_hp' => '085990012345', 'kelas' => 'X-IPS-2'),
        array('NIS' => '10035', 'nama_siswa' => 'Hesti Karina', 'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '2010-11-28', 'alamat' => 'Jl. Barata No. 350', 'no_hp' => '086990012345', 'kelas' => 'X-IPS-2'),
    );
    
    foreach ($initial_data as $data) {
        $wpdb->insert($table, $data);
    }
}

// Note: Activation hooks are registered in functions.php to ensure proper execution
