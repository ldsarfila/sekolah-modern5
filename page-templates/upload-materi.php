<?php
/**
 * Template Name: Upload Elearning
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
                            <a class="nav-link active" href="<?php echo esc_url(home_url('/upload-materi')); ?>">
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
                    <h1 class="h2">Upload Elearning</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                    </div>
                </div>
                
                <!-- Form Upload Elearning -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-cloud-upload"></i> Upload Elearning Baru</h5>
                    </div>
                    <div class="card-body">
                        <form id="uploadMateriForm" enctype="multipart/form-data">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="kelasMateri" class="form-label">Pilih Kelas</label>
                                    <select class="form-select" id="kelasMateri" name="kelasMateri" required>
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
                                <div class="col-md-6">
                                    <label for="mataPelajaranMateri" class="form-label">Mata Pelajaran</label>
                                    <select class="form-select" id="mataPelajaranMateri" name="mataPelajaranMateri" required>
                                        <option value="">-- Pilih Mata Pelajaran --</option>
                                        <option value="Matematika">Matematika</option>
                                        <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                        <option value="IPA">IPA</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="judulMateri" class="form-label">Judul Materi</label>
                                <input type="text" class="form-control" id="judulMateri" name="judulMateri" placeholder="Contoh: Bab 1 - Bilangan Real" required>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsiMateri" class="form-label">Deskripsi Materi</label>
                                <textarea class="form-control" id="deskripsiMateri" name="deskripsiMateri" rows="3" placeholder="Jelaskan konten materi..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="linkYoutube" class="form-label">Link Video YouTube <span class="badge bg-info">Opsional</span></label>
                                <input type="url" class="form-control" id="linkYoutube" name="linkYoutube" placeholder="https://www.youtube.com/watch?v=...">
                                <small class="form-text text-muted">Masukkan link video YouTube (contoh: https://www.youtube.com/watch?v=dQw4w9WgXcQ atau https://youtu.be/dQw4w9WgXcQ)</small>
                            </div>

                            <div class="mb-3">
                                <label for="fileMateri" class="form-label">Pilih File Materi</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" id="fileMateri" name="fileMateri" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" required>
                                    <span class="input-group-text"><i class="bi bi-paperclip"></i></span>
                                </div>
                                <small class="form-text text-muted">Format: PDF, DOC, DOCX, PPT, PPTX, ZIP (Max: 50MB)</small>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-cloud-upload"></i> Unggah Materi
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="bi bi-arrow-clockwise"></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Daftar Materi -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-file-earmark"></i> Daftar Materi</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal Upload</th>
                                        <th>Judul Materi</th>
                                        <th>Kelas</th>
                                        <th>Mata Pelajaran</th>
                                        <th>File</th>
                                        <th>Video</th>
                                        <th>Diunduh</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>15 Feb 2026</td>
                                        <td>Bab 1 - Bilangan Real</td>
                                        <td>X IPA 1</td>
                                        <td>Matematika</td>
                                        <td>
                                            <span class="badge bg-info">PDF</span>
                                            <small class="text-muted">(2.5 MB)</small>
                                        </td>
                                        <td>
                                            <a href="https://youtu.be/example" target="_blank" class="btn btn-sm btn-danger" title="Tonton Video">
                                                <i class="bi bi-play-circle"></i>
                                            </a>
                                        </td>
                                        <td><span class="badge bg-secondary">23</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" title="Download"><i class="bi bi-download"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>14 Feb 2026</td>
                                        <td>Panduan Soal UTS</td>
                                        <td>X IPA 2</td>
                                        <td>Bahasa Indonesia</td>
                                        <td>
                                            <span class="badge bg-warning text-dark">DOCX</span>
                                            <small class="text-muted">(1.2 MB)</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">-</span>
                                        </td>
                                        <td><span class="badge bg-secondary">15</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" title="Download"><i class="bi bi-download"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></button>
                                        </td>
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
