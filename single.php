<?php
/**
 * The template for displaying all single posts
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/berita')); ?>">Berita</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php the_title(); ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Content Area -->
<section class="content-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <?php
                while (have_posts()):
                    the_post();
                ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('card'); ?>>
                        <?php if (has_post_thumbnail()): ?>
                            <div class="card-img-top">
                                <?php the_post_thumbnail('large', array('class' => 'w-100')); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="card-body p-4">
                            <!-- Meta -->
                            <div class="d-flex align-items-center text-muted mb-3">
                                <span class="me-3">
                                    <i class="bi bi-calendar3 text-primary"></i> 
                                    <?php echo sekolah_format_date(get_the_date()); ?>
                                </span>
                                <span class="me-3">
                                    <i class="bi bi-person text-primary"></i> 
                                    <?php the_author(); ?>
                                </span>
                                <span>
                                    <i class="bi bi-folder text-primary"></i> 
                                    <?php the_category(', '); ?>
                                </span>
                            </div>
                            
                            <!-- Title -->
                            <h1 class="card-title h2 mb-4"><?php the_title(); ?></h1>
                            
                            <!-- Content -->
                            <div class="entry-content">
                                <?php the_content(); ?>
                            </div>
                            
                            <!-- Tags -->
                            <?php if (has_tag()): ?>
                                <div class="mt-4 pt-4 border-top">
                                    <i class="bi bi-tags text-primary"></i> 
                                    <?php the_tags('', ', '); ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Share -->
                            <div class="mt-4 pt-4 border-top">
                                <h6>Bagikan:</h6>
                                <div class="d-flex gap-2">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" 
                                       target="_blank" rel="noopener" class="btn btn-sm btn-primary">
                                        <i class="bi bi-facebook"></i> Facebook
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
                                       target="_blank" rel="noopener" class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-twitter"></i> Twitter
                                    </a>
                                    <a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>" 
                                       target="_blank" rel="noopener" class="btn btn-sm btn-success">
                                        <i class="bi bi-whatsapp"></i> WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                    
                    <!-- Author Box -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <?php echo get_avatar(get_the_author_meta('ID'), 80, '', '', array('class' => 'rounded-circle me-3')); ?>
                                <div>
                                    <h5 class="mb-1"><?php the_author(); ?></h5>
                                    <p class="text-muted mb-2"><?php echo wp_trim_words(get_the_author_meta('description'), 20); ?></p>
                                    <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="btn btn-sm btn-outline-primary">
                                        Lihat Semua Postingan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Related Posts -->
                    <?php
                    $related_posts = sekolah_get_related_posts();
                    if ($related_posts && $related_posts->have_posts()):
                    ?>
                        <div class="mt-4">
                            <h4 class="mb-3">Berita Terkait</h4>
                            <div class="row g-4">
                                <?php while ($related_posts->have_posts()): $related_posts->the_post(); ?>
                                    <div class="col-md-6">
                                        <div class="card h-100">
                                            <?php if (has_post_thumbnail()): ?>
                                                <div class="card-img-top" style="height: 150px; overflow: hidden;">
                                                    <?php the_post_thumbnail('medium', array('class' => 'w-100 h-100', 'style' => 'object-fit: cover;')); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="card-body">
                                                <h6 class="card-title">
                                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3"></i> <?php echo get_the_date(); ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; wp_reset_postdata(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Comments -->
                    <?php
                    if (comments_open() || get_comments_number()):
                        comments_template();
                    endif;
                    ?>
                    
                <?php endwhile; ?>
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
