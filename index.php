<?php
/**
 * The main template file
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();

// Get theme options
$ppdb_status = get_theme_mod('sekolah_ppdb_status', 'tutup');
$ppdb_start = get_theme_mod('sekolah_ppdb_start');
$ppdb_end = get_theme_mod('sekolah_ppdb_end');

// Get statistics
$jumlah_guru = wp_count_posts('guru')->publish;
$jumlah_siswa = get_theme_mod('sekolah_jumlah_siswa', 0);
$jumlah_prestasi = wp_count_posts('prestasi')->publish;
$tahun_berdiri = get_theme_mod('sekolah_tahun_berdiri', date('Y'));
?>

<!-- Hero Section -->
<section class="hero-section" id="beranda">
    <?php if (has_header_image()): ?>
        <img src="<?php header_image(); ?>" alt="<?php bloginfo('name'); ?>" class="hero-bg">
    <?php else: ?>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/kegiatanlomba.jpg'); ?>" 
             alt="<?php bloginfo('name'); ?>" class="hero-bg">
    <?php endif; ?>
    <div class="hero-overlay"></div>
    
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <div class="hero-content">
                    <span class="badge bg-warning text-dark mb-3 px-3 py-2">
                        <i class="bi bi-star-fill me-1"></i> Akreditasi <?php echo esc_html(get_theme_mod('sekolah_akreditasi', 'A')); ?>
                    </span>
                    <h1><?php bloginfo('name'); ?></h1>
                    <p class="tagline"><?php bloginfo('description'); ?></p>
                    
                    <div class="hero-buttons">
                        <?php if ($ppdb_status === 'buka'): ?>
                            <a href="<?php echo esc_url(home_url('/ppdb')); ?>" class="btn btn-hero btn-hero-primary">
                                <i class="bi bi-mortarboard-fill"></i> Daftar PPDB
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url(home_url('/portal-siswa')); ?>" class="btn btn-hero btn-hero-outline">
                            <i class="bi bi-person-workspace"></i> Portal Siswa
                        </a>
                        <a href="https://wa.me/<?php echo esc_attr(preg_replace('/[^0-9]/', '', get_theme_mod('sekolah_whatsapp', '08123456789'))); ?>" 
                           class="btn btn-hero btn-hero-outline" target="_blank">
                            <i class="bi bi-telephone-fill"></i> Hubungi Kami
                        </a>
                    </div>
                    
                    <!-- Hero Stats -->
                    <div class="hero-stats" data-aos="fade-up" data-aos-delay="200">
                        <div class="hero-stat">
                            <span class="hero-stat-number"><?php echo esc_html($jumlah_guru); ?>+</span>
                            <span class="hero-stat-label">Guru & Staff</span>
                        </div>
                        <div class="hero-stat">
                            <span class="hero-stat-number"><?php echo esc_html(number_format($jumlah_siswa)); ?>+</span>
                            <span class="hero-stat-label">Siswa</span>
                        </div>
                        <div class="hero-stat">
                            <span class="hero-stat-number"><?php echo esc_html($jumlah_prestasi); ?>+</span>
                            <span class="hero-stat-label">Prestasi</span>
                        </div>
                        <div class="hero-stat">
                            <span class="hero-stat-number"><?php echo esc_html(date('Y') - $tahun_berdiri); ?>+</span>
                            <span class="hero-stat-label">Tahun</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Sekolah -->
<section class="section kepala-sekolah-section" id="sambutan">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="kepala-sekolah-img">
                    <?php 
                    $kepala_sekolah_img = get_theme_mod('sekolah_kepala_sekolah_foto');
                    if ($kepala_sekolah_img): ?>
                        <img src="<?php echo esc_url($kepala_sekolah_img); ?>" 
                             alt="Kepala Sekolah" class="img-fluid">
                    <?php else: ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/kepala-sekolah.png'); ?>" 
                             alt="Kepala Sekolah" class="img-fluid">
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="kepala-sekolah-content">
                    <span class="text-primary fw-bold mb-2 d-block">SAMBUTAN</span>
                    <h3>Kepala <?php bloginfo('name'); ?></h3>
                    <p class="jabatan">
                        <?php echo esc_html(get_theme_mod('sekolah_kepala_sekolah_nama', 'Nama Kepala Sekolah')); ?>
                    </p>
                    <div class="sambutan">
                        <?php 
                        $sambutan = get_theme_mod('sekolah_sambutan', 
                            'Assalamu\'alaikum Warahmatullahi Wabarakatuh.' .
                            'Selamat datang di website resmi ' . get_bloginfo('name') . '. ' .
                            'Website ini hadir sebagai media informasi dan komunikasi untuk seluruh ' .
                            'stakeholder pendidikan.');
                        echo nl2br(esc_html(wp_trim_words($sambutan, 50)));
                        ?>
                    </div>
                    <a href="<?php echo esc_url(home_url('/sambutan-kepala-sekolah')); ?>" class="btn btn-primary">
                        Baca Selengkapnya <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Profil Singkat Sekolah -->
<section class="section section-light" id="profil">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Profil Singkat</h2>
            <p class="section-subtitle">
                Mengenal lebih dekat <?php bloginfo('name'); ?> yang berkomitmen 
                memberikan pendidikan berkualitas
            </p>
        </div>
        
        <div class="row g-4">
            <!-- Visi Misi -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                <div class="profil-card text-center">
                    <div class="profil-icon mx-auto">
                        <i class="bi bi-eye"></i>
                    </div>
                    <h4>Visi & Misi</h4>
                    <p>Menjadi sekolah unggul yang menghasilkan lulusan berkualitas dan berakhlak mulia</p>
                    <a href="<?php echo esc_url(home_url('/visi-misi')); ?>" class="btn btn-outline-primary btn-sm">
                        Selengkapnya
                    </a>
                </div>
            </div>
            
            <!-- Akreditasi -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="profil-card text-center">
                    <div class="profil-icon mx-auto">
                        <i class="bi bi-award"></i>
                    </div>
                    <h4>Akreditasi</h4>
                    <span class="stat-number"><?php echo esc_html(get_theme_mod('sekolah_akreditasi', 'A')); ?></span>
                    <p class="mb-3">Terakreditasi <?php echo esc_html(get_theme_mod('sekolah_akreditasi', 'A')); ?> 
                    oleh BAN-S/M</p>
                    <?php
                        $sertifikat_url = get_theme_mod('sekolah_sertifikat_akreditasi');
                        if (!empty($sertifikat_url)):
                    ?>
                        <a href="<?php echo esc_url($sertifikat_url); ?>" class="btn btn-sm btn-primary" download>
                            <i class="bi bi-download"></i> Sertifikat
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Jumlah Siswa -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="profil-card text-center">
                    <div class="profil-icon mx-auto">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4>Jumlah Siswa</h4>
                    <span class="stat-number"><?php echo esc_html(number_format($jumlah_siswa)); ?>+</span>
                    <p class="mb-0">Siswa aktif dari berbagai latar belakang</p>
                </div>
            </div>
            
            <!-- Jumlah Guru -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="profil-card text-center">
                    <div class="profil-icon mx-auto">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h4>Tenaga Pendidik</h4>
                    <span class="stat-number"><?php echo esc_html($jumlah_guru); ?>+</span>
                    <p class="mb-0">Guru profesional dan berkualifikasi</p>
                </div>
            </div>
        </div>
        
        <!-- Tahun Berdiri -->
        <div class="row mt-5">
            <div class="col-12 text-center" data-aos="zoom-in">
                <div class="bg-primary text-white rounded-4 p-4 d-inline-block">
                    <h4 class="mb-2 text-white">Berdiri Sejak Tahun <?php echo esc_html($tahun_berdiri); ?></h4>
                    <p class="mb-0"><?php echo esc_html(date('Y') - $tahun_berdiri); ?> tahun melayani dunia pendidikan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Informasi Akademik -->
<section class="section akademik-icon-section" id="akademik">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Informasi Akademik</h2>
            <p class="section-subtitle">
                Informasi lengkap mengenai kegiatan akademik dan kurikulum pembelajaran
            </p>
        </div>
        
        <div class="row g-4">
            <!-- Kurikulum -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                <div class="akademik-icon-card">
                    <div class="akademik-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h4>Kurikulum</h4>
                    <p>Kurikulum nasional yang disesuaikan dengan kebutuhan zaman</p>
                    <a href="<?php echo esc_url(home_url('/kurikulum')); ?>" class="btn btn-outline-primary btn-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
            
            <!-- Kelas -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="akademik-icon-card">
                    <div class="akademik-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4>Kelas</h4>
                    <p>Fasilitas kelas modern dengan teknologi pembelajaran terkini</p>
                    <a href="<?php echo esc_url(home_url('/kelas')); ?>" class="btn btn-outline-primary btn-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
            
            <!-- Jadwal -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="akademik-icon-card">
                    <div class="akademik-icon">
                        <i class="bi bi-calendar-week"></i>
                    </div>
                    <h4>Jadwal Pelajaran</h4>
                    <p>Jadwal pembelajaran yang terstruktur dan efektif</p>
                    <a href="<?php echo esc_url(home_url('/jadwal-pelajaran')); ?>" class="btn btn-outline-primary btn-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
            
            <!-- Ekstrakurikuler -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="akademik-icon-card">
                    <div class="akademik-icon">
                        <i class="bi bi-palette"></i>
                    </div>
                    <h4>Ekstrakurikuler</h4>
                    <p>Berbagai kegiatan ekstrakurikuler untuk mengembangkan bakat</p>
                    <a href="<?php echo esc_url(home_url('/ekstrakurikuler')); ?>" class="btn btn-outline-primary btn-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Berita & Pengumuman -->
<section class="section" id="berita">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Berita & Pengumuman</h2>
            <p class="section-subtitle">
                Update terbaru seputar kegiatan dan informasi penting sekolah
            </p>
        </div>
        
        <div class="row g-4">
            <?php
            $berita_args = array(
                'post_type'      => array('post', 'pengumuman'),
                'posts_per_page' => 3,
                'post_status'    => 'publish',
            );
            $berita_query = new WP_Query($berita_args);
            
            if ($berita_query->have_posts()):
                $delay = 0;
                while ($berita_query->have_posts()):
                    $berita_query->the_post();
                    $post_type = get_post_type();
                    // Guard against empty categories to avoid undefined offset notices
                    if ($post_type === 'pengumuman') {
                        $kategori = 'Pengumuman';
                    } else {
                        $categories = get_the_category();
                        if (!empty($categories) && !is_wp_error($categories) && isset($categories[0]->name)) {
                            $kategori = $categories[0]->name;
                        } else {
                            $kategori = 'Berita';
                        }
                    }
            ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
                    <article class="berita-card">
                        <div class="berita-thumbnail">
                            <?php if (has_post_thumbnail()): ?>
                                <?php the_post_thumbnail('sekolah-card'); ?>
                            <?php else: ?>
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/berita-placeholder.jpg'); ?>" 
                                     alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                            <span class="berita-kategori"><?php echo esc_html($kategori); ?></span>
                        </div>
                        <div class="berita-content">
                            <div class="berita-meta">
                                <span><i class="bi bi-calendar3"></i> <?php echo sekolah_format_date(get_the_date()); ?></span>
                                <span><i class="bi bi-person"></i> <?php the_author(); ?></span>
                            </div>
                            <h4>
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h4>
                            <p class="berita-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php
                    $delay += 100;
                endwhile;
                wp_reset_postdata();
            else:
            ?>
                <div class="col-12 text-center">
                    <p>Belum ada berita atau pengumuman.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?php echo esc_url(home_url('/berita')); ?>" class="btn btn-primary">
                Lihat Semua Berita <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Prestasi Sekolah -->
<section class="section section-light" id="prestasi">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Prestasi Sekolah</h2>
            <p class="section-subtitle">
                Berbagai prestasi gemilang yang diraih oleh siswa dan sekolah
            </p>
        </div>
        
        <div class="row g-4">
            <?php
            $prestasi_args = array(
                'post_type'      => 'prestasi',
                'posts_per_page' => 6,
                'post_status'    => 'publish',
            );
            $prestasi_query = new WP_Query($prestasi_args);
            
            if ($prestasi_query->have_posts()):
                $delay = 0;
                while ($prestasi_query->have_posts()):
                    $prestasi_query->the_post();
                    $nama_siswa = get_post_meta(get_the_ID(), '_prestasi_nama_siswa', true);
                    $lomba = get_post_meta(get_the_ID(), '_prestasi_lomba', true);
                    $tingkat_terms = get_the_terms(get_the_ID(), 'tingkat_prestasi');
                    $tingkat = $tingkat_terms && !is_wp_error($tingkat_terms) ? $tingkat_terms[0]->name : 'Kabupaten';
                    $tingkat_class = strtolower(str_replace(' ', '-', $tingkat));
            ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
                    <div class="prestasi-card">
                        <div class="prestasi-img">
                            <?php if (has_post_thumbnail()): ?>
                                <?php the_post_thumbnail('sekolah-card'); ?>
                            <?php else: ?>
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/prestasi-placeholder.jpg'); ?>" 
                                     alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="prestasi-content">
                            <span class="prestasi-tingkat tingkat-<?php echo esc_attr($tingkat_class); ?>">
                                <?php echo esc_html($tingkat); ?>
                            </span>
                            <p class="prestasi-siswa mt-2"><?php echo esc_html($nama_siswa); ?></p>
                            <h5 class="prestasi-lomba"><?php echo esc_html($lomba); ?></h5>
                            <p class="text-muted mb-0">
                                <i class="bi bi-trophy"></i> <?php the_title(); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php
                    $delay += 100;
                endwhile;
                wp_reset_postdata();
            else:
            ?>
                <div class="col-12 text-center">
                    <p>Belum ada data prestasi.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?php echo esc_url(home_url('/prestasi')); ?>" class="btn btn-primary">
                Lihat Semua Prestasi <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Galeri Foto -->
<section class="section" id="galeri">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Galeri Kegiatan</h2>
            <p class="section-subtitle">
                Dokumentasi berbagai kegiatan dan momen berkesan di sekolah
            </p>
        </div>
        
        <div class="row g-3">
            <?php
            $galeri_args = array(
                'post_type'      => 'galeri',
                'posts_per_page' => 8,
                'post_status'    => 'publish',
            );
            $galeri_query = new WP_Query($galeri_args);
            
            if ($galeri_query->have_posts()):
                $delay = 0;
                while ($galeri_query->have_posts()):
                    $galeri_query->the_post();
            ?>
                <div class="col-6 col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="<?php echo esc_attr($delay); ?>">
                    <div class="galeri-item" data-bs-toggle="modal" data-bs-target="#galeriModal<?php echo get_the_ID(); ?>">
                        <?php if (has_post_thumbnail()): ?>
                            <?php the_post_thumbnail('sekolah-square', array('class' => 'img-fluid')); ?>
                        <?php else: ?>
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/galeri-placeholder.jpg'); ?>" 
                                 alt="<?php the_title_attribute(); ?>" class="img-fluid">
                        <?php endif; ?>
                        <div class="galeri-overlay">
                            <i class="bi bi-zoom-in"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Modal -->
                <div class="modal fade" id="galeriModal<?php echo get_the_ID(); ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?php the_title(); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <?php if (has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('large', array('class' => 'img-fluid')); ?>
                                <?php endif; ?>
                                <?php if (get_the_content()): ?>
                                    <p class="mt-3"><?php the_content(); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
                    $delay += 50;
                endwhile;
                wp_reset_postdata();
            else:
            ?>
                <div class="col-12 text-center">
                    <p>Belum ada foto di galeri.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?php echo esc_url(home_url('/galeri')); ?>" class="btn btn-primary">
                Lihat Semua Galeri <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Kalender Akademik -->
<section class="section section-light" id="kalender">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Kalender Akademik</h2>
            <p class="section-subtitle">
                Jadwal kegiatan akademik dan non-akademik sepanjang tahun ajaran
            </p>
        </div>
        
        <div class="row">
            <div class="col-lg-8 mx-auto" data-aos="fade-up">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="<?php echo esc_url(home_url('/kalender-akademik')); ?>" class="btn btn-primary">
                Lihat Detail Kalender <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- CTA PPDB Section -->
<?php if ($ppdb_status === 'buka'): ?>
<section class="cta-section" id="ppdb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="zoom-in">
                <span class="badge bg-white text-success mb-3 px-4 py-2 fs-6">
                    <i class="bi bi-check-circle-fill me-2"></i> PPDB Dibuka
                </span>
                <h2>Pendaftaran Peserta Didik Baru Telah Dibuka!</h2>
                <p class="mb-4">
                    Daftarkan putra-putri Anda segera. Kuota terbatas!
                    <?php if ($ppdb_end): ?>
                        <br>Pendaftaran ditutup tanggal <strong><?php echo esc_html(sekolah_format_date($ppdb_end)); ?></strong>
                    <?php endif; ?>
                </p>
                <a href="<?php echo esc_url(home_url('/ppdb')); ?>" class="btn btn-cta-large pulse">
                    <i class="bi bi-mortarboard-fill"></i> DAFTAR SEKARANG
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Guru & Staff Preview -->
<section class="section" id="guru">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Guru & Tenaga Pendidik</h2>
            <p class="section-subtitle">
                Profil guru dan tenaga pendidik profesional kami
            </p>
        </div>
        
        <div class="row g-4">
            <?php
            $guru_args = array(
                'post_type'      => 'guru',
                'posts_per_page' => 4,
                'post_status'    => 'publish',
            );
            $guru_query = new WP_Query($guru_args);
            
            if ($guru_query->have_posts()):
                $delay = 0;
                while ($guru_query->have_posts()):
                    $guru_query->the_post();
                    $jabatan = get_post_meta(get_the_ID(), '_guru_jabatan', true);
                    $mapel_terms = get_the_terms(get_the_ID(), 'mata_pelajaran');
                    $mapel = $mapel_terms && !is_wp_error($mapel_terms) ? $mapel_terms[0]->name : '';
            ?>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
                    <div class="text-center">
                        <div class="mb-3">
                            <?php if (has_post_thumbnail()): ?>
                                <?php the_post_thumbnail('sekolah-square', array('class' => 'rounded-circle mx-auto', 'style' => 'width: 150px; height: 150px; object-fit: cover;')); ?>
                            <?php else: ?>
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/guru-placeholder.jpg'); ?>" 
                                     alt="<?php the_title_attribute(); ?>" 
                                     class="rounded-circle mx-auto" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                        <h5 class="mb-1"><?php the_title(); ?></h5>
                        <p class="text-primary mb-1"><?php echo esc_html($jabatan); ?></p>
                        <?php if ($mapel): ?>
                            <small class="text-muted"><?php echo esc_html($mapel); ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            <?php
                    $delay += 100;
                endwhile;
                wp_reset_postdata();
            else:
            ?>
                <div class="col-12 text-center">
                    <p>Belum ada data guru.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?php echo esc_url(home_url('/guru')); ?>" class="btn btn-primary">
                Lihat Semua Guru <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- FullCalendar Initialization -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    if (calendarEl && typeof FullCalendar !== 'undefined') {
        var calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'id',
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,listMonth'
            },
            events: function(info, successCallback, failureCallback) {
                // Fetch events via AJAX
                fetch(sekolah_ajax.ajax_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=sekolah_get_events&nonce=' + sekolah_ajax.nonce
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        successCallback(data.data);
                    } else {
                        failureCallback(data.data);
                    }
                })
                .catch(error => {
                    failureCallback(error);
                });
            },
            eventClick: function(info) {
                info.jsEvent.preventDefault();
                if (info.event.url) {
                    window.open(info.event.url, '_blank');
                }
            }
        });
        calendar.render();
    }
});
</script>

<?php
get_footer();
