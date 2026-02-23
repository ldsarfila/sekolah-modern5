<?php
/**
 * Template Name: Pengumuman
 * Template Post Type: page
 */

if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

$current_user = wp_get_current_user();
if (!in_array('siswa', $current_user->roles) && !in_array('administrator', $current_user->roles)) {
    wp_redirect(home_url());
    exit;
}

get_header();
?>

<div class="portal-page">
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 d-md-block portal-sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/portal-siswa')); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/nilai-siswa')); ?>"><i class="bi bi-journal-text"></i> Nilai</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/absensi-siswa')); ?>"><i class="bi bi-calendar-check"></i> Absensi</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/elearning')); ?>"><i class="bi bi-book"></i> Elearning</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/tagihan-spp')); ?>"><i class="bi bi-credit-card"></i> Tagihan SPP</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/jadwal-pelajaran')); ?>"><i class="bi bi-calendar-week"></i> Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link active" href="<?php echo esc_url(home_url('/pengumuman')); ?>"><i class="bi bi-megaphone"></i> Pengumuman</a></li>
                    </ul>
                </div>
            </nav>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Pengumuman</h1>
                    <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Cari pengumuman...">
                            <button class="btn btn-primary"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-12">
                        <div class="card border-left-danger">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h5><i class="bi bi-exclamation-circle text-danger"></i> Jadwal UTS Telah Diumumkan</h5>
                                        <p class="text-muted mb-2">Pengumuman | 20 Februari 2026, 10:30</p>
                                        <p>Pembaruan jadwal Ujian Tengah Semester untuk semua kelas telah diumumkan. Silakan cek jadwal Anda di bagian Jadwal Pelajaran atau hubungi wali kelas untuk informasi lebih lanjut.</p>
                                        <a href="#" class="btn btn-sm btn-danger"><i class="bi bi-arrow-right"></i> Baca Selengkapnya</a>
                                    </div>
                                    <span class="badge bg-danger">PENTING</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-left-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h5><i class="bi bi-info-circle text-warning"></i> Libur Akhir Semester Dimulai Tanggal 15 Maret</h5>
                                        <p class="text-muted mb-2">Pengumuman | 18 Februari 2026, 14:20</p>
                                        <p>Berdasarkan keputusan kepala sekolah, libur akhir semester akan dimulai pada tanggal 15 Maret 2026 hingga 20 Maret 2026. Seiwanya memastikan semua tugas dan pekerjaan rumah diselesaikan sebelum libur.</p>
                                        <a href="#" class="btn btn-sm btn-warning"><i class="bi bi-arrow-right"></i> Baca Selengkapnya</a>
                                    </div>
                                    <span class="badge bg-warning text-dark">PEMBERITAHUAN</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-left-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h5><i class="bi bi-check-circle text-success"></i> Kegiatan Ekskul Dimulai Setiap Hari Jumat</h5>
                                        <p class="text-muted mb-2">Pengumuman | 15 Februari 2026, 09:15</p>
                                        <p>Kegiatan ekstrakurikuler untuk semester ini akan dimulai setiap hari Jumat setelah jam pelajaran usai. Pendaftaran dibuka sampai tanggal 20 Februari 2026. Silakan hubungi pembina ekstrakurikuler untuk informasi lebih detail.</p>
                                        <a href="#" class="btn btn-sm btn-success"><i class="bi bi-arrow-right"></i> Baca Selengkapnya</a>
                                    </div>
                                    <span class="badge bg-success">INFORMASI</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-left-info">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h5><i class="bi bi-calendar-event text-info"></i> Pengumpulan Ulang Foto Profil untuk Kartu Pelajar</h5>
                                        <p class="text-muted mb-2">Pengumuman | 12 Februari 2026, 16:45</p>
                                        <p>Karena ada kesalahan teknis pada pengumpulan foto profil sebelumnya, kami meminta semua siswa untuk mengumpulkan ulang foto profil yang sesuai dengan ketentuan. Deadline pengumpulan tanggal 25 Februari 2026.</p>
                                        <a href="#" class="btn btn-sm btn-info"><i class="bi bi-arrow-right"></i> Baca Selengkapnya</a>
                                    </div>
                                    <span class="badge bg-info">UMUM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Selanjutnya</a></li>
                    </ul>
                </nav>
            </main>
        </div>
    </div>
</div>

<?php get_footer(); ?>
