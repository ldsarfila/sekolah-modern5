<?php
/**
 * Template Name: Tagihan SPP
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
                        <li class="nav-item"><a class="nav-link active" href="<?php echo esc_url(home_url('/tagihan-spp')); ?>"><i class="bi bi-credit-card"></i> Tagihan SPP</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/jadwal-pelajaran')); ?>"><i class="bi bi-calendar-week"></i> Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/pengumuman')); ?>"><i class="bi bi-megaphone"></i> Pengumuman</a></li>
                    </ul>
                </div>
            </nav>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Tagihan SPP</h1>
                    <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                </div>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="text-success">Rp 400.000</h4>
                                <p class="text-muted mb-0">Sudah Dibayar</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="text-danger">Rp 300.000</h4>
                                <p class="text-muted mb-0">Belum Dibayar</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="text-warning">2</h4>
                                <p class="text-muted mb-0">Bulan Tunggakan</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="text-info">57%</h4>
                                <p class="text-muted mb-0">Pembayaran</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between">
                        <h5 class="mb-0"><i class="bi bi-credit-card"></i> Riwayat Pembayaran SPP</h5>
                        <button class="btn btn-sm btn-light"><i class="bi bi-printer"></i> Cetak</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>Bulan</th>
                                        <th>Nominal</th>
                                        <th>Tanggal Jatuh Tempo</th>
                                        <th>Status</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Bukti</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Januari 2026</td>
                                        <td>Rp 200.000</td>
                                        <td>10 Januari 2026</td>
                                        <td><span class="badge bg-success">LUNAS</span></td>
                                        <td>08 Januari 2026</td>
                                        <td><button class="btn btn-sm btn-info"><i class="bi bi-download"></i></button></td>
                                    </tr>
                                    <tr>
                                        <td>Februari 2026</td>
                                        <td>Rp 200.000</td>
                                        <td>10 Februari 2026</td>
                                        <td><span class="badge bg-success">LUNAS</span></td>
                                        <td>09 Februari 2026</td>
                                        <td><button class="btn btn-sm btn-info"><i class="bi bi-download"></i></button></td>
                                    </tr>
                                    <tr>
                                        <td>Maret 2026</td>
                                        <td>Rp 200.000</td>
                                        <td>10 Maret 2026</td>
                                        <td><span class="badge bg-danger">BELUM LUNAS</span></td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td>April 2026</td>
                                        <td>Rp 200.000</td>
                                        <td>10 April 2026</td>
                                        <td><span class="badge bg-danger">BELUM LUNAS</span></td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<?php get_footer(); ?>
