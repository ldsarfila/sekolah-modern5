<?php
/**
 * Template part for displaying pengumuman posts
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

$kategori_terms = get_the_terms(get_the_ID(), 'kategori_pengumuman');
$kategori = $kategori_terms && !is_wp_error($kategori_terms) ? $kategori_terms[0]->name : 'Umum';
?>

<div class="col-md-6 col-lg-4 mb-4">
    <article class="card h-100 berita-card">
        <div class="berita-thumbnail" style="height: 200px;">
            <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('sekolah-card'); ?>
            <?php else: ?>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/berita-placeholder.jpg'); ?>" 
                     alt="<?php the_title_attribute(); ?>">
            <?php endif; ?>
            <span class="berita-kategori"><?php echo esc_html($kategori); ?></span>
        </div>
        
        <div class="card-body">
            <div class="berita-meta mb-2">
                <span class="text-muted small">
                    <i class="bi bi-calendar3 text-primary"></i> 
                    <?php echo sekolah_format_date(get_the_date()); ?>
                </span>
            </div>
            
            <h5 class="card-title">
                <a href="<?php the_permalink(); ?>" class="text-decoration-none">
                    <?php the_title(); ?>
                </a>
            </h5>
            
            <p class="card-text text-muted">
                <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
            </p>
            
            <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outline-primary">
                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </article>
</div>
