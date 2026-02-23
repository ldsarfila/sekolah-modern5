<?php
/**
 * Template for displaying search form
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="input-group">
        <input type="search" 
               class="form-control" 
               placeholder="Cari..." 
               value="<?php echo get_search_query(); ?>" 
               name="s"
               aria-label="Search">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i>
        </button>
    </div>
</form>
