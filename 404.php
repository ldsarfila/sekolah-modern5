<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();
?>

<section class="page-header">
    <div class="container">
        <h1>404 - Halaman Tidak Ditemukan</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">404</li>
            </ol>
        </nav>
    </div>
</section>

<section class="content-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="error-404" data-aos="fade-up">
                    <div class="error-icon mb-4">
                        <i class="bi bi-exclamation-circle text-primary" style="font-size: 120px;"></i>
                    </div>
                    
                    <h2 class="mb-3">Oops! Halaman Tidak Ditemukan</h2>
                    <p class="lead text-muted mb-4">
                        Maaf, halaman yang Anda cari tidak dapat ditemukan. 
                        Mungkin halaman telah dihapus, dipindahkan, atau URL yang Anda masukkan salah.
                    </p>
                    
                    <div class="search-form mb-4">
                        <h5 class="mb-3">Coba cari apa yang Anda butuhkan:</h5>
                        <?php get_search_form(); ?>
                    </div>
                    
                    <div class="quick-links mb-4">
                        <h5 class="mb-3">Atau kunjungi halaman berikut:</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                                <i class="bi bi-house"></i> Beranda
                            </a>
                            <a href="<?php echo esc_url(home_url('/profil')); ?>" class="btn btn-outline-primary">
                                Profil Sekolah
                            </a>
                            <a href="<?php echo esc_url(home_url('/berita')); ?>" class="btn btn-outline-primary">
                                Berita
                            </a>
                            <a href="<?php echo esc_url(home_url('/kontak')); ?>" class="btn btn-outline-primary">
                                Kontak Kami
                            </a>
                        </div>
                    </div>
                    
                    <div class="help-section">
                        <p class="text-muted">
                            Butuh bantuan? <a href="<?php echo esc_url(home_url('/kontak')); ?>">Hubungi kami</a> 
                            atau kirim email ke <a href="mailto:<?php echo esc_attr(get_theme_mod('sekolah_email', 'info@sekolah.sch.id')); ?>">
                            <?php echo esc_html(get_theme_mod('sekolah_email', 'info@sekolah.sch.id')); ?></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
