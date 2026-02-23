<?php
/**
 * The header for our theme
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    <meta name="keywords" content="sekolah, pendidikan, ppdb, <?php echo esc_attr(get_bloginfo('name')); ?>">
    <meta name="author" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?>">
    <meta property="og:description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>">
    <meta property="og:image" content="<?php echo esc_url(get_template_directory_uri() . '/assets/images/og-image.jpg'); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo esc_url(get_template_directory_uri() . '/assets/images/favicon.ico'); ?>">
    
    <!-- Bootstrap Icons (pastikan ini ada) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Top Bar -->
<div class="top-bar d-none d-lg-block">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <span class="me-4">
                    <i class="bi bi-telephone-fill"></i>
                    <?php echo esc_html(get_theme_mod('sekolah_telepon', '(021) 1234-5678')); ?>
                </span>
                <span>
                    <i class="bi bi-envelope-fill"></i>
                    <?php echo esc_html(get_theme_mod('sekolah_email', 'info@sekolah.sch.id')); ?>
                </span>
            </div>
            <div class="col-md-6 text-end">
                <span class="me-3">
                    <i class="bi bi-geo-alt-fill"></i>
                    <?php echo esc_html(wp_trim_words(get_theme_mod('sekolah_alamat', 'Alamat Sekolah'), 5)); ?>
                </span>
                <div class="d-inline-flex gap-2 ms-3">
                    <?php if (get_theme_mod('sekolah_facebook')): ?>
                        <a href="<?php echo esc_url(get_theme_mod('sekolah_facebook')); ?>" target="_blank" rel="noopener">
                            <i class="bi bi-facebook"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (get_theme_mod('sekolah_instagram')): ?>
                        <a href="<?php echo esc_url(get_theme_mod('sekolah_instagram')); ?>" target="_blank" rel="noopener">
                            <i class="bi bi-instagram"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (get_theme_mod('sekolah_youtube')): ?>
                        <a href="<?php echo esc_url(get_theme_mod('sekolah_youtube')); ?>" target="_blank" rel="noopener">
                            <i class="bi bi-youtube"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header" id="mainHeader">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- Brand/Logo -->
            <a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>">
                <?php if (has_custom_logo()): ?>
                    <?php the_custom_logo(); ?>
                <?php else: ?>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-sekolah.png'); ?>" 
                         alt="<?php bloginfo('name'); ?>" class="brand-logo">
                <?php endif; ?>
                <div class="brand-text">
                    <h5><?php bloginfo('name'); ?></h5>
                    <span><?php bloginfo('description'); ?></span>
                </div>
            </a>
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" 
                    aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Desktop Menu - HANYA DITAMBAHKAN CLASS 'main-menu' UNTUK MEMASTIKAN MENU TERLIHAT -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <?php
                wp_nav_menu(array(
                    'theme_location'  => 'primary',
                    'container'       => false,
                    'menu_class'      => 'navbar-nav ms-auto align-items-center main-menu',
                    'fallback_cb'     => 'wp_page_menu',
                    'depth'           => 3,
                    'walker'          => new Bootstrap_Menu_Walker(),
                    'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                ));
                ?>
                
                <!-- Portal Login Button (TIDAK DIUBAH) -->
                <div class="ms-3">
                    <?php if (is_user_logged_in()): ?>
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="userMenu" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i>
                                <?php echo esc_html(wp_get_current_user()->display_name); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                                <?php if (current_user_can('siswa')): ?>
                                    <li><a class="dropdown-item" href="<?php echo esc_url(home_url('/portal-siswa')); ?>">
                                        <i class="bi bi-speedometer2"></i> Dashboard
                                    </a></li>
                                <?php elseif (current_user_can('guru')): ?>
                                    <li><a class="dropdown-item" href="<?php echo esc_url(home_url('/portal-guru')); ?>">
                                        <i class="bi bi-speedometer2"></i> Dashboard
                                    </a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="<?php echo esc_url(admin_url()); ?>">
                                        <i class="bi bi-speedometer2"></i> Admin
                                    </a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo esc_url(wp_logout_url(home_url())); ?>">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                    </a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo esc_url(wp_login_url()); ?>" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Mobile Offcanvas Menu (TIDAK DIUBAH) -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="mobileMenuLabel"><?php bloginfo('name'); ?></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <?php
        wp_nav_menu(array(
            'theme_location'  => 'primary',
            'container'       => false,
            'menu_class'      => 'nav flex-column',
            'fallback_cb'     => false,
        ));
        ?>
        
        <hr class="my-4">
        
        <!-- Mobile Login -->
        <?php if (!is_user_logged_in()): ?>
            <a href="<?php echo esc_url(wp_login_url()); ?>" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i> Login Portal
            </a>
        <?php else: ?>
            <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>" class="btn btn-outline-danger w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        <?php endif; ?>
        
        <hr class="my-4">
        
        <!-- Mobile Contact Info -->
        <div class="mobile-contact">
            <h6 class="mb-3">Kontak Kami</h6>
            <p class="mb-2">
                <i class="bi bi-telephone-fill text-primary me-2"></i>
                <?php echo esc_html(get_theme_mod('sekolah_telepon', '(021) 1234-5678')); ?>
            </p>
            <p class="mb-2">
                <i class="bi bi-envelope-fill text-primary me-2"></i>
                <?php echo esc_html(get_theme_mod('sekolah_email', 'info@sekolah.sch.id')); ?>
            </p>
            <p class="mb-0">
                <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                <?php echo esc_html(wp_trim_words(get_theme_mod('sekolah_alamat', 'Alamat Sekolah'), 8)); ?>
            </p>
        </div>
    </div>
</div>

<!-- Bootstrap 5 Menu Walker Class -->
<?php
class Bootstrap_Menu_Walker extends Walker_Nav_Menu {
    
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth + 2);
        $output .= "\n{$indent}<ul class=\"dropdown-menu\">\n";
    }
    
    function end_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth + 2);
        $output .= "{$indent}</ul>\n";
    }
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth + 2) : '';
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'nav-item';
        
        // Check if has children
        if (in_array('menu-item-has-children', $classes)) {
            $classes[] = 'dropdown';
        }
        
        // Filter classes
        $classes = apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth);
        $class_names = join(' ', $classes);
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
        
        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';
        
        $output .= $indent . '<li' . $id . $class_names . '>';
        
        // Link attributes
        $atts = array();
        $atts['title'] = !empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = !empty($item->target) ? $item->target : '';
        $atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
        $atts['href'] = !empty($item->url) ? $item->url : '';
        
        // Add dropdown toggle if has children
        if (in_array('menu-item-has-children', $classes)) {
            $atts['class'] = 'nav-link dropdown-toggle';
            $atts['data-bs-toggle'] = 'dropdown';
            $atts['aria-expanded'] = 'false';
        } else {
            $atts['class'] = 'nav-link';
        }
        
        if ($item->current || $item->current_item_ancestor) {
            $atts['class'] .= ' active';
        }
        
        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);
        
        // Build attributes string
        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }
        
        // Item title
        $title = apply_filters('the_title', $item->title, $item->ID);
        $title = apply_filters('nav_menu_item_title', $title, $item, $args, $depth);
        
        $item_output = (isset($args->before) ? $args->before : '');
        $item_output .= '<a' . $attributes . '>';
        $item_output .= (isset($args->link_before) ? $args->link_before : '');
        $item_output .= $title;
        $item_output .= (isset($args->link_after) ? $args->link_after : '');
        $item_output .= '</a>';
        $item_output .= (isset($args->after) ? $args->after : '');
        
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
    
    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "</li>\n";
    }
}
?>

<main id="main-content">