<?php
/**
 * Template Name: Kurikulum
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();
?>

<section class="page-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px 0;">
    <div class="container">
        <h1 class="mb-2">Kurikulum</h1>
        <p class="lead mb-0">Kurikulum nasional yang disesuaikan dengan kebutuhan pendidikan modern</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Kurikulum Overview -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-book-fill"></i> Standar Kurikulum</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            <?php bloginfo('name'); ?> menerapkan kurikulum yang telah disetujui oleh Kementerian Pendidikan dan Kebudayaan. 
                            Kurikulum kami dirancang untuk mengembangkan kompetensi siswa dari berbagai aspek: kognitif, afektif, dan psikomotor.
                        </p>
                        
                        <div class="row g-3 mt-3">
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <h6 class="mb-2"><i class="bi bi-check-circle text-success"></i> Standar Kompetensi</h6>
                                    <p class="mb-0 small">Mengikuti standar nasional yang berlaku</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <h6 class="mb-2"><i class="bi bi-check-circle text-success"></i> Integrasi Teknologi</h6>
                                    <p class="mb-0 small">Pembelajaran berbasis digital dan inovatif</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <h6 class="mb-2"><i class="bi bi-check-circle text-success"></i> Pendekatan Holistik</h6>
                                    <p class="mb-0 small">Mengembangkan karakter dan kepribadian siswa</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <h6 class="mb-2"><i class="bi bi-check-circle text-success"></i> Fleksibilitas</h6>
                                    <p class="mb-0 small">Disesuaikan dengan kebutuhan lokal dan global</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mata Pelajaran -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-list-check"></i> Mata Pelajaran Utama</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            <?php
                            $mata_pelajaran = array(
                                'Bahasa Indonesia' => '<i class="bi bi-chat-dots"></i>',
                                'Matematika' => '<i class="bi bi-calculator"></i>',
                                'Ilmu Pengetahuan Alam' => '<i class="bi bi-beaker"></i>',
                                'Ilmu Pengetahuan Sosial' => '<i class="bi bi-globe"></i>',
                                'Bahasa Inggris' => '<i class="bi bi-translate"></i>',
                                'Pendidikan Jasmani' => '<i class="bi bi-activity"></i>',
                                'Seni Budaya' => '<i class="bi bi-palette"></i>',
                                'Pendidikan Agama' => '<i class="bi bi-heart"></i>',
                            );
                            foreach ($mata_pelajaran as $pelajaran => $icon):
                            ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="p-3 d-flex align-items-center gap-2 border rounded">
                                        <span style="font-size: 1.5rem; color: #667eea;"><?php echo $icon; ?></span>
                                        <span><?php echo esc_html($pelajaran); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Info Box -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Info Kurikulum</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <strong>Jenis Kurikulum:</strong><br>
                                <small>Kurikulum Nasional</small>
                            </li>
                            <li class="mb-3">
                                <strong>Penghubung:</strong><br>
                                <small><?php echo esc_html(get_theme_mod('sekolah_email', 'info@sekolah.sch.id')); ?></small>
                            </li>
                            <li class="mb-3">
                                <strong>Durasi Pembelajaran:</strong><br>
                                <small>6 hari per minggu</small>
                            </li>
                            <li>
                                <strong>Jam Efektif:</strong><br>
                                <small>7 hingga 8 jam per hari</small>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Download -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-download"></i> Dokumen</h5>
                    </div>
                    <div class="card-body">
                        <p class="small text-muted mb-3">Download dokumen kurikulum lengkap</p>
                        <a href="#" class="btn btn-sm btn-outline-primary btn-block mb-2" style="width: 100%;">
                            <i class="bi bi-file-pdf"></i> Struktur Kurikulum
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-primary btn-block" style="width: 100%;">
                            <i class="bi bi-file-pdf"></i> Silabus Pelajaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
?>
