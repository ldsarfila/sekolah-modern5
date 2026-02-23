<?php
/**
 * The template for displaying search results pages
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();

$search_query = get_search_query();
?>

<section class="page-header">
    <div class="container">
        <h1>Hasil Pencarian</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pencarian: <?php echo esc_html($search_query); ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="content-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="search-info mb-4">
                    <p class="text-muted">
                        Menampilkan hasil pencarian untuk: <strong>"<?php echo esc_html($search_query); ?>"</strong>
                    </p>
                </div>
                
                <?php if (have_posts()): ?>
                    <div class="row g-4">
                        <?php while (have_posts()): the_post(); ?>
                            <div class="col-md-6">
                                <article class="card h-100">
                                    <?php if (has_post_thumbnail()): ?>
                                        <div class="card-img-top" style="height: 180px; overflow: hidden;">
                                            <?php the_post_thumbnail('medium', array('class' => 'w-100 h-100', 'style' => 'object-fit: cover;')); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body">
                                        <span class="badge bg-primary mb-2">
                                            <?php echo esc_html(get_post_type_object(get_post_type())->label); ?>
                                        </span>
                                        
                                        <h5 class="card-title">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php echo highlight_search_term(get_the_title(), $search_query); ?>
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
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-5">
                        <?php sekolah_pagination(); ?>
                    </div>
                    
                <?php else: ?>
                    <div class="alert alert-info">
                        <h4 class="alert-heading">Tidak ada hasil</h4>
                        <p>Maaf, tidak ada hasil yang cocok dengan pencarian "<?php echo esc_html($search_query); ?>".</p>
                        <hr>
                        <p class="mb-0">Coba kata kunci lain atau periksa ejaan Anda.</p>
                    </div>
                    
                    <div class="search-suggestions mt-4">
                        <h5>Saran Pencarian:</h5>
                        <ul>
                            <li>Periksa ejaan kata kunci</li>
                            <li>Coba kata kunci yang lebih umum</li>
                            <li>Coba kata kunci yang berbeda</li>
                            <li>Gunakan kata kunci yang lebih pendek</li>
                        </ul>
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

/**
 * Helper function to highlight search term
 */
function highlight_search_term($text, $search_term) {
    $search_term = esc_html($search_term);
    $text = esc_html($text);
    return preg_replace('/(' . preg_quote($search_term, '/') . ')/i', '<mark>$1</mark>', $text);
}
