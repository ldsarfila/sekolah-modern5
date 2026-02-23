<?php
/**
 * Import/Export Configuration
 * 
 * Customize Import/Export behavior by modifying this file
 * 
 * @package Sekolah_Pro
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Import/Export Configuration Class
 */
class Sekolah_Import_Export_Config {
    
    /**
     * Get all configurations
     */
    public static function get_config() {
        return array(
            'export' => self::get_export_config(),
            'import' => self::get_import_config(),
            'validation' => self::get_validation_config(),
            'templates' => self::get_template_config(),
        );
    }
    
    /**
     * Export Configuration
     */
    public static function get_export_config() {
        return array(
            // Supported formats
            'formats' => array(
                'excel' => array(
                    'extension' => 'xlsx',
                    'mime_type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'label' => 'Excel (.xlsx)',
                    'enabled' => true,
                ),
                'csv' => array(
                    'extension' => 'csv',
                    'mime_type' => 'text/csv',
                    'label' => 'CSV (.csv)',
                    'enabled' => true,
                ),
            ),
            
            // Available columns for export
            'columns' => array(
                'NIS' => array(
                    'label' => 'NIS',
                    'enabled' => true,
                    'default' => true,
                ),
                'Nama Siswa' => array(
                    'label' => 'Nama Siswa',
                    'enabled' => true,
                    'default' => true,
                ),
                'Jenis Kelamin' => array(
                    'label' => 'Jenis Kelamin',
                    'enabled' => true,
                    'default' => true,
                ),
                'Tempat Lahir' => array(
                    'label' => 'Tempat Lahir',
                    'enabled' => true,
                    'default' => false,
                ),
                'Tanggal Lahir' => array(
                    'label' => 'Tanggal Lahir',
                    'enabled' => true,
                    'default' => true,
                ),
                'Alamat' => array(
                    'label' => 'Alamat',
                    'enabled' => true,
                    'default' => true,
                ),
                'No. HP' => array(
                    'label' => 'No. HP',
                    'enabled' => true,
                    'default' => true,
                ),
                'Email' => array(
                    'label' => 'Email',
                    'enabled' => true,
                    'default' => false,
                ),
                'Kelas' => array(
                    'label' => 'Kelas',
                    'enabled' => true,
                    'default' => false,
                ),
            ),
            
            // CSV Settings
            'csv' => array(
                'separator' => ';', // Use semicolon for Excel compatibility
                'enclosure' => '"',
                'encoding' => 'UTF-8',
                'bom' => true, // Add UTF-8 BOM
            ),
            
            // Filename template
            'filename_template' => 'data-siswa-{date}-{time}.{ext}',
            
            // Include header row
            'include_header' => true,
            
            // Max rows to export (0 = unlimited)
            'max_rows' => 0,
        );
    }
    
    /**
     * Import Configuration
     */
    public static function get_import_config() {
        return array(
            // Supported file types
            'file_types' => array(
                'csv' => array(
                    'extension' => 'csv',
                    'mime_type' => 'text/csv',
                    'enabled' => true,
                ),
                'xlsx' => array(
                    'extension' => 'xlsx',
                    'mime_type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'enabled' => true,
                ),
                'xls' => array(
                    'extension' => 'xls',
                    'mime_type' => 'application/vnd.ms-excel',
                    'enabled' => true,
                ),
            ),
            
            // File size limit (in bytes)
            'max_file_size' => 5 * 1024 * 1024, // 5 MB
            
            // CSV Settings
            'csv' => array(
                'separator' => ';',
                'enclosure' => '"',
                'encoding' => 'UTF-8',
                'has_header' => true,
            ),
            
            // Import modes
            'modes' => array(
                'replace' => array(
                    'label' => 'Ganti Data Lama',
                    'description' => 'Mengganti semua data lama dengan data baru',
                    'enabled' => true,
                    'default' => false,
                ),
                'merge' => array(
                    'label' => 'Gabung dengan Data Lama',
                    'description' => 'Menambahkan data baru tanpa menimpa data lama',
                    'enabled' => true,
                    'default' => true,
                ),
                'update' => array(
                    'label' => 'Perbarui Data yang Ada',
                    'description' => 'Memperbarui data yang sudah ada, menambah yang baru',
                    'enabled' => true,
                    'default' => false,
                ),
            ),
            
            // Batch size for processing
            'batch_size' => 100,
            
            // Match column for update mode
            'match_column' => 'NIS',
            
            // Max rows to import (0 = unlimited)
            'max_rows' => 0,
        );
    }
    
    /**
     * Validation Configuration
     */
    public static function get_validation_config() {
        return array(
            // Minimum required columns
            'required_columns' => array(
                'NIS',
                'Nama Siswa',
            ),
            
            // Column validation rules
            'column_rules' => array(
                'NIS' => array(
                    'type' => 'string',
                    'required' => true,
                    'unique' => true,
                    'regex' => '/^\d+$/', // Digits only
                ),
                'Nama Siswa' => array(
                    'type' => 'string',
                    'required' => true,
                    'min_length' => 3,
                    'max_length' => 100,
                ),
                'Jenis Kelamin' => array(
                    'type' => 'string',
                    'required' => false,
                    'allowed_values' => array('Laki-Laki', 'Perempuan', 'L', 'P'),
                ),
                'Tanggal Lahir' => array(
                    'type' => 'date',
                    'required' => false,
                    'format' => 'YYYY-MM-DD',
                ),
                'No. HP' => array(
                    'type' => 'string',
                    'required' => false,
                    'regex' => '/^[0-9\-\+\(\)]{10,}$/',
                ),
                'Email' => array(
                    'type' => 'email',
                    'required' => false,
                ),
            ),
            
            // Skip validation (for performance)
            'skip_validation' => false,
            
            // Log validation errors
            'log_errors' => true,
        );
    }
    
    /**
     * Template Configuration
     */
    public static function get_template_config() {
        return array(
            // Template columns
            'columns' => array(
                'NIS',
                'Nama Siswa',
                'Jenis Kelamin',
                'Tempat Lahir',
                'Tanggal Lahir',
                'Alamat',
                'No. HP',
                'Email',
                'Kelas',
            ),
            
            // Sample data in template
            'include_sample_data' => true,
            'sample_rows' => 2,
            
            // Filename template
            'filename_template' => 'template-siswa-{date}.csv',
        );
    }
    
    /**
     * Get configuration value with dot notation
     * 
     * Usage: get('export.formats.excel.enabled')
     */
    public static function get($key, $default = null) {
        $config = self::get_config();
        $keys = explode('.', $key);
        
        foreach ($keys as $k) {
            if (is_array($config) && isset($config[$k])) {
                $config = $config[$k];
            } else {
                return $default;
            }
        }
        
        return $config;
    }
    
    /**
     * Apply filters for customization
     */
    public static function apply_filters() {
        // Allow filtering of configurations
        if (function_exists('apply_filters')) {
            apply_filters('sekolah_import_export_config', self::get_config());
        }
    }
}

// Initialize filters
Sekolah_Import_Export_Config::apply_filters();

/**
 * Helper function to get config
 */
function sekolah_get_import_export_config($key = null, $default = null) {
    if ($key === null) {
        return Sekolah_Import_Export_Config::get_config();
    }
    return Sekolah_Import_Export_Config::get($key, $default);
}

/**
 * Example Custom Hooks:
 * 
 * // Add custom column
 * add_filter('sekolah_import_export_columns', function($columns) {
 *     $columns['Custom Field'] = 'custom_field_value';
 *     return $columns;
 * });
 * 
 * // Customize CSV separator
 * add_filter('sekolah_import_export_csv_separator', function() {
 *     return ','; // Use comma instead of semicolon
 * });
 * 
 * // Validate imported data
 * add_filter('sekolah_import_export_validate_row', function($row, $headers) {
 *     // Custom validation logic
 *     return $row;
 * }, 10, 2);
 */
