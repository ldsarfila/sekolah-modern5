<?php
/**
 * Template Name: Cetak Rapor
 * Template Post Type: page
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
                            <a class="nav-link" href="<?php echo esc_url(home_url('/portal-guru')); ?>">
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
                            <a class="nav-link active" href="<?php echo esc_url(home_url('/rapor-siswa')); ?>">
                                <i class="bi bi-file-earmark-text"></i> Cetak Rapor
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Cetak Rapor</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                    </div>
                </div>
                
                <!-- Form Cetak Rapor -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Form Cetak Rapor Siswa</h5>
                    </div>
                    <div class="card-body">
                        <form id="cetakRaporForm">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="kelasRapor" class="form-label">Pilih Kelas</label>
                                    <select class="form-select" id="kelasRapor" name="kelasRapor" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <option value="VII-A">VII A</option>
                                        <option value="VII-B">VII B</option>
                                        <option value="VII-C">VII C</option>
                                        <option value="VIII-A">VIII A</option>
                                        <option value="VIII-B">VIII B</option>
                                        <option value="VIII-C">VIII C</option>
                                        <option value="IX-A">IX A</option>
                                        <option value="IX-B">IX B</option>
                                        <option value="IX-C">IX C</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="semester" class="form-label">Pilih Semester</label>
                                    <select class="form-select" id="semester" name="semester" required>
                                        <option value="">-- Pilih Semester --</option>
                                        <option value="1">Semester 1</option>
                                        <option value="2">Semester 2</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="tahunAjaran" class="form-label">Tahun Ajaran</label>
                                    <select class="form-select" id="tahunAjaran" name="tahunAjaran" required>
                                        <option value="">-- Pilih Tahun --</option>
                                        <option value="2025-2026" selected>2025/2026</option>
                                        <option value="2026-2027">2026/2027</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-printer"></i> Cetak Rapor Semua Siswa
                                </button>
                                <button type="button" class="btn btn-info">
                                    <i class="bi bi-eye"></i> Preview
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Daftar Rapor Siswa -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-check"></i> Daftar Rapor Kelas X IPA 1 - Semester 1 - TA 2025/2026</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Nilai Akhir</th>
                                        <th>Predikat</th>
                                        <th>Tanggal Cetak</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>10001</td>
                                        <td>Ahmad Rivandi</td>
                                        <td>85</td>
                                        <td><span class="badge bg-success">A</span></td>
                                        <td>15 Feb 2026</td>
                                        <td><span class="badge bg-success">Selesai</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" title="Download"><i class="bi bi-download"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Cetak"><i class="bi bi-printer"></i></button>
                                            <button class="btn btn-sm btn-info" title="Lihat"><i class="bi bi-eye"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>10002</td>
                                        <td>Budi Santoso</td>
                                        <td>78</td>
                                        <td><span class="badge bg-info">B</span></td>
                                        <td>15 Feb 2026</td>
                                        <td><span class="badge bg-success">Selesai</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" title="Download"><i class="bi bi-download"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Cetak"><i class="bi bi-printer"></i></button>
                                            <button class="btn btn-sm btn-info" title="Lihat"><i class="bi bi-eye"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>10003</td>
                                        <td>Citra Dewi</td>
                                        <td>92</td>
                                        <td><span class="badge bg-success">A</span></td>
                                        <td>15 Feb 2026</td>
                                        <td><span class="badge bg-success">Selesai</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" title="Download"><i class="bi bi-download"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Cetak"><i class="bi bi-printer"></i></button>
                                            <button class="btn btn-sm btn-info" title="Lihat"><i class="bi bi-eye"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>10004</td>
                                        <td>Diana Kusuma</td>
                                        <td>88</td>
                                        <td><span class="badge bg-success">A</span></td>
                                        <td>15 Feb 2026</td>
                                        <td><span class="badge bg-success">Selesai</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" title="Download"><i class="bi bi-download"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Cetak"><i class="bi bi-printer"></i></button>
                                            <button class="btn btn-sm btn-info" title="Lihat"><i class="bi bi-eye"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>10005</td>
                                        <td>Eka Pratama</td>
                                        <td>75</td>
                                        <td><span class="badge bg-info">B</span></td>
                                        <td>-</td>
                                        <td><span class="badge bg-warning text-dark">Belum</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-success" title="Cetak"><i class="bi bi-printer"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <nav aria-label="Page navigation" class="mt-3">
                            <ul class="pagination justify-content-center">
                                <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">Selanjutnya</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Info Cetak -->
                <div class="alert alert-info mt-4">
                    <h5><i class="bi bi-info-circle"></i> Informasi Cetak Rapor</h5>
                    <ul class="mb-0">
                        <li>Rapor dapat dicetak setelah semua nilai telah diinput</li>
                        <li>Format cetak akan menghasilkan file PDF siap cetak</li>
                        <li>Kepala sekolah dan guru wali kelas harus menandatangani rapor</li>
                        <li>Rapor akan diberikan kepada siswa pada akhir semester</li>
                    </ul>
                </div>
            </main>
        </div>
    </div>
</div>

<?php get_footer(); ?>
