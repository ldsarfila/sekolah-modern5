<?php
/**
 * Template Name: Portal Siswa
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

// Redirect if not logged in or not a student
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

$current_user = wp_get_current_user();
if (!in_array('siswa', $current_user->roles) && !in_array('administrator', $current_user->roles)) {
    wp_redirect(home_url());
    exit;
}

// Get student data from custom table
global $wpdb;
$siswa = $wpdb->get_row($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}sekolah_siswa WHERE user_id = %d",
    $current_user->ID
));

get_header();
?>

<div class="portal-page">
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block portal-sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo esc_url(home_url('/portal-siswa')); ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/nilai-siswa')); ?>">
                                <i class="bi bi-journal-text"></i> Nilai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/absensi-siswa')); ?>">
                                <i class="bi bi-calendar-check"></i> Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/elearning')); ?>">
                                <i class="bi bi-book"></i> Elearning
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/tagihan-spp')); ?>">
                                <i class="bi bi-credit-card"></i> Tagihan SPP
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/jadwal-pelajaran')); ?>">
                                <i class="bi bi-calendar-week"></i> Jadwal
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/pengumuman')); ?>">
                                <i class="bi bi-megaphone"></i> Pengumuman
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                    </div>
                </div>
                
                <!-- Welcome Message -->
                <div class="alert alert-primary mb-4">
                    <h5 class="alert-heading">Selamat Datang, <?php echo esc_html($current_user->display_name); ?>!</h5>
                    <p class="mb-0">Semoga harimu menyenangkan dan produktif.</p>
                </div>
                
                <!-- Statistics Cards -->
                <?php
                    global $wpdb;
                    
                    // Get student data
                    $siswa_data = $wpdb->get_row($wpdb->prepare(
                        "SELECT * FROM {$wpdb->prefix}sekolah_siswa WHERE user_id = %d",
                        $current_user->ID
                    ));
                    
                    // Get average grade
                    $rata_nilai = 0;
                    if ($siswa_data) {
                        $nilai_data = $wpdb->get_row($wpdb->prepare(
                            "SELECT AVG(nilai) as rata_rata FROM {$wpdb->prefix}sekolah_nilai_siswa WHERE siswa_id = %d",
                            $siswa_data->id
                        ));
                        $rata_nilai = $nilai_data && $nilai_data->rata_rata ? round($nilai_data->rata_rata, 1) : 0;
                    }
                    
                    // Get attendance percentage
                    $kehadiran_persen = 100;
                    if ($siswa_data) {
                        $absensi_total = $wpdb->get_var($wpdb->prepare(
                            "SELECT COUNT(*) FROM {$wpdb->prefix}sekolah_absensi_siswa WHERE siswa_id = %d",
                            $siswa_data->id
                        ));
                        $hadir = $wpdb->get_var($wpdb->prepare(
                            "SELECT COUNT(*) FROM {$wpdb->prefix}sekolah_absensi_siswa WHERE siswa_id = %d AND status = 'hadir'",
                            $siswa_data->id
                        ));
                        if ($absensi_total > 0) {
                            $kehadiran_persen = round(($hadir / $absensi_total) * 100, 0);
                        }
                    }
                    
                    // Count new materials
                    $materi_baru = $wpdb->get_var(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}posts WHERE post_type = 'materi_pembelajaran' AND post_status = 'publish' AND post_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
                    );
                ?>
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-card-icon primary">
                                <i class="bi bi-journal-text"></i>
                            </div>
                            <div class="stat-card-info">
                                <h4><?php echo esc_html($rata_nilai > 0 ? $rata_nilai : '-'); ?></h4>
                                <span>Rata-rata Nilai</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-card-icon success">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="stat-card-info">
                                <h4><?php echo esc_html($kehadiran_persen); ?>%</h4>
                                <span>Kehadiran</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-card-icon warning">
                                <i class="bi bi-credit-card"></i>
                            </div>
                            <div class="stat-card-info">
                                <h4>-</h4>
                                <span>Tagihan SPP</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-card-icon danger">
                                <i class="bi bi-book"></i>
                            </div>
                            <div class="stat-card-info">
                                <h4><?php echo esc_html($materi_baru ?? 0); ?></h4>
                                <span>Materi Baru (7 hari)</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Jadwal Hari Ini -->
                    <div class="col-lg-6 mb-4">
                        <div class="portal-card">
                            <div class="portal-card-header">
                                <h5><i class="bi bi-calendar-day"></i> Jadwal Hari Ini</h5>
                                <a href="<?php echo esc_url(home_url('/jadwal-pelajaran')); ?>" class="btn btn-sm btn-outline-primary">
                                    Lihat Semua
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Jam</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Guru</th>
                                            <th>Ruang</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            // Get today's class schedule based on student's class
                                            if ($siswa) {
                                                $hari_ini = strtolower(wp_date('l'));
                                                $hari_map = array(
                                                    'monday' => 'Senin',
                                                    'tuesday' => 'Selasa',
                                                    'wednesday' => 'Rabu',
                                                    'thursday' => 'Kamis',
                                                    'friday' => 'Jumat',
                                                    'saturday' => 'Sabtu',
                                                    'sunday' => 'Minggu'
                                                );
                                                
                                                $jadwal_today = $wpdb->get_results($wpdb->prepare(
                                                    "SELECT * FROM {$wpdb->prefix}sekolah_jadwal_mengajar WHERE kelas = %s AND hari = %s ORDER BY jam ASC",
                                                    $siswa->kelas,
                                                    ucfirst($hari_map[$hari_ini] ?? 'Senin')
                                                ));
                                                
                                                if (!empty($jadwal_today)) {
                                                    foreach ($jadwal_today as $jadwal) {
                                                        echo '<tr>';
                                                        echo '<td>' . esc_html($jadwal->jam) . '</td>';
                                                        echo '<td>' . esc_html($jadwal->mata_pelajaran ?? '-') . '</td>';
                                                        echo '<td>' . esc_html($jadwal->guru ?? '-') . '</td>';
                                                        echo '<td>' . esc_html($jadwal->ruang ?? '-') . '</td>';
                                                        echo '</tr>';
                                                    }
                                                } else {
                                                    echo '<tr><td colspan="4" class="text-center text-muted">Tidak ada jadwal untuk hari ini</td></tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="4" class="text-center text-muted">Data siswa tidak ditemukan</td></tr>';
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pengumuman Terbaru -->
                    <div class="col-lg-6 mb-4">
                        <div class="portal-card">
                            <div class="portal-card-header">
                                <h5><i class="bi bi-megaphone"></i> Pengumuman Terbaru</h5>
                                <a href="<?php echo esc_url(home_url('/pengumuman')); ?>" class="btn btn-sm btn-outline-primary">
                                    Lihat Semua
                                </a>
                            </div>
                            <div class="list-group list-group-flush">
                                <?php
                                $pengumuman_args = array(
                                    'post_type'      => 'pengumuman',
                                    'posts_per_page' => 5,
                                );
                                $pengumuman_query = new WP_Query($pengumuman_args);
                                
                                if ($pengumuman_query->have_posts()):
                                    while ($pengumuman_query->have_posts()):
                                        $pengumuman_query->the_post();
                                ?>
                                    <a href="<?php the_permalink(); ?>" class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1"><?php the_title(); ?></h6>
                                            <small class="text-muted"><?php echo human_time_diff(get_the_time('U'), current_time('timestamp')); ?> lalu</small>
                                        </div>
                                        <p class="mb-1 text-muted"><?php echo wp_trim_words(get_the_excerpt(), 10); ?></p>
                                    </a>
                                <?php
                                    endwhile;
                                    wp_reset_postdata();
                                else:
                                ?>
                                    <div class="list-group-item text-center text-muted">
                                        Tidak ada pengumuman
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Materi Terbaru -->
                <div class="row">
                    <div class="col-12">
                        <div class="portal-card">
                            <div class="portal-card-header">
                                <h5><i class="bi bi-book"></i> Elearning Terbaru</h5>
                                <a href="<?php echo esc_url(home_url('/elearning')); ?>" class="btn btn-sm btn-outline-primary">
                                    Lihat Semua
                                </a>
                            </div>
                            <div class="row g-4">
                                <?php
                                $materi_args = array(
                                    'post_type'      => 'materi',
                                    'posts_per_page' => 4,
                                );
                                $materi_query = new WP_Query($materi_args);
                                
                                if ($materi_query->have_posts()):
                                    while ($materi_query->have_posts()):
                                        $materi_query->the_post();
                                        $tipe = get_post_meta(get_the_ID(), '_materi_tipe', true);
                                        $icon = 'book';
                                        if ($tipe === 'video') $icon = 'play-circle';
                                        elseif ($tipe === 'presentasi') $icon = 'file-ppt';
                                ?>
                                    <div class="col-md-6 col-lg-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="bg-primary text-white rounded p-2 me-3">
                                                        <i class="bi bi-<?php echo esc_attr($icon); ?>"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0"><?php the_title(); ?></h6>
                                                        <small class="text-muted text-uppercase"><?php echo esc_html($tipe); ?></small>
                                                    </div>
                                                </div>
                                                <p class="card-text text-muted"><?php echo wp_trim_words(get_the_excerpt(), 10); ?></p>
                                                <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-primary w-100">
                                                    Buka Materi
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                    endwhile;
                                    wp_reset_postdata();
                                else:
                                ?>
                                    <div class="col-12 text-center text-muted">
                                        Tidak ada materi tersedia
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<style>
.portal-page {
    background: #f8f9fa;
    min-height: 100vh;
}
.portal-header {
    background: #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    padding: 0.75rem 0;
    position: sticky;
    top: 0;
    z-index: 1020;
}
.portal-sidebar {
    background: #1f2937;
    min-height: calc(100vh - 60px);
}
.portal-sidebar .nav-link {
    color: #9ca3af;
    padding: 0.75rem 1rem;
}
.portal-sidebar .nav-link:hover,
.portal-sidebar .nav-link.active {
    background: #1e40af;
    color: #fff;
}
.portal-content {
    padding: 2rem;
}
.portal-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.portal-card-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>

<?php
get_footer();
