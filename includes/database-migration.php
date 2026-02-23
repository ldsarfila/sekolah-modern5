<?php
/**
 * Database Migration dan Table Structure Verification
 * Memastikan struktur tabel sesuai dengan kebutuhan sistem
 * 
 * @package Sekolah_Pro
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Check dan perbaiki struktur tabel siswa
 * Memastikan semua kolom yang diperlukan ada
 */
function sekolah_verify_table_structure() {
    global $wpdb;
    
    $table_siswa = $wpdb->prefix . 'sekolah_siswa';
    
    // Get table structure
    $columns = $wpdb->get_results("DESCRIBE $table_siswa");
    
    if (empty($columns)) {
        // Tabel tidak ada, buat dari database-setup
        sekolah_create_tables();
        return;
    }
    
    $column_names = wp_list_pluck($columns, 'Field');
    $required_columns = array(
        'id',
        'NIS',
        'nama_siswa',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'kelas',
        'status',
        'user_id',
        'created_at',
        'updated_at'
    );
    
    $missing_columns = array_diff($required_columns, $column_names);
    
    if (!empty($missing_columns)) {
        sekolah_add_missing_columns($table_siswa, $missing_columns);
    }
}

/**
 * Tambahkan kolom yang hilang ke tabel siswa
 */
function sekolah_add_missing_columns($table, $missing_columns) {
    global $wpdb;
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Definisi kolom lengkap
    $column_definitions = array(
        'nama_siswa' => "nama_siswa varchar(255) NOT NULL DEFAULT ''",
        'user_id' => "user_id bigint(20)",
        'jenis_kelamin' => "jenis_kelamin varchar(20)",
        'tempat_lahir' => "tempat_lahir varchar(255)",
        'tanggal_lahir' => "tanggal_lahir date",
        'alamat' => "alamat text",
        'no_hp' => "no_hp varchar(20)",
        'created_at' => "created_at datetime DEFAULT CURRENT_TIMESTAMP",
        'updated_at' => "updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
    );
    
    $sql_updates = array();
    
    foreach ($missing_columns as $column) {
        if (isset($column_definitions[$column])) {
            $sql_updates[] = "ADD COLUMN " . $column_definitions[$column];
        }
    }
    
    if (!empty($sql_updates)) {
        $alter_sql = "ALTER TABLE $table " . implode(", ", $sql_updates);
        $wpdb->query($alter_sql);
    }
}

/**
 * Verifikasi koneksi database dan struktur tabel
 * Dijalankan saat admin mencoba mengakses Data Siswa
 */
function sekolah_ensure_siswa_table() {
    global $wpdb;
    
    $table_siswa = $wpdb->prefix . 'sekolah_siswa';
    
    // Cek apakah tabel ada
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_siswa'");
    
    if (!$table_exists) {
        // Tabel tidak ada, buat sekarang
        sekolah_create_tables();
    } else {
        // Tabel ada, verifikasi strukturnya
        sekolah_verify_table_structure();
    }
}

// Jalankan verifikasi saat admin load
add_action('current_screen', function() {
    if (is_admin() && current_user_can('manage_options')) {
        // Gunakan init hook dengan priority tinggi untuk memastikan WordPress sudah load penuh
        add_action('admin_init', function() {
            if (!did_action('sekolah_table_verified')) {
                sekolah_ensure_siswa_table();
                do_action('sekolah_table_verified');
            }
        }, 1);
    }
});

// Juga jalankan saat frontend untuk memastikan tabel ada
add_action('wp_loaded', function() {
    if (!did_action('sekolah_table_verified')) {
        sekolah_ensure_siswa_table();
        do_action('sekolah_table_verified');
    }
}, 1);

/**
 * AJAX Handler untuk Database Repair
 * Dipanggil ketika admin click button "Repair Database"
 */
add_action('wp_ajax_sekolah_repair_database', function() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized');
    }
    
    check_ajax_referer('sekolah_nonce', 'nonce');
    
    // Ensure tables and columns
    sekolah_ensure_siswa_table();
    sekolah_verify_table_structure();
    
    wp_send_json_success(array(
        'message' => __('Database repaired successfully!', 'sekolah-pro')
    ));
});

/**
 * Admin Notice untuk Database Status
 */
add_action('admin_notices', function() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Handle repair action
    if (isset($_GET['action']) && $_GET['action'] === 'sekolah_repair') {
        if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'sekolah_repair')) {
            wp_die('Security check failed');
        }
        
        // Repair database
        sekolah_ensure_siswa_table();
        sekolah_verify_table_structure();
        
        ?>
        <div class="notice notice-success is-dismissible">
            <p><strong><?php _e('Success!', 'sekolah-pro'); ?></strong> 
            <?php _e('Database has been repaired and optimized.', 'sekolah-pro'); ?>
            </p>
        </div>
        <?php
    }
    
    global $wpdb;
    $table_siswa = $wpdb->prefix . 'sekolah_siswa';
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_siswa'");
    
    if (!$table_exists) {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p><strong><?php _e('Sekolah Modern:', 'sekolah-pro'); ?></strong> 
            <?php _e('Database table not found. ', 'sekolah-pro'); ?>
            <a href="<?php echo wp_nonce_url(admin_url('admin.php?action=sekolah_repair'), 'sekolah_repair'); ?>" class="button button-primary">
                <?php _e('Repair Now', 'sekolah-pro'); ?>
            </a>
            </p>
        </div>
        <?php
    }
});

/**
 * Helper function untuk get nama kolom siswa (dengan fallback)
 * Menangani berbagai kemungkinan nama kolom yang ada
 */
function sekolah_get_student_name_column() {
    global $wpdb;
    
    $table_siswa = $wpdb->prefix . 'sekolah_siswa';
    
    // Cache hasil untuk performance
    static $name_column = null;
    if ($name_column !== null) {
        return $name_column;
    }
    
    // Check if table exists first
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_siswa'");
    if (!$table_exists) {
        error_log("Database error: Table $table_siswa does not exist");
        return 'NIS'; // Default fallback
    }
    
    // Cek kolom mana yang ada
    $columns = $wpdb->get_results("DESCRIBE $table_siswa", ARRAY_A);
    
    if (empty($columns)) {
        error_log("Database error: Cannot describe table $table_siswa");
        return 'NIS';
    }
    
    $column_names = wp_list_pluck($columns, 'Field');
    
    // Prioritas kolom
    $priority_columns = array('nama_siswa', 'nama', 'student_name', 'name');
    
    foreach ($priority_columns as $col) {
        if (in_array($col, $column_names)) {
            $name_column = $col;
            return $name_column;
        }
    }
    
    // Default ke NIS jika tidak ada kolom nama
    error_log("Warning: No name column found in table $table_siswa. Using NIS as fallback.");
    return 'NIS';
}
