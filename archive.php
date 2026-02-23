<?php
/**
 * The template for displaying archive pages
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();

$post_type = get_post_type();
$post_type_obj = get_post_type_object($post_type);
$title = $post_type_obj ? $post_type_obj->label : post_type_archive_title('', false);
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><?php echo esc_html($title); ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html($title); ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Content Area -->
<section class="content-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <?php if (have_posts()): ?>
                    <div class="row g-4">
                        <?php
                        while (have_posts()):
                            the_post();
                        ?>
                            <div class="col-md-6">
                                <article class="berita-card h-100">
                                    <div class="berita-thumbnail">
                                        <?php if (has_post_thumbnail()): ?>
                                            <?php the_post_thumbnail('sekolah-card'); ?>
                                        <?php else: ?>
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/placeholder.jpg'); ?>" 
                                                 alt="<?php the_title_attribute(); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="berita-content">
                                        <div class="berita-meta">
                                            <span><i class="bi bi-calendar3"></i> <?php echo sekolah_format_date(get_the_date()); ?></span>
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
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-5">
                        <?php sekolah_pagination(); ?>
                    </div>
                    
                <?php else: ?>
                    <div class="alert alert-info">
                        <h4 class="alert-heading">Tidak ada data</h4>
                        <p>Belum ada <?php echo esc_html(strtolower($title)); ?> yang dipublikasikan.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
