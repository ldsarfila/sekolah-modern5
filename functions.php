<?php
/**
 * Sekolah Pro Theme Functions
 *
 * @package Sekolah_Pro
 * @version 2.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// ============================================
// CORE FUNCTIONS - DEFINED FIRST
// ============================================

/**
 * Valid SMP class formats (Grades VII-IX without majors)
 */
function sekolah_get_valid_classes() {
    return array(
        'VII-A', 'VII-B', 'VII-C',
        'VIII-A', 'VIII-B', 'VIII-C',
        'IX-A', 'IX-B', 'IX-C',
    );
}

/**
 * Normalize and validate class name to SMP format
 */
function sekolah_normalize_class($kelas) {
    if (empty($kelas)) {
        return '';
    }

    $valid_classes = sekolah_get_valid_classes();
    $kelas = trim(strtoupper($kelas));

    if (in_array($kelas, $valid_classes)) {
        return $kelas;
    }

    $sma_to_smp = array(
        'X-IPA-1' => 'VII-A',    'X-IPA-2' => 'VII-B',    'X-IPS-1' => 'VII-C',
        'X-IPS-2' => 'VII-A',    'X-BAHASA' => 'VII-B',   'X-AGAMA' => 'VII-C',
        'XI-IPA-1' => 'VIII-A',  'XI-IPA-2' => 'VIII-B',  'XI-IPS-1' => 'VIII-C',
        'XI-IPS-2' => 'VIII-A',  'XI-BAHASA' => 'VIII-B', 'XI-AGAMA' => 'VIII-C',
        'XII-IPA-1' => 'IX-A',   'XII-IPA-2' => 'IX-B',   'XII-IPS-1' => 'IX-C',
        'XII-IPS-2' => 'IX-A',   'XII-BAHASA' => 'IX-B',  'XII-AGAMA' => 'IX-C',
    );

    if (isset($sma_to_smp[$kelas])) {
        return $sma_to_smp[$kelas];
    }

    $kelas_lower = strtolower(str_replace(' ', '', $kelas));
    foreach ($sma_to_smp as $sma => $smp) {
        if (strtolower(str_replace(' ', '', $sma)) === $kelas_lower) {
            return $smp;
        }
    }

    return $kelas;
}

/**
 * Validate if class is in valid SMP format
 */
function sekolah_is_valid_class($kelas) {
    $valid = sekolah_get_valid_classes();
    return in_array(strtoupper(trim($kelas)), $valid);
}

// ============================================
// LOAD DATABASE SETUP
// ============================================
require_once(get_template_directory() . '/includes/database-setup.php');
require_once(get_template_directory() . '/includes/database-migration.php');
require_once(get_template_directory() . '/includes/student-sync.php');
require_once(get_template_directory() . '/includes/ajax-handlers.php');
require_once(get_template_directory() . '/includes/student-customizer.php');

// ============================================
// DATABASE INITIALIZATION HOOKS
// ============================================
add_action('after_switch_theme', 'sekolah_create_tables');
add_action('after_switch_theme', 'sekolah_insert_initial_siswa_data');
add_action('after_switch_theme', 'sekolah_create_required_pages');
add_action('wp_loaded', 'sekolah_ensure_tables_and_data');
add_action('admin_init', 'sekolah_ensure_tables_and_data');
add_action('init', 'sekolah_ensure_tables_and_data', 999);

function sekolah_ensure_tables_and_data() {
    global $wpdb;
    $table_siswa = $wpdb->prefix . 'sekolah_siswa';
    
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_siswa'") != $table_siswa) {
        sekolah_create_tables();
        sekolah_insert_initial_siswa_data();
    } else {
        $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_siswa");
        if ($count == 0) {
            sekolah_insert_initial_siswa_data();
        }
    }
}

// ============================================
// CREATE REQUIRED PAGES ON THEME ACTIVATION
// ============================================

function sekolah_create_required_pages() {
    sekolah_create_ppdb_status_page();
    sekolah_create_akademik_pages();
    sekolah_create_portal_guru_pages();
    sekolah_create_portal_siswa_pages();
}

function sekolah_create_ppdb_status_page() {
    $page = get_page_by_path('ppdb-status-check');
    if ($page) {
        return;
    }

    $page_data = array(
        'post_title'      => 'Cek Status PPDB',
        'post_name'       => 'ppdb-status-check',
        'post_content'    => '',
        'post_type'       => 'page',
        'post_status'     => 'publish',
        'page_template'   => 'page-templates/ppdb-status.php',
    );

    wp_insert_post($page_data);
}

function sekolah_create_akademik_pages() {
    $akademik_pages = array(
        array('title' => 'Kurikulum', 'slug' => 'kurikulum', 'template' => 'page-templates/kurikulum.php'),
        array('title' => 'Kelas', 'slug' => 'kelas', 'template' => 'page-templates/kelas.php'),
        array('title' => 'Jadwal Pelajaran', 'slug' => 'jadwal-pelajaran', 'template' => 'page-templates/jadwal-pelajaran.php'),
        array('title' => 'Ekstrakurikuler', 'slug' => 'ekstrakurikuler', 'template' => 'page-templates/ekstrakurikuler.php'),
    );

    foreach ($akademik_pages as $page_info) {
        $page = get_page_by_path($page_info['slug']);
        if ($page) {
            continue;
        }

        $page_data = array(
            'post_title'      => $page_info['title'],
            'post_name'       => $page_info['slug'],
            'post_content'    => '',
            'post_type'       => 'page',
            'post_status'     => 'publish',
            'page_template'   => $page_info['template'],
        );

        wp_insert_post($page_data);
    }
}

function sekolah_create_portal_guru_pages() {
    $pages = array(
        array('title' => 'Input Nilai', 'slug' => 'input-nilai', 'template' => 'page-templates/input-nilai.php'),
        array('title' => 'Input Absensi', 'slug' => 'input-absensi', 'template' => 'page-templates/input-absensi.php'),
        array('title' => 'Upload Materi', 'slug' => 'upload-materi', 'template' => 'page-templates/upload-materi.php'),
        array('title' => 'Data Siswa', 'slug' => 'data-siswa', 'template' => 'page-templates/data-siswa.php'),
        array('title' => 'Cetak Rapor', 'slug' => 'rapor-siswa', 'template' => 'page-templates/rapor-siswa.php'),
    );

    foreach ($pages as $page_data) {
        $page = get_page_by_path($page_data['slug']);
        if ($page) {
            continue;
        }

        $args = array(
            'post_title'      => $page_data['title'],
            'post_name'       => $page_data['slug'],
            'post_content'    => '',
            'post_type'       => 'page',
            'post_status'     => 'publish',
            'page_template'   => $page_data['template'],
        );

        wp_insert_post($args);
    }
}

function sekolah_create_portal_siswa_pages() {
    $pages = array(
        array('title' => 'Nilai Siswa', 'slug' => 'nilai-siswa', 'template' => 'page-templates/nilai-siswa.php'),
        array('title' => 'Absensi Siswa', 'slug' => 'absensi-siswa', 'template' => 'page-templates/absensi-siswa.php'),
        array('title' => 'Elearning', 'slug' => 'elearning', 'template' => 'page-templates/elearning.php'),
        array('title' => 'Tagihan SPP', 'slug' => 'tagihan-spp', 'template' => 'page-templates/tagihan-spp.php'),
        array('title' => 'Pengumuman', 'slug' => 'pengumuman', 'template' => 'page-templates/pengumuman.php'),
    );

    foreach ($pages as $page_data) {
        $page = get_page_by_path($page_data['slug']);
        if ($page) {
            continue;
        }

        $args = array(
            'post_title'      => $page_data['title'],
            'post_name'       => $page_data['slug'],
            'post_content'    => '',
            'post_type'       => 'page',
            'post_status'     => 'publish',
            'page_template'   => $page_data['template'],
        );

        wp_insert_post($args);
    }
}

// ============================================
// THEME SETUP
// ============================================

if (!function_exists('sekolah_pro_setup')) :
    function sekolah_pro_setup() {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
        add_theme_support('customize-selective-refresh-widgets');
        add_theme_support('custom-logo', array(
            'height'      => 100,
            'width'       => 100,
            'flex-height' => true,
            'flex-width'  => true,
        ));
        
        add_image_size('sekolah-hero', 1920, 800, true);
        add_image_size('sekolah-card', 400, 250, true);
        add_image_size('sekolah-thumbnail', 300, 200, true);
        add_image_size('sekolah-square', 400, 400, true);
        
        register_nav_menus(array(
            'primary'   => __('Primary Menu', 'sekolah-pro'),
            'footer'    => __('Footer Menu', 'sekolah-pro'),
            'portal'    => __('Portal Menu', 'sekolah-pro'),
        ));
        
        load_theme_textdomain('sekolah-pro', get_template_directory() . '/languages');
    }
endif;
add_action('after_setup_theme', 'sekolah_pro_setup');

// ============================================
// ENQUEUE SCRIPTS & STYLES
// ============================================

function sekolah_pro_scripts() {
    wp_enqueue_style('sekolah-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Open+Sans:wght@400;500;600&display=swap', array(), null);
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css', array(), '5.3.0');
    wp_enqueue_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css', array(), '1.10.0');
    wp_enqueue_style('aos', 'https://unpkg.com/aos@2.3.1/dist/aos.css', array(), '2.3.1');
    wp_enqueue_style('fullcalendar', 'https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css', array(), '5.11.3');
    wp_enqueue_style('datatables', 'https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css', array(), '1.13.4');
    wp_enqueue_style('sekolah-style', get_stylesheet_uri(), array(), '2.0.0');
    
    wp_enqueue_script('jquery');
    wp_enqueue_script('bootstrap-bundle', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), '5.3.0', true);
    wp_enqueue_script('aos', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array(), '2.3.1', true);
    wp_enqueue_script('fullcalendar', 'https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js', array(), '5.11.3', true);
    wp_enqueue_script('fullcalendar-locale', 'https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/id.min.js', array('fullcalendar'), '5.11.3', true);
    wp_enqueue_script('chartjs', 'https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js', array(), '3.9.1', true);
    wp_enqueue_script('datatables', 'https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js', array('jquery'), '1.13.4', true);
    wp_enqueue_script('sweetalert2', 'https://cdn.jsdelivr.net/npm/sweetalert2@11.4.8/dist/sweetalert2.all.min.js', array(), '11.4.8', true);
    wp_enqueue_script('sekolah-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '2.0.0', true);
    
    if (is_page_template('page-templates/portal-siswa.php') || is_page_template('page-templates/portal-guru.php')) {
        wp_enqueue_script('sekolah-portal', get_template_directory_uri() . '/assets/js/portal.js', array('jquery'), '2.0.0', true);
        
        wp_localize_script('sekolah-portal', 'sekolah_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('sekolah_nonce'),
            'home_url' => home_url(),
        ));
    }
    
    if (is_page_template('page-templates/ppdb.php')) {
        wp_enqueue_script('sekolah-ppdb', get_template_directory_uri() . '/assets/js/ppdb.js', array('jquery'), '2.0.0', true);
    }
    
    wp_localize_script('sekolah-main', 'sekolah_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('sekolah_nonce'),
        'home_url' => home_url(),
    ));
    
    wp_localize_script('jquery', 'sekolahAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('sekolah_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'sekolah_pro_scripts');

function sekolah_admin_scripts($hook) {
    wp_enqueue_style('sekolah-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), '2.0.0');
    wp_enqueue_script('sekolah-admin', get_template_directory_uri() . '/assets/js/admin.js', array('jquery'), '2.0.0', true);
    
    wp_enqueue_style('jquery-ui-css', 'https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css');
    wp_enqueue_script('jquery-ui-datepicker');
    
    wp_localize_script('sekolah-admin', 'sekolah_admin_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('sekolah_admin_nonce'),
    ));
}
add_action('admin_enqueue_scripts', 'sekolah_admin_scripts');

// ============================================
// CUSTOM POST TYPES
// ============================================

function sekolah_register_post_types() {
    
    // Guru (Teachers)
    $labels_guru = array(
        'name'                  => _x('Guru & Staff', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('Guru', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('Guru & Staff', 'sekolah-pro'),
        'name_admin_bar'        => __('Guru', 'sekolah-pro'),
        'archives'              => __('Arsip Guru', 'sekolah-pro'),
        'attributes'            => __('Atribut Guru', 'sekolah-pro'),
        'parent_item_colon'     => __('Guru Induk:', 'sekolah-pro'),
        'all_items'             => __('Semua Guru', 'sekolah-pro'),
        'add_new_item'          => __('Tambah Guru Baru', 'sekolah-pro'),
        'add_new'               => __('Tambah Baru', 'sekolah-pro'),
        'new_item'              => __('Guru Baru', 'sekolah-pro'),
        'edit_item'             => __('Edit Guru', 'sekolah-pro'),
        'update_item'           => __('Update Guru', 'sekolah-pro'),
        'view_item'             => __('Lihat Guru', 'sekolah-pro'),
        'view_items'            => __('Lihat Guru', 'sekolah-pro'),
        'search_items'          => __('Cari Guru', 'sekolah-pro'),
        'not_found'             => __('Tidak ditemukan', 'sekolah-pro'),
        'not_found_in_trash'    => __('Tidak ditemukan di sampah', 'sekolah-pro'),
    );
    
    $args_guru = array(
        'label'                 => __('Guru', 'sekolah-pro'),
        'description'           => __('Data Guru dan Tenaga Kependidikan', 'sekolah-pro'),
        'labels'                => $labels_guru,
        'supports'              => array('title', 'editor', 'thumbnail'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-groups',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'rewrite'               => array('slug' => 'guru'),
    );
    register_post_type('guru', $args_guru);
    
    // Pengumuman (Announcements)
    $labels_pengumuman = array(
        'name'                  => _x('Pengumuman', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('Pengumuman', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('Pengumuman', 'sekolah-pro'),
        'add_new_item'          => __('Tambah Pengumuman Baru', 'sekolah-pro'),
        'edit_item'             => __('Edit Pengumuman', 'sekolah-pro'),
    );
    
    $args_pengumuman = array(
        'label'                 => __('Pengumuman', 'sekolah-pro'),
        'labels'                => $labels_pengumuman,
        'supports'              => array('title', 'editor', 'thumbnail'),
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 6,
        'menu_icon'             => 'dashicons-megaphone',
        'has_archive'           => true,
        'rewrite'               => array('slug' => 'pengumuman'),
    );
    register_post_type('pengumuman', $args_pengumuman);
    
    // Prestasi (Achievements)
    $labels_prestasi = array(
        'name'                  => _x('Prestasi', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('Prestasi', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('Prestasi', 'sekolah-pro'),
        'add_new_item'          => __('Tambah Prestasi Baru', 'sekolah-pro'),
        'edit_item'             => __('Edit Prestasi', 'sekolah-pro'),
    );
    
    $args_prestasi = array(
        'label'                 => __('Prestasi', 'sekolah-pro'),
        'labels'                => $labels_prestasi,
        'supports'              => array('title', 'editor', 'thumbnail'),
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 7,
        'menu_icon'             => 'dashicons-awards',
        'has_archive'           => true,
        'rewrite'               => array('slug' => 'prestasi'),
    );
    register_post_type('prestasi', $args_prestasi);
    
    // Galeri (Gallery)
    $labels_galeri = array(
        'name'                  => _x('Galeri', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('Galeri', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('Galeri', 'sekolah-pro'),
        'add_new_item'          => __('Tambah Album Baru', 'sekolah-pro'),
        'edit_item'             => __('Edit Album', 'sekolah-pro'),
    );
    
    $args_galeri = array(
        'label'                 => __('Galeri', 'sekolah-pro'),
        'labels'                => $labels_galeri,
        'supports'              => array('title', 'editor', 'thumbnail'),
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 8,
        'menu_icon'             => 'dashicons-format-gallery',
        'has_archive'           => true,
        'rewrite'               => array('slug' => 'galeri'),
    );
    register_post_type('galeri', $args_galeri);
    
    // Download (Downloads)
    $labels_download = array(
        'name'                  => _x('Download', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('File', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('Download Center', 'sekolah-pro'),
        'add_new_item'          => __('Tambah File Baru', 'sekolah-pro'),
        'edit_item'             => __('Edit File', 'sekolah-pro'),
    );
    
    $args_download = array(
        'label'                 => __('Download', 'sekolah-pro'),
        'labels'                => $labels_download,
        'supports'              => array('title', 'editor'),
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 9,
        'menu_icon'             => 'dashicons-download',
        'has_archive'           => true,
        'rewrite'               => array('slug' => 'download'),
    );
    register_post_type('download', $args_download);
    
    // Ekstrakurikuler (Extracurricular)
    $labels_ekskul = array(
        'name'                  => _x('Ekstrakurikuler', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('Ekstrakurikuler', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('Ekstrakurikuler', 'sekolah-pro'),
        'add_new_item'          => __('Tambah Ekstrakurikuler Baru', 'sekolah-pro'),
        'edit_item'             => __('Edit Ekstrakurikuler', 'sekolah-pro'),
    );
    
    $args_ekskul = array(
        'label'                 => __('Ekstrakurikuler', 'sekolah-pro'),
        'labels'                => $labels_ekskul,
        'supports'              => array('title', 'editor', 'thumbnail'),
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 10,
        'menu_icon'             => 'dashicons-universal-access',
        'has_archive'           => true,
        'rewrite'               => array('slug' => 'ekstrakurikuler'),
    );
    register_post_type('ekstrakurikuler', $args_ekskul);
    
    // Jadwal Pelajaran (Schedule)
    $labels_jadwal = array(
        'name'                  => _x('Jadwal Pelajaran', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('Jadwal', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('Jadwal Pelajaran', 'sekolah-pro'),
        'add_new_item'          => __('Tambah Jadwal Baru', 'sekolah-pro'),
        'edit_item'             => __('Edit Jadwal', 'sekolah-pro'),
    );
    
    $args_jadwal = array(
        'label'                 => __('Jadwal Pelajaran', 'sekolah-pro'),
        'labels'                => $labels_jadwal,
        'supports'              => array('title'),
        'public'                => false,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 11,
        'menu_icon'             => 'dashicons-calendar-alt',
        'capability_type'       => 'post',
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
    );
    register_post_type('jadwal', $args_jadwal);
    
    // Kalender Kegiatan (Events Calendar)
    $labels_event = array(
        'name'                  => _x('Kegiatan', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('Kegiatan', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('Kalender Kegiatan', 'sekolah-pro'),
        'add_new_item'          => __('Tambah Kegiatan Baru', 'sekolah-pro'),
        'edit_item'             => __('Edit Kegiatan', 'sekolah-pro'),
    );
    
    $args_event = array(
        'label'                 => __('Kegiatan', 'sekolah-pro'),
        'labels'                => $labels_event,
        'supports'              => array('title', 'editor'),
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 12,
        'menu_icon'             => 'dashicons-calendar',
        'has_archive'           => true,
        'rewrite'               => array('slug' => 'kegiatan'),
    );
    register_post_type('kegiatan', $args_event);
    
    // PPDB Pendaftar (PPDB Registrations)
    $labels_ppdb = array(
        'name'                  => _x('Pendaftar PPDB', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('Pendaftar', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('PPDB Online', 'sekolah-pro'),
        'add_new_item'          => __('Tambah Pendaftar', 'sekolah-pro'),
        'edit_item'             => __('Detail Pendaftar', 'sekolah-pro'),
    );
    
    $args_ppdb = array(
        'label'                 => __('PPDB', 'sekolah-pro'),
        'labels'                => $labels_ppdb,
        'supports'              => array('title'),
        'public'                => false,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 13,
        'menu_icon'             => 'dashicons-welcome-learn-more',
        'capability_type'       => 'post',
    );
    register_post_type('ppdb', $args_ppdb);
    
    // Elearning (Learning Materials)
    $labels_materi = array(
        'name'                  => _x('Elearning', 'Post Type General Name', 'sekolah-pro'),
        'singular_name'         => _x('Elearning', 'Post Type Singular Name', 'sekolah-pro'),
        'menu_name'             => __('Elearning', 'sekolah-pro'),
        'add_new_item'          => __('Tambah Elearning Baru', 'sekolah-pro'),
        'edit_item'             => __('Edit Elearning', 'sekolah-pro'),
    );
    
    $args_materi = array(
        'label'                 => __('Materi', 'sekolah-pro'),
        'labels'                => $labels_materi,
        'supports'              => array('title', 'editor', 'thumbnail'),
        'public'                => false,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 14,
        'menu_icon'             => 'dashicons-book',
        'capability_type'       => 'post',
    );
    register_post_type('materi', $args_materi);
}
add_action('init', 'sekolah_register_post_types', 0);

// ============================================
// CUSTOM TAXONOMIES
// ============================================

function sekolah_register_taxonomies() {
    
    // Kategori Guru
    $labels_kategori_guru = array(
        'name'                       => _x('Kategori Guru', 'Taxonomy General Name', 'sekolah-pro'),
        'singular_name'              => _x('Kategori', 'Taxonomy Singular Name', 'sekolah-pro'),
        'menu_name'                  => __('Kategori', 'sekolah-pro'),
        'all_items'                  => __('Semua Kategori', 'sekolah-pro'),
        'parent_item'                => __('Kategori Induk', 'sekolah-pro'),
        'parent_item_colon'          => __('Kategori Induk:', 'sekolah-pro'),
        'new_item_name'              => __('Nama Kategori Baru', 'sekolah-pro'),
        'add_new_item'               => __('Tambah Kategori Baru', 'sekolah-pro'),
        'edit_item'                  => __('Edit Kategori', 'sekolah-pro'),
        'update_item'                => __('Update Kategori', 'sekolah-pro'),
        'view_item'                  => __('Lihat Kategori', 'sekolah-pro'),
        'separate_items_with_commas' => __('Pisahkan dengan koma', 'sekolah-pro'),
        'add_or_remove_items'        => __('Tambah atau hapus kategori', 'sekolah-pro'),
        'choose_from_most_used'      => __('Pilih dari yang paling sering digunakan', 'sekolah-pro'),
    );
    
    $args_kategori_guru = array(
        'labels'                     => $labels_kategori_guru,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'rewrite'                    => array('slug' => 'kategori-guru'),
    );
    register_taxonomy('kategori_guru', array('guru'), $args_kategori_guru);
    
    // Mata Pelajaran
    $labels_mapel = array(
        'name'                       => _x('Mata Pelajaran', 'Taxonomy General Name', 'sekolah-pro'),
        'singular_name'              => _x('Mata Pelajaran', 'Taxonomy Singular Name', 'sekolah-pro'),
        'menu_name'                  => __('Mata Pelajaran', 'sekolah-pro'),
        'all_items'                  => __('Semua Mata Pelajaran', 'sekolah-pro'),
        'new_item_name'              => __('Nama Mata Pelajaran Baru', 'sekolah-pro'),
        'add_new_item'               => __('Tambah Mata Pelajaran', 'sekolah-pro'),
        'edit_item'                  => __('Edit Mata Pelajaran', 'sekolah-pro'),
    );
    
    $args_mapel = array(
        'labels'                     => $labels_mapel,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'rewrite'                    => array('slug' => 'mata-pelajaran'),
    );
    register_taxonomy('mata_pelajaran', array('guru', 'materi'), $args_mapel);
    
    // Kelas
    $labels_kelas = array(
        'name'                       => _x('Kelas', 'Taxonomy General Name', 'sekolah-pro'),
        'singular_name'              => _x('Kelas', 'Taxonomy Singular Name', 'sekolah-pro'),
        'menu_name'                  => __('Kelas', 'sekolah-pro'),
    );
    
    $args_kelas = array(
        'labels'                     => $labels_kelas,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'rewrite'                    => array('slug' => 'kelas'),
    );
    register_taxonomy('kelas', array('ppdb', 'materi'), $args_kelas);
}
add_action('init', 'sekolah_register_taxonomies', 0);

// ============================================
// JADWAL PELAJARAN - META BOXES
// ============================================

/**
 * Meta box untuk Custom Post Type Jadwal
 */
function sekolah_jadwal_meta_box() {
    add_meta_box(
        'sekolah_jadwal_details',
        __('Detail Jadwal Pelajaran', 'sekolah-pro'),
        'sekolah_jadwal_meta_box_callback',
        'jadwal',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'sekolah_jadwal_meta_box');

function sekolah_jadwal_meta_box_callback($post) {
    wp_nonce_field('sekolah_jadwal_meta_box', 'sekolah_jadwal_meta_box_nonce');
    
    $hari = get_post_meta($post->ID, '_jadwal_hari', true);
    $jam_mulai = get_post_meta($post->ID, '_jadwal_jam_mulai', true);
    $jam_selesai = get_post_meta($post->ID, '_jadwal_jam_selesai', true);
    $kelas = get_post_meta($post->ID, '_jadwal_kelas', true);
    $mata_pelajaran = get_post_meta($post->ID, '_jadwal_mata_pelajaran', true);
    $ruang = get_post_meta($post->ID, '_jadwal_ruang', true);
    $guru_id = get_post_meta($post->ID, '_jadwal_guru_id', true);
    $keterangan = get_post_meta($post->ID, '_jadwal_keterangan', true);
    ?>
    <style>
        .sekolah-meta-box table { width: 100%; }
        .sekolah-meta-box th { width: 150px; padding: 10px; }
        .sekolah-meta-box td { padding: 10px; }
        .sekolah-meta-box select,
        .sekolah-meta-box input[type="time"],
        .sekolah-meta-box input[type="text"],
        .sekolah-meta-box textarea {
            width: 100%;
            max-width: 350px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .sekolah-meta-box select:focus,
        .sekolah-meta-box input:focus,
        .sekolah-meta-box textarea:focus {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
            outline: none;
        }
        .sekolah-meta-box .required { color: #dc3232; }
        .sekolah-meta-box .description {
            color: #666;
            font-style: italic;
            margin-top: 5px;
            font-size: 12px;
        }
    </style>
    
    <div class="sekolah-meta-box">
        <table class="form-table">
            <tr>
                <th><label for="jadwal_hari">Hari <span class="required">*</span></label></th>
                <td>
                    <select name="jadwal_hari" id="jadwal_hari" required>
                        <option value="">Pilih Hari</option>
                        <option value="Senin" <?php selected($hari, 'Senin'); ?>>Senin</option>
                        <option value="Selasa" <?php selected($hari, 'Selasa'); ?>>Selasa</option>
                        <option value="Rabu" <?php selected($hari, 'Rabu'); ?>>Rabu</option>
                        <option value="Kamis" <?php selected($hari, 'Kamis'); ?>>Kamis</option>
                        <option value="Jumat" <?php selected($hari, 'Jumat'); ?>>Jumat</option>
                        <option value="Sabtu" <?php selected($hari, 'Sabtu'); ?>>Sabtu</option>
                    </select>
                </td>
            </tr>
            
            <tr>
                <th><label for="jadwal_jam_mulai">Jam Mulai <span class="required">*</span></label></th>
                <td>
                    <input type="time" name="jadwal_jam_mulai" id="jadwal_jam_mulai" 
                           value="<?php echo esc_attr($jam_mulai); ?>" step="300" required>
                    <p class="description">Format: 07:30, 08:30, 09:45, dll</p>
                </td>
            </tr>
            
            <tr>
                <th><label for="jadwal_jam_selesai">Jam Selesai <span class="required">*</span></label></th>
                <td>
                    <input type="time" name="jadwal_jam_selesai" id="jadwal_jam_selesai" 
                           value="<?php echo esc_attr($jam_selesai); ?>" step="300" required>
                    <p class="description">Format: 08:30, 09:30, 10:45, dll</p>
                </td>
            </tr>
            
            <tr>
                <th><label for="jadwal_kelas">Kelas <span class="required">*</span></label></th>
                <td>
                    <select name="jadwal_kelas" id="jadwal_kelas" required>
                        <option value="">Pilih Kelas</option>
                        <?php
                        $kelas_options = array('VII-A', 'VII-B', 'VII-C', 'VIII-A', 'VIII-B', 'VIII-C', 'IX-A', 'IX-B', 'IX-C');
                        foreach ($kelas_options as $k) {
                            echo '<option value="' . $k . '" ' . selected($kelas, $k, false) . '>' . $k . '</option>';
                        }
                        ?>
                    </select>
                    <p class="description">Pilih kelas yang akan mengikuti pelajaran ini</p>
                </td>
            </tr>
            
            <tr>
                <th><label for="jadwal_mata_pelajaran">Mata Pelajaran <span class="required">*</span></label></th>
                <td>
                    <input type="text" name="jadwal_mata_pelajaran" id="jadwal_mata_pelajaran" 
                           value="<?php echo esc_attr($mata_pelajaran); ?>" class="regular-text" 
                           placeholder="Contoh: Matematika, Bahasa Indonesia" required>
                </td>
            </tr>
            
            <tr>
                <th><label for="jadwal_ruang">Ruang</label></th>
                <td>
                    <input type="text" name="jadwal_ruang" id="jadwal_ruang" 
                           value="<?php echo esc_attr($ruang); ?>" class="regular-text" 
                           placeholder="Contoh: Ruang 1, Lab IPA, Aula">
                </td>
            </tr>
            
            <tr>
                <th><label for="jadwal_guru_id">Guru Pengajar</label></th>
                <td>
                    <select name="jadwal_guru_id" id="jadwal_guru_id">
                        <option value="">Pilih Guru</option>
                        <?php
                        $guru_posts = get_posts(array(
                            'post_type' => 'guru',
                            'posts_per_page' => -1,
                            'orderby' => 'title',
                            'order' => 'ASC'
                        ));
                        
                        foreach ($guru_posts as $guru) {
                            echo '<option value="' . $guru->ID . '" ' . selected($guru_id, $guru->ID, false) . '>';
                            echo esc_html($guru->post_title);
                            echo '</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>
            
            <tr>
                <th><label for="jadwal_keterangan">Keterangan</label></th>
                <td>
                    <textarea name="jadwal_keterangan" id="jadwal_keterangan" rows="3" 
                              class="large-text" placeholder="Catatan tambahan tentang jadwal ini"><?php echo esc_textarea($keterangan); ?></textarea>
                </td>
            </tr>
        </table>
        
        <script>
        jQuery(document).ready(function($) {
            // Validasi jam selesai harus lebih besar dari jam mulai
            $('#jadwal_jam_mulai, #jadwal_jam_selesai').on('change', function() {
                var jamMulai = $('#jadwal_jam_mulai').val();
                var jamSelesai = $('#jadwal_jam_selesai').val();
                
                if (jamMulai && jamSelesai && jamMulai >= jamSelesai) {
                    alert('Jam selesai harus lebih besar dari jam mulai');
                    $('#jadwal_jam_selesai').val('');
                }
            });
        });
        </script>
    </div>
    <?php
}

/**
 * Simpan data meta box jadwal
 */
function sekolah_save_jadwal_meta($post_id, $post) {
    if ($post->post_type !== 'jadwal') {
        return;
    }
    
    if (!isset($_POST['sekolah_jadwal_meta_box_nonce']) || 
        !wp_verify_nonce($_POST['sekolah_jadwal_meta_box_nonce'], 'sekolah_jadwal_meta_box')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    $fields = array(
        'jadwal_hari' => 'sanitize_text_field',
        'jadwal_jam_mulai' => 'sanitize_text_field',
        'jadwal_jam_selesai' => 'sanitize_text_field',
        'jadwal_kelas' => 'sanitize_text_field',
        'jadwal_mata_pelajaran' => 'sanitize_text_field',
        'jadwal_ruang' => 'sanitize_text_field',
        'jadwal_guru_id' => 'intval',
        'jadwal_keterangan' => 'sanitize_textarea_field'
    );
    
    foreach ($fields as $field => $sanitize_callback) {
        if (isset($_POST[$field])) {
            $value = call_user_func($sanitize_callback, $_POST[$field]);
            update_post_meta($post_id, '_' . $field, $value);
        }
    }
    
    // Auto-generate title berdasarkan data
    $hari = get_post_meta($post_id, '_jadwal_hari', true);
    $kelas = get_post_meta($post_id, '_jadwal_kelas', true);
    $mapel = get_post_meta($post_id, '_jadwal_mata_pelajaran', true);
    $jam_mulai = get_post_meta($post_id, '_jadwal_jam_mulai', true);
    
    if ($hari && $kelas && $mapel) {
        $jam_display = $jam_mulai ? ' (' . substr($jam_mulai, 0, 5) . ')' : '';
        $new_title = $mapel . ' - ' . $kelas . ' - ' . $hari . $jam_display;
        
        remove_action('save_post', 'sekolah_save_jadwal_meta');
        
        wp_update_post(array(
            'ID' => $post_id,
            'post_title' => $new_title
        ));
        
        add_action('save_post', 'sekolah_save_jadwal_meta', 10, 2);
    }
}
add_action('save_post', 'sekolah_save_jadwal_meta', 10, 2);

/**
 * Custom columns untuk daftar jadwal
 */
function sekolah_jadwal_columns($columns) {
    $new_columns = array();
    $new_columns['cb'] = $columns['cb'];
    $new_columns['title'] = __('Judul', 'sekolah-pro');
    $new_columns['hari'] = __('Hari', 'sekolah-pro');
    $new_columns['jam'] = __('Jam', 'sekolah-pro');
    $new_columns['kelas'] = __('Kelas', 'sekolah-pro');
    $new_columns['mata_pelajaran'] = __('Mata Pelajaran', 'sekolah-pro');
    $new_columns['guru'] = __('Guru', 'sekolah-pro');
    $new_columns['ruang'] = __('Ruang', 'sekolah-pro');
    $new_columns['date'] = $columns['date'];
    return $new_columns;
}
add_filter('manage_jadwal_posts_columns', 'sekolah_jadwal_columns');

function sekolah_jadwal_custom_column($column, $post_id) {
    switch ($column) {
        case 'hari':
            $hari = get_post_meta($post_id, '_jadwal_hari', true);
            $hari_colors = array(
                'Senin' => '#4CAF50',
                'Selasa' => '#2196F3',
                'Rabu' => '#9C27B0',
                'Kamis' => '#FF9800',
                'Jumat' => '#F44336',
                'Sabtu' => '#795548'
            );
            $color = isset($hari_colors[$hari]) ? $hari_colors[$hari] : '#999';
            if ($hari) {
                echo '<span style="background-color: ' . $color . '; color: white; padding: 3px 8px; border-radius: 3px; font-size: 11px;">' . $hari . '</span>';
            } else {
                echo '-';
            }
            break;
            
        case 'jam':
            $jam_mulai = get_post_meta($post_id, '_jadwal_jam_mulai', true);
            $jam_selesai = get_post_meta($post_id, '_jadwal_jam_selesai', true);
            if ($jam_mulai && $jam_selesai) {
                echo substr($jam_mulai, 0, 5) . ' - ' . substr($jam_selesai, 0, 5);
            } else {
                echo '-';
            }
            break;
            
        case 'kelas':
            $kelas = get_post_meta($post_id, '_jadwal_kelas', true);
            echo esc_html($kelas ?: '-');
            break;
            
        case 'mata_pelajaran':
            $mapel = get_post_meta($post_id, '_jadwal_mata_pelajaran', true);
            echo esc_html($mapel ?: '-');
            break;
            
        case 'guru':
            $guru_id = get_post_meta($post_id, '_jadwal_guru_id', true);
            if ($guru_id) {
                $guru = get_post($guru_id);
                if ($guru) {
                    echo '<a href="' . get_edit_post_link($guru_id) . '">' . esc_html($guru->post_title) . '</a>';
                } else {
                    echo '-';
                }
            } else {
                echo '-';
            }
            break;
            
        case 'ruang':
            $ruang = get_post_meta($post_id, '_jadwal_ruang', true);
            echo esc_html($ruang ?: '-');
            break;
    }
}
add_action('manage_jadwal_posts_custom_column', 'sekolah_jadwal_custom_column', 10, 2);

/**
 * Make columns sortable
 */
function sekolah_jadwal_sortable_columns($columns) {
    $columns['hari'] = 'hari';
    $columns['kelas'] = 'kelas';
    $columns['mata_pelajaran'] = 'mata_pelajaran';
    return $columns;
}
add_filter('manage_edit-jadwal_sortable_columns', 'sekolah_jadwal_sortable_columns');

/**
 * Filter dropdown untuk kelas di admin
 */
function sekolah_jadwal_admin_filters() {
    global $typenow;
    
    if ($typenow !== 'jadwal') {
        return;
    }
    
    $kelas_filter = isset($_GET['filter_kelas']) ? $_GET['filter_kelas'] : '';
    $kelas_options = array('VII-A', 'VII-B', 'VII-C', 'VIII-A', 'VIII-B', 'VIII-C', 'IX-A', 'IX-B', 'IX-C');
    
    echo '<select name="filter_kelas">';
    echo '<option value="">Semua Kelas</option>';
    
    foreach ($kelas_options as $kelas) {
        $selected = ($kelas_filter == $kelas) ? ' selected="selected"' : '';
        echo '<option value="' . $kelas . '"' . $selected . '>' . $kelas . '</option>';
    }
    
    echo '</select>';
}
add_action('restrict_manage_posts', 'sekolah_jadwal_admin_filters');

/**
 * Filter query berdasarkan kelas
 */
function sekolah_jadwal_filter_query($query) {
    global $pagenow, $typenow;
    
    if ($pagenow == 'edit.php' && $typenow == 'jadwal' && isset($_GET['filter_kelas']) && !empty($_GET['filter_kelas'])) {
        $query->set('meta_key', '_jadwal_kelas');
        $query->set('meta_value', sanitize_text_field($_GET['filter_kelas']));
    }
    
    return $query;
}
add_filter('pre_get_posts', 'sekolah_jadwal_filter_query');

// ============================================
// JADWAL HELPER FUNCTIONS
// ============================================

/**
 * Ambil semua jadwal berdasarkan kelas
 */
function sekolah_get_jadwal_by_kelas($kelas) {
    $args = array(
        'post_type' => 'jadwal',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => '_jadwal_kelas',
                'value' => $kelas,
                'compare' => '='
            )
        ),
        'orderby' => 'meta_value',
        'meta_key' => '_jadwal_jam_mulai',
        'order' => 'ASC'
    );
    
    return get_posts($args);
}

/**
 * Ambil semua jadwal yang sudah dikelompokkan per hari
 */
function sekolah_get_all_jadwal_grouped() {
    $args = array(
        'post_type' => 'jadwal',
        'posts_per_page' => -1,
        'post_status' => 'publish',
    );
    
    $jadwal = get_posts($args);
    $result = array();
    $urutan_hari = array('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
    
    foreach ($jadwal as $j) {
        $hari = get_post_meta($j->ID, '_jadwal_hari', true);
        $jam_mulai = get_post_meta($j->ID, '_jadwal_jam_mulai', true);
        $jam_selesai = get_post_meta($j->ID, '_jadwal_jam_selesai', true);
        $kelas = get_post_meta($j->ID, '_jadwal_kelas', true);
        $mapel = get_post_meta($j->ID, '_jadwal_mata_pelajaran', true);
        $ruang = get_post_meta($j->ID, '_jadwal_ruang', true);
        $guru_id = get_post_meta($j->ID, '_jadwal_guru_id', true);
        
        $guru_nama = '';
        if ($guru_id) {
            $guru = get_post($guru_id);
            $guru_nama = $guru ? $guru->post_title : '';
        }
        
        $jam_key = $jam_mulai . '-' . $jam_selesai;
        $jam_display = substr($jam_mulai, 0, 5) . ' - ' . substr($jam_selesai, 0, 5);
        
        if (!isset($result[$hari])) {
            $result[$hari] = array();
        }
        
        $result[$hari][$jam_key] = array(
            'id' => $j->ID,
            'kelas' => $kelas,
            'mata_pelajaran' => $mapel,
            'ruang' => $ruang,
            'guru_nama' => $guru_nama,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
            'jam_display' => $jam_display
        );
    }
    
    // Urutkan setiap hari berdasarkan jam
    foreach ($result as $hari => $jadwal_hari) {
        uksort($result[$hari], function($a, $b) {
            return strtotime(explode('-', $a)[0]) - strtotime(explode('-', $b)[0]);
        });
    }
    
    return $result;
}

/**
 * Format jam untuk tampilan
 */
function sekolah_format_jam($jam_mulai, $jam_selesai) {
    if (empty($jam_mulai) || empty($jam_selesai)) {
        return '-';
    }
    return substr($jam_mulai, 0, 5) . ' - ' . substr($jam_selesai, 0, 5);
}

// ============================================
// GURU & PRESTASI META BOXES
// ============================================

function sekolah_guru_meta_box_callback($post) {
    wp_nonce_field('sekolah_save_meta_box', 'sekolah_meta_box_nonce');
    
    $nip = get_post_meta($post->ID, '_guru_nip', true);
    $jabatan = get_post_meta($post->ID, '_guru_jabatan', true);
    $pendidikan = get_post_meta($post->ID, '_guru_pendidikan', true);
    $tmt = get_post_meta($post->ID, '_guru_tmt', true);
    $email = get_post_meta($post->ID, '_guru_email', true);
    $telepon = get_post_meta($post->ID, '_guru_telepon', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="guru_nip">NIP</label></th>
            <td><input type="text" id="guru_nip" name="guru_nip" value="<?php echo esc_attr($nip); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="guru_jabatan">Jabatan</label></th>
            <td><input type="text" id="guru_jabatan" name="guru_jabatan" value="<?php echo esc_attr($jabatan); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="guru_pendidikan">Pendidikan Terakhir</label></th>
            <td><input type="text" id="guru_pendidikan" name="guru_pendidikan" value="<?php echo esc_attr($pendidikan); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="guru_tmt">TMT (Tanggal Mulai Tugas)</label></th>
            <td><input type="date" id="guru_tmt" name="guru_tmt" value="<?php echo esc_attr($tmt); ?>"></td>
        </tr>
        <tr>
            <th><label for="guru_email">Email</label></th>
            <td><input type="email" id="guru_email" name="guru_email" value="<?php echo esc_attr($email); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="guru_telepon">Telepon</label></th>
            <td><input type="text" id="guru_telepon" name="guru_telepon" value="<?php echo esc_attr($telepon); ?>" class="regular-text"></td>
        </tr>
    </table>
    <?php
}

function sekolah_prestasi_meta_box_callback($post) {
    wp_nonce_field('sekolah_save_meta_box', 'sekolah_meta_box_nonce');
    
    $nama_siswa = get_post_meta($post->ID, '_prestasi_nama_siswa', true);
    $kelas = get_post_meta($post->ID, '_prestasi_kelas', true);
    $lomba = get_post_meta($post->ID, '_prestasi_lomba', true);
    $penyelenggara = get_post_meta($post->ID, '_prestasi_penyelenggara', true);
    $tahun = get_post_meta($post->ID, '_prestasi_tahun', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="prestasi_nama_siswa">Nama Siswa</label></th>
            <td><input type="text" id="prestasi_nama_siswa" name="prestasi_nama_siswa" value="<?php echo esc_attr($nama_siswa); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="prestasi_kelas">Kelas</label></th>
            <td><input type="text" id="prestasi_kelas" name="prestasi_kelas" value="<?php echo esc_attr($kelas); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="prestasi_lomba">Nama Lomba/Kompetisi</label></th>
            <td><input type="text" id="prestasi_lomba" name="prestasi_lomba" value="<?php echo esc_attr($lomba); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="prestasi_penyelenggara">Penyelenggara</label></th>
            <td><input type="text" id="prestasi_penyelenggara" name="prestasi_penyelenggara" value="<?php echo esc_attr($penyelenggara); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="prestasi_tahun">Tahun</label></th>
            <td><input type="number" id="prestasi_tahun" name="prestasi_tahun" value="<?php echo esc_attr($tahun); ?>" min="2000" max="2099"></td>
        </tr>
    </table>
    <?php
}

function sekolah_save_meta_box($post_id) {
    if (!isset($_POST['sekolah_meta_box_nonce'])) {
        return;
    }
    
    if (!wp_verify_nonce($_POST['sekolah_meta_box_nonce'], 'sekolah_save_meta_box')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    $guru_fields = array('guru_nip', 'guru_jabatan', 'guru_pendidikan', 'guru_tmt', 'guru_email', 'guru_telepon');
    foreach ($guru_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    $prestasi_fields = array('prestasi_nama_siswa', 'prestasi_kelas', 'prestasi_lomba', 'prestasi_penyelenggara', 'prestasi_tahun');
    foreach ($prestasi_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'sekolah_save_meta_box');

// ============================================
// ADMIN MENU
// ============================================

function sekolah_admin_menu() {
    // Dashboard
    add_menu_page(
        __('Dashboard Sekolah', 'sekolah-pro'),
        __('Dashboard', 'sekolah-pro'),
        'manage_options',
        'sekolah-dashboard',
        'sekolah_dashboard_page',
        'dashicons-dashboard',
        2
    );
    
    // Student Manager
    add_submenu_page(
        'sekolah-dashboard',
        __('🎓 Data Siswa', 'sekolah-pro'),
        __('Data Siswa', 'sekolah-pro'),
        'manage_options',
        'sekolah-student-manager',
        'sekolah_student_manager_page'
    );
    
    // Settings
    add_submenu_page(
        'sekolah-dashboard',
        __('⚙️ Pengaturan', 'sekolah-pro'),
        __('Pengaturan', 'sekolah-pro'),
        'manage_options',
        'sekolah-settings',
        'sekolah_settings_page'
    );
}

function sekolah_dashboard_page() {
    if (file_exists(get_template_directory() . '/admin/dashboard.php')) {
        include get_template_directory() . '/admin/dashboard.php';
    }
}

function sekolah_student_manager_page() {
    if (file_exists(get_template_directory() . '/admin/student-manager.php')) {
        include get_template_directory() . '/admin/student-manager.php';
    }
}

function sekolah_settings_page() {
    if (file_exists(get_template_directory() . '/admin/settings.php')) {
        include get_template_directory() . '/admin/settings.php';
    }
}
add_action('admin_menu', 'sekolah_admin_menu');

// ============================================
// WIDGETS
// ============================================

function sekolah_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar Utama', 'sekolah-pro'),
        'id'            => 'sidebar-1',
        'description'   => __('Tambahkan widget di sini untuk ditampilkan di sidebar.', 'sekolah-pro'),
        'before_widget' => '<div id="%1$s" class="sidebar-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Kolom 1', 'sekolah-pro'),
        'id'            => 'footer-1',
        'description'   => __('Widget area untuk footer kolom 1.', 'sekolah-pro'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Kolom 2', 'sekolah-pro'),
        'id'            => 'footer-2',
        'description'   => __('Widget area untuk footer kolom 2.', 'sekolah-pro'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Kolom 3', 'sekolah-pro'),
        'id'            => 'footer-3',
        'description'   => __('Widget area untuk footer kolom 3.', 'sekolah-pro'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'sekolah_widgets_init');

// ============================================
// LOGIN REDIRECT & USER ROLES
// ============================================

function sekolah_login_redirect($redirect_to, $request, $user) {
    if (isset($user->roles) && is_array($user->roles)) {
        if (in_array('siswa', $user->roles)) {
            return home_url('/portal-siswa');
        } elseif (in_array('guru', $user->roles)) {
            return home_url('/portal-guru');
        } elseif (in_array('administrator', $user->roles)) {
            return admin_url();
        }
    }
    return $redirect_to;
}
add_filter('login_redirect', 'sekolah_login_redirect', 10, 3);

function sekolah_add_roles() {
    add_role('siswa', __('Siswa', 'sekolah-pro'), array(
        'read' => true,
    ));
    
    add_role('guru', __('Guru', 'sekolah-pro'), array(
        'read'         => true,
        'upload_files' => true,
    ));
}
add_action('init', 'sekolah_add_roles');

// ============================================
// THEME CUSTOMIZER
// ============================================

function sekolah_customize_register($wp_customize) {
    // Sekolah Identity Section
    $wp_customize->add_section('sekolah_identity', array(
        'title'    => __('Identitas Sekolah', 'sekolah-pro'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('sekolah_npsn', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sekolah_npsn', array(
        'label'   => __('NPSN', 'sekolah-pro'),
        'section' => 'sekolah_identity',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sekolah_nss', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sekolah_nss', array(
        'label'   => __('NSS', 'sekolah-pro'),
        'section' => 'sekolah_identity',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sekolah_akreditasi', array(
        'default'           => 'A',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sekolah_akreditasi', array(
        'label'   => __('Akreditasi', 'sekolah-pro'),
        'section' => 'sekolah_identity',
        'type'    => 'select',
        'choices' => array(
            'A' => 'A',
            'B' => 'B',
            'C' => 'C',
        ),
    ));
    
    $wp_customize->add_setting('sekolah_tahun_berdiri', array(
        'default'           => date('Y'),
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('sekolah_tahun_berdiri', array(
        'label'   => __('Tahun Berdiri', 'sekolah-pro'),
        'section' => 'sekolah_identity',
        'type'    => 'number',
    ));
    
    $wp_customize->add_setting('sekolah_jumlah_siswa', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('sekolah_jumlah_siswa', array(
        'label'   => __('Jumlah Siswa', 'sekolah-pro'),
        'section' => 'sekolah_identity',
        'type'    => 'number',
    ));
    
    // Contact Section
    $wp_customize->add_section('sekolah_contact', array(
        'title'    => __('Kontak Sekolah', 'sekolah-pro'),
        'priority' => 31,
    ));
    
    $wp_customize->add_setting('sekolah_alamat', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('sekolah_alamat', array(
        'label'   => __('Alamat Lengkap', 'sekolah-pro'),
        'section' => 'sekolah_contact',
        'type'    => 'textarea',
    ));
    
    $wp_customize->add_setting('sekolah_telepon', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sekolah_telepon', array(
        'label'   => __('Telepon', 'sekolah-pro'),
        'section' => 'sekolah_contact',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sekolah_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('sekolah_email', array(
        'label'   => __('Email', 'sekolah-pro'),
        'section' => 'sekolah_contact',
        'type'    => 'email',
    ));
    
    $wp_customize->add_setting('sekolah_whatsapp', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sekolah_whatsapp', array(
        'label'   => __('WhatsApp', 'sekolah-pro'),
        'section' => 'sekolah_contact',
        'type'    => 'text',
    ));
    
    // Color Scheme Section
    $wp_customize->add_section('sekolah_colors', array(
        'title'    => __('Warna Template', 'sekolah-pro'),
        'priority' => 35,
    ));
    
    $wp_customize->add_setting('sekolah_color_primary', array(
        'default'           => '#0056b3',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'sekolah_color_primary', array(
        'label'   => __('Warna Utama', 'sekolah-pro'),
        'section' => 'sekolah_colors',
    )));
    
    $wp_customize->add_setting('sekolah_color_header_bg', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'sekolah_color_header_bg', array(
        'label'   => __('Background Header', 'sekolah-pro'),
        'section' => 'sekolah_colors',
    )));
    
    $wp_customize->add_setting('sekolah_color_footer_bg', array(
        'default'           => '#333333',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'sekolah_color_footer_bg', array(
        'label'   => __('Background Footer', 'sekolah-pro'),
        'section' => 'sekolah_colors',
    )));
}
add_action('customize_register', 'sekolah_customize_register');

// ============================================
// CUSTOM FUNCTIONS
// ============================================

function sekolah_get_option($key, $default = '') {
    $options = get_option('sekolah_theme_options');
    return isset($options[$key]) ? $options[$key] : $default;
}

function sekolah_generate_ppdb_number() {
    $year = date('Y');
    $prefix = 'PPDB' . $year;
    
    $args = array(
        'post_type'      => 'ppdb',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => array(
            array(
                'key'     => '_ppdb_no_pendaftaran',
                'value'   => $prefix,
                'compare' => 'LIKE',
            ),
        ),
    );
    
    $query = new WP_Query($args);
    $last_number = 0;
    
    if ($query->have_posts()) {
        $query->the_post();
        $last_no = get_post_meta(get_the_ID(), '_ppdb_no_pendaftaran', true);
        $last_number = intval(substr($last_no, -4));
    }
    wp_reset_postdata();
    
    $new_number = $last_number + 1;
    return $prefix . str_pad($new_number, 4, '0', STR_PAD_LEFT);
}

function sekolah_get_statistics() {
    $stats = array(
        'guru'      => wp_count_posts('guru')->publish,
        'siswa'     => sekolah_get_option('jumlah_siswa', 0),
        'prestasi'  => wp_count_posts('prestasi')->publish,
        'tahun'     => sekolah_get_option('tahun_berdiri', date('Y')),
    );
    return $stats;
}

function sekolah_custom_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'sekolah_custom_excerpt_length', 999);

function sekolah_custom_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'sekolah_custom_excerpt_more');

function sekolah_get_thumbnail($post_id = null, $size = 'sekolah-card') {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    if (has_post_thumbnail($post_id)) {
        return get_the_post_thumbnail($post_id, $size);
    }
    
    return '<img src="' . get_template_directory_uri() . '/assets/images/placeholder.jpg" alt="' . get_the_title($post_id) . '">';
}

function sekolah_format_date($date, $format = 'long') {
    $bulan = array(
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    );
    
    $timestamp = strtotime($date);
    $tanggal = date('j', $timestamp);
    $bulan_num = date('n', $timestamp);
    $tahun = date('Y', $timestamp);
    
    if ($format === 'long') {
        return $tanggal . ' ' . $bulan[$bulan_num] . ' ' . $tahun;
    }
    
    return date('d/m/Y', $timestamp);
}

// ============================================
// LOAD IMPORT/EXPORT MODULE
// ============================================
if (file_exists(get_template_directory() . '/includes/import-export-data.php')) {
    require_once get_template_directory() . '/includes/import-export-data.php';
}

// Enqueue Import/Export Scripts
function sekolah_enqueue_import_export_scripts() {
    if (is_page(array('data-siswa'))) {
        wp_enqueue_style('sekolah-import-export-css', get_template_directory_uri() . '/assets/css/import-export.css', array(), '1.0.0');
        wp_enqueue_script('sekolah-import-export', get_template_directory_uri() . '/assets/js/import-export-v2.js', array('bootstrap-bundle'), '2.0.0', true);
        wp_localize_script('sekolah-import-export', 'sekolahImportExport', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('siswa_nonce'),
            'theme_url' => get_template_directory_uri()
        ));
    }
}
add_action('wp_enqueue_scripts', 'sekolah_enqueue_import_export_scripts');

?>