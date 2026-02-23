<?php
/**
 * Template Name: Portal Guru
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

// Redirect if not logged in or not a teacher
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

$current_user = wp_get_current_user();
if (!in_array('guru', $current_user->roles) && !in_array('administrator', $current_user->roles)) {
    wp_redirect(home_url());
    exit;
}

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
                            <a class="nav-link active" href="<?php echo esc_url(home_url('/portal-guru')); ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/input-nilai')); ?>">
                                <i class="bi bi-journal-text"></i> Input Nilai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/input-absensi')); ?>">
                                <i class="bi bi-calendar-check"></i> Input Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/upload-materi')); ?>">
                                <i class="bi bi-cloud-upload"></i> Upload Elearning
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/jadwal-mengajar')); ?>">
                                <i class="bi bi-calendar-week"></i> Jadwal Mengajar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/data-siswa')); ?>">
                                <i class="bi bi-people"></i> Data Siswa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/rapor-siswa')); ?>">
                                <i class="bi bi-file-earmark-text"></i> Cetak Rapor
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Dashboard Guru</h1>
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
                    
                    // Get teacher user id
                    $guru_id = $current_user->ID;
                    
                    // Get total students
                    $jumlah_siswa = $wpdb->get_var(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}sekolah_siswa WHERE status = 'aktif'"
                    );
                    
                    // Get grades input count
                    $nilai_count = $wpdb->get_var(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}sekolah_nilai_siswa"
                    );
                    $total_possible = $wpdb->get_var(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}sekolah_siswa WHERE status = 'aktif'"
                    ) ?? 1;
                    $nilai_persen = $total_possible > 0 ? round(($nilai_count / ($total_possible * 5)) * 100, 0) : 0;
                    
                    // Get teaching hours per week
                    $jam_mengajar = $wpdb->get_var(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}sekolah_jadwal_mengajar WHERE status = 'aktif'"
                    ) ?? 0;
                    
                    // Get uploaded materials count
                    $materi_count = $wpdb->get_var($wpdb->prepare(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}posts WHERE post_type = 'materi_pembelajaran' AND post_author = %d AND post_status = 'publish'",
                        $guru_id
                    ));
                ?>
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-card-icon primary">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stat-card-info">
                                <h4><?php echo esc_html($jumlah_siswa ?? 0); ?></h4>
                                <span>Jumlah Siswa</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-card-icon success">
                                <i class="bi bi-journal-check"></i>
                            </div>
                            <div class="stat-card-info">
                                <h4><?php echo esc_html($nilai_persen ?? 0); ?>%</h4>
                                <span>Nilai Sudah Input</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-card-icon warning">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="stat-card-info">
                                <h4><?php echo esc_html($jam_mengajar ?? 0); ?></h4>
                                <span>Jam Mengajar/Minggu</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-card-icon danger">
                                <i class="bi bi-book"></i>
                            </div>
                            <div class="stat-card-info">
                                <h4><?php echo esc_html($materi_count ?? 0); ?></h4>
                                <span>Materi Diupload</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Jadwal Mengajar Hari Ini -->
                    <div class="col-lg-6 mb-4">
                        <div class="portal-card">
                            <div class="portal-card-header">
                                <h5><i class="bi bi-calendar-day"></i> Jadwal Mengajar Hari Ini</h5>
                                <a href="<?php echo esc_url(home_url('/jadwal-mengajar')); ?>" class="btn btn-sm btn-outline-primary">
                                    Lihat Semua
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Jam</th>
                                            <th>Kelas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Ruang</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            // Get today's schedule
                                            $hari_ini = strtolower(wp_date('l')); // Get day name in English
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
                                                "SELECT * FROM {$wpdb->prefix}sekolah_jadwal_mengajar WHERE hari = %s ORDER BY jam_mulai ASC",
                                                ucfirst($hari_map[$hari_ini] ?? 'Senin')
                                            ));
                                            
                                            if (!empty($jadwal_today)) {
                                                foreach ($jadwal_today as $jadwal) {
                                                    echo '<tr>';
                                                    echo '<td>' . esc_html($jadwal->jam_mulai ?? '-') . ' - ' . esc_html($jadwal->jam_selesai ?? '-') . '</td>';
                                                    echo '<td>' . esc_html($jadwal->kelas ?? '-') . '</td>';
                                                    echo '<td>' . esc_html($jadwal->mata_pelajaran ?? '-') . '</td>';
                                                    echo '<td>' . esc_html($jadwal->ruang ?? '-') . '</td>';
                                                    echo '</tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="4" class="text-center text-muted">Tidak ada jadwal untuk hari ini</td></tr>';
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="col-lg-6 mb-4">
                        <div class="portal-card">
                            <div class="portal-card-header">
                                <h5><i class="bi bi-lightning"></i> Aksi Cepat</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <a href="<?php echo esc_url(home_url('/input-nilai')); ?>" class="btn btn-outline-primary w-100 py-3">
                                            <i class="bi bi-journal-text fs-3 d-block mb-2"></i>
                                            Input Nilai
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="<?php echo esc_url(home_url('/input-absensi')); ?>" class="btn btn-outline-success w-100 py-3">
                                            <i class="bi bi-calendar-check fs-3 d-block mb-2"></i>
                                            Input Absensi
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="<?php echo esc_url(home_url('/upload-materi')); ?>" class="btn btn-outline-warning w-100 py-3">
                                            <i class="bi bi-cloud-upload fs-3 d-block mb-2"></i>
                                            Upload Elearning
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="<?php echo esc_url(home_url('/rapor-siswa')); ?>" class="btn btn-outline-info w-100 py-3">
                                            <i class="bi bi-printer fs-3 d-block mb-2"></i>
                                            Cetak Rapor
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Grafik Performa Kelas -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="portal-card">
                            <div class="portal-card-header">
                                <h5><i class="bi bi-graph-up"></i> Grafik Rata-rata Nilai per Kelas</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="nilaiChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Absensi Hari Ini -->
                    <div class="col-lg-4 mb-4">
                        <div class="portal-card">
                            <div class="portal-card-header">
                                <h5><i class="bi bi-pie-chart"></i> Absensi Hari Ini</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="absensiChart" height="200"></canvas>
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><i class="bi bi-circle-fill text-success"></i> Hadir</span>
                                        <span class="fw-bold">28 (87.5%)</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><i class="bi bi-circle-fill text-warning"></i> Izin</span>
                                        <span class="fw-bold">2 (6.25%)</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><i class="bi bi-circle-fill text-info"></i> Sakit</span>
                                        <span class="fw-bold">1 (3.125%)</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span><i class="bi bi-circle-fill text-danger"></i> Alpha</span>
                                        <span class="fw-bold">1 (3.125%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Daftar Siswa Perlu Perhatian -->
                <div class="row">
                    <div class="col-12">
                        <div class="portal-card">
                            <div class="portal-card-header">
                                <h5><i class="bi bi-exclamation-triangle"></i> Siswa Perlu Perhatian (Nilai < 70)</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Nilai</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            // Get students with nilai < 70
                                            $siswa_remedial = $wpdb->get_results(
                                                "SELECT DISTINCT 
                                                    s.id, s.nama_siswa, s.kelas, 
                                                    n.mata_pelajaran, n.nilai
                                                FROM {$wpdb->prefix}sekolah_siswa s
                                                JOIN {$wpdb->prefix}sekolah_nilai_siswa n ON s.id = n.siswa_id
                                                WHERE n.nilai < 70 AND s.status = 'aktif'
                                                ORDER BY n.nilai ASC
                                                LIMIT 10"
                                            );
                                            
                                            if (!empty($siswa_remedial)) {
                                                $no = 1;
                                                foreach ($siswa_remedial as $siswa) {
                                                    echo '<tr>';
                                                    echo '<td>' . esc_html($no++) . '</td>';
                                                    echo '<td>' . esc_html($siswa->nama_siswa) . '</td>';
                                                    echo '<td>' . esc_html($siswa->kelas) . '</td>';
                                                    echo '<td>' . esc_html($siswa->mata_pelajaran) . '</td>';
                                                    echo '<td><span class="badge bg-danger">' . esc_html($siswa->nilai) . '</span></td>';
                                                    echo '<td>';
                                                    echo '<a href="#" class="btn btn-sm btn-primary" data-student-id="' . esc_attr($siswa->id) . '" data-student-name="' . esc_attr($siswa->nama_siswa) . '" onclick="showRemedialModal(' . esc_attr($siswa->id) . ', \'' . esc_attr($siswa->nama_siswa) . '\'); return false;">';
                                                    echo '<i class="bi bi-pencil"></i> Input Remedial';
                                                    echo '</a>';
                                                    echo '</td>';
                                                    echo '</tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="6" class="text-center text-muted">Semua siswa memiliki nilai ≥ 70</td></tr>';
                                            }
                                        ?>
                                    </tbody>
                                </table>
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

<script>
// Initialize Charts
document.addEventListener('DOMContentLoaded', function() {
    // Nilai Chart
    const nilaiCtx = document.getElementById('nilaiChart').getContext('2d');
    new Chart(nilaiCtx, {
        type: 'bar',
        data: {
            labels: ['X IPA 1', 'X IPA 2', 'X IPS 1', 'X IPS 2', 'XI IPA 1', 'XI IPS 1'],
            datasets: [{
                label: 'Rata-rata Nilai',
                data: [82, 78, 80, 75, 85, 79],
                backgroundColor: '#1e40af',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
    
    // Absensi Chart
    const absensiCtx = document.getElementById('absensiChart').getContext('2d');
    new Chart(absensiCtx, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
            datasets: [{
                data: [28, 2, 1, 1],
                backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#ef4444']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>

<?php
get_footer();
