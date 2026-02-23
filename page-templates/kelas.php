<?php
/**
 * Template Name: Kelas
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();

// Get unique classes from database
global $wpdb;
$table_siswa = $wpdb->prefix . 'sekolah_siswa';

// Query untuk mendapatkan daftar kelas dari database
$kelas_list = $wpdb->get_results(
    "SELECT DISTINCT kelas FROM $table_siswa WHERE kelas IS NOT NULL AND kelas != '' ORDER BY kelas"
);

// Data kelas dengan detail (kombinasi dari database + hardcoded untuk demo)
$kelas_data = array();
$wali_mapping = array(
    'VII-A' => 'Ibu Sarah',
    'VII-B' => 'Pak Ahmad',
    'VII-C' => 'Ibu Siti',
    'VIII-A' => 'Pak Budi',
    'VIII-B' => 'Ibu Rina',
    'VIII-C' => 'Pak Hendra',
    'IX-A' => 'Ibu Dewi',
    'IX-B' => 'Pak Rudi',
    'IX-C' => 'Ibu Lina',
);

// Jika ada data dari database, gunakan, jika tidak gunakan template
if (!empty($kelas_list)) {
    foreach ($kelas_list as $kelas_obj) {
        $kelas_nama = $kelas_obj->kelas;
        // Count siswa per kelas
        $jumlah_siswa = $wpdb->get_var(
            $wpdb->prepare("SELECT COUNT(*) FROM $table_siswa WHERE kelas = %s", $kelas_nama)
        );
        
        $wali_kelas = isset($wali_mapping[$kelas_nama]) ? $wali_mapping[$kelas_nama] : 'Belum ditentukan';
        
        $kelas_data[] = array(
            'nama' => $kelas_nama,
            'tingkat' => 'Kelas ' . substr($kelas_nama, 0, strpos($kelas_nama, '-')),
            'jumlah_siswa' => (int)$jumlah_siswa,
            'wali_kelas' => $wali_kelas,
        );
    }
} else {
    // Fallback: gunakan data template untuk demo
    $kelas_data = array(
        array('nama' => 'VII-A', 'tingkat' => 'Kelas VII', 'jumlah_siswa' => 32, 'wali_kelas' => 'Ibu Sarah'),
        array('nama' => 'VII-B', 'tingkat' => 'Kelas VII', 'jumlah_siswa' => 30, 'wali_kelas' => 'Pak Ahmad'),
        array('nama' => 'VII-C', 'tingkat' => 'Kelas VII', 'jumlah_siswa' => 31, 'wali_kelas' => 'Ibu Siti'),
        array('nama' => 'VIII-A', 'tingkat' => 'Kelas VIII', 'jumlah_siswa' => 29, 'wali_kelas' => 'Pak Budi'),
        array('nama' => 'VIII-B', 'tingkat' => 'Kelas VIII', 'jumlah_siswa' => 30, 'wali_kelas' => 'Ibu Rina'),
        array('nama' => 'VIII-C', 'tingkat' => 'Kelas VIII', 'jumlah_siswa' => 28, 'wali_kelas' => 'Pak Hendra'),
        array('nama' => 'IX-A', 'tingkat' => 'Kelas IX', 'jumlah_siswa' => 32, 'wali_kelas' => 'Ibu Dewi'),
        array('nama' => 'IX-B', 'tingkat' => 'Kelas IX', 'jumlah_siswa' => 31, 'wali_kelas' => 'Pak Rudi'),
        array('nama' => 'IX-C', 'tingkat' => 'Kelas IX', 'jumlah_siswa' => 29, 'wali_kelas' => 'Ibu Lina'),
    );
}

// Sort by nama
usort($kelas_data, function($a, $b) {
    return strcmp($a['nama'], $b['nama']);
});
?>

<section class="page-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 60px 0;">
    <div class="container">
        <h1 class="mb-2">Daftar Kelas</h1>
        <p class="lead mb-0">Informasi lengkap tentang kelas dan fasilitas pembelajaran</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Filter/Info -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info d-flex align-items-center">
                    <i class="bi bi-info-circle me-2"></i>
                    <span>Pilih kelas di bawah untuk melihat detail informasi, daftar siswa, dan wali kelas.</span>
                </div>
            </div>
        </div>

        <!-- Daftar Kelas -->
        <div class="row g-4">
            <?php
            $tingkat_sebelumnya = '';
            foreach ($kelas_data as $kelas):
                if ($tingkat_sebelumnya !== $kelas['tingkat']):
                    if (!empty($tingkat_sebelumnya)) echo '</div></div>';
                    echo '<div class="col-12 mt-4"><h4 class="mb-3">' . esc_html($kelas['tingkat']) . '</h4><div class="row g-3">';
                    $tingkat_sebelumnya = $kelas['tingkat'];
                endif;
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-primary border-2">
                        <div class="card-body">
                            <h5 class="card-title text-primary">
                                <i class="bi bi-door-closed"></i> <?php echo esc_html($kelas['nama']); ?>
                            </h5>
                            <div class="small">
                                <div class="mb-2">
                                    <strong><i class="bi bi-people"></i> Jumlah Siswa:</strong>
                                    <br><?php echo esc_html($kelas['jumlah_siswa']); ?> siswa
                                </div>
                                <div>
                                    <strong><i class="bi bi-person-badge"></i> Wali Kelas:</strong>
                                    <br><?php echo esc_html($kelas['wali_kelas']); ?>
                                </div>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-primary mt-3" style="width: 100%;">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php
            endforeach;
            ?>
                </div>
                </div>
        </div>
    </div>
</section>

<?php
get_footer();
?>
