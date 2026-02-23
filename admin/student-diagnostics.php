<?php
/**
 * Database Diagnostic Tool
 * Dijalankan via URL: admin.php?page=sekolah-student-manager&debug=1
 * 
 * Untuk admin debug database issues
 */

if (!defined('ABSPATH')) {
    exit;
}

// Ini adalah debug page untuk memeriksa database structure dan data
// Copy paste di admin/student-manager.php sebelum form section

function sekolah_diagnose_student_database() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    global $wpdb;
    $table_siswa = $wpdb->prefix . 'sekolah_siswa';
    
    // Check table existence
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_siswa'");
    
    if (!$table_exists) {
        return "<div class='notice notice-error'><p>Table tidak ada: $table_siswa</p></div>";
    }
    
    // Get table structure
    $columns = $wpdb->get_results("DESCRIBE $table_siswa");
    
    // Get sample data
    $sample = $wpdb->get_row("SELECT * FROM $table_siswa LIMIT 1");
    
    // Build diagnostic report
    $html = '<div style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; border-radius: 5px; margin: 15px 0; font-family: monospace; font-size: 12px;">';
    
    $html .= '<h4>📊 DATABASE DIAGNOSTIC</h4>';
    
    $html .= '<strong>Table Structure:</strong><br>';
    if ($columns) {
        $html .= '<table style="width: 100%; border-collapse: collapse;"><tr style="background: #e0e0e0;"><th style="text-align: left; padding: 5px; border: 1px solid #ccc;">Field</th><th style="text-align: left; padding: 5px; border: 1px solid #ccc;">Type</th><th style="text-align: left; padding: 5px; border: 1px solid #ccc;">Null</th><th style="text-align: left; padding: 5px; border: 1px solid #ccc;">Default</th></tr>';
        foreach ($columns as $col) {
            $html .= '<tr>';
            $html .= '<td style="padding: 5px; border: 1px solid #ccc;">' . esc_html($col->Field) . '</td>';
            $html .= '<td style="padding: 5px; border: 1px solid #ccc;">' . esc_html($col->Type) . '</td>';
            $html .= '<td style="padding: 5px; border: 1px solid #ccc;">' . esc_html($col->Null) . '</td>';
            $html .= '<td style="padding: 5px; border: 1px solid #ccc;">' . esc_html($col->Default ?? '-') . '</td>';
            $html .= '</tr>';
        }
        $html .= '</table>';
    }
    
    $html .= '<br><strong>Sample Data:</strong><br>';
    if ($sample) {
        $html .= '<pre style="background: white; padding: 10px; border: 1px solid #ccc; overflow-x: auto;">';
        $html .= esc_html(print_r((array)$sample, true));
        $html .= '</pre>';
    } else {
        $html .= '<span style="color: #d32f2f;">⚠️ No data found in table</span>';
    }
    
    // Data count
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_siswa");
    $html .= '<br><strong>Total Records:</strong> ' . intval($count);
    
    // Check for null columns
    $html .= '<br><strong>Empty Column Check:</strong><br>';
    foreach ($columns as $col) {
        $null_count = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM $table_siswa WHERE {$col->Field} IS NULL OR {$col->Field} = ''",
                array()
            )
        );
        if ($null_count > 0) {
            $html .= "- {$col->Field}: $null_count empty records<br>";
        }
    }
    
    $html .= '</div>';
    
    return $html;
}

// Return diagnostic HTML untuk ditampilkan di admin
return sekolah_diagnose_student_database();
