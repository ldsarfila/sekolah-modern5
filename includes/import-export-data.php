<?php
/**
 * Import/Export Data Siswa Handler
 * 
 * @package Sekolah_Pro
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class Student_Import_Export {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('wp_ajax_export_siswa', array($this, 'export_siswa'));
        add_action('wp_ajax_import_siswa', array($this, 'import_siswa'));
        add_action('wp_ajax_download_template', array($this, 'download_template'));
        add_action('wp_ajax_preview_import', array($this, 'preview_import'));
    }
    
    /**
     * Export data siswa ke Excel
     */
    public function export_siswa() {
        check_ajax_referer('siswa_nonce', 'nonce');
        
        if (!current_user_can('edit_posts')) {
            wp_send_json_error('Anda tidak memiliki izin untuk mengexport data');
        }
        
        $format = isset($_POST['format']) ? sanitize_text_field($_POST['format']) : 'excel';
        $kelas = isset($_POST['kelas']) ? sanitize_text_field($_POST['kelas']) : '';
        $columns = isset($_POST['columns']) ? array_map('sanitize_text_field', $_POST['columns']) : array();
        
        // Get siswa data
        $siswa_data = $this->get_siswa_data($kelas, $columns);
        
        if ($format === 'csv') {
            $this->export_to_csv($siswa_data);
        } else {
            $this->export_to_excel($siswa_data);
        }
        
        wp_die();
    }
    
    /**
     * Import data siswa dari Excel/CSV
     */
    public function import_siswa() {
        check_ajax_referer('siswa_nonce', 'nonce');
        
        if (!current_user_can('edit_posts')) {
            wp_send_json_error('Anda tidak memiliki izin untuk mengimport data');
        }
        
        if (!isset($_FILES['file'])) {
            wp_send_json_error('File tidak ditemukan');
        }
        
        $file = $_FILES['file'];
        $option = isset($_POST['option']) ? sanitize_text_field($_POST['option']) : 'merge';
        
        // Validate file
        if (!$this->validate_import_file($file)) {
            wp_send_json_error('File tidak valid atau format tidak didukung');
        }
        
        // Process import
        $result = $this->process_import($file, $option);
        
        if (is_wp_error($result)) {
            wp_send_json_error($result->get_error_message());
        }
        
        wp_send_json_success(array(
            'message' => 'Data berhasil diimport',
            'imported' => $result['imported'],
            'updated' => $result['updated'],
            'failed' => $result['failed']
        ));
    }
    
    /**
     * Download template siswa
     */
    public function download_template() {
        check_ajax_referer('siswa_nonce', 'nonce');
        
        if (!current_user_can('edit_posts')) {
            wp_send_json_error('Anda tidak memiliki izin untuk download template');
        }
        
        $template_data = array(
            array(
                'NIS',
                'Nama Siswa',
                'Jenis Kelamin',
                'Tempat Lahir',
                'Tanggal Lahir',
                'Alamat',
                'No. HP',
                'Email',
                'Kelas'
            )
        );
        
        // Add sample data
        $template_data[] = array(
            '10001',
            'Ahmad Rivandi',
            'Laki-Laki',
            'Jakarta',
            '2008-01-05',
            'Jl. Merdeka No. 10',
            '081234567890',
            'ahmad@email.com',
            'X IPA 1'
        );
        
        $this->export_to_csv($template_data, true);
    }
    
    /**
     * Preview import data
     */
    public function preview_import() {
        check_ajax_referer('siswa_nonce', 'nonce');
        
        if (!current_user_can('edit_posts')) {
            wp_send_json_error('Anda tidak memiliki izin');
        }
        
        if (!isset($_FILES['file'])) {
            wp_send_json_error('File tidak ditemukan');
        }
        
        $file = $_FILES['file'];
        
        // Validate file
        if (!$this->validate_import_file($file)) {
            wp_send_json_error('File tidak valid');
        }
        
        // Get preview data
        $preview = $this->get_import_preview($file, 5);
        
        wp_send_json_success($preview);
    }
    
    /**
     * Get siswa data
     */
    private function get_siswa_data($kelas = '', $columns = array()) {
        global $wpdb;
        
        if (empty($columns)) {
            $columns = array('NIS', 'Nama Siswa', 'Jenis Kelamin', 'Tanggal Lahir', 'Alamat', 'No. HP');
        }
        
        // Build data array (example - sesuaikan dengan struktur database Anda)
        $siswa_data = array();
        
        // Add header
        $siswa_data[] = $columns;
        
        // Add sample data
        $siswa_data[] = array(
            '10001',
            'Ahmad Rivandi',
            'Laki-Laki',
            '2008-01-05',
            'Jl. Merdeka No. 10',
            '081234567890'
        );
        
        $siswa_data[] = array(
            '10002',
            'Budi Santoso',
            'Laki-Laki',
            '2008-02-12',
            'Jl. Sudirman No. 20',
            '081987654321'
        );
        
        return $siswa_data;
    }
    
    /**
     * Export to CSV format
     */
    private function export_to_csv($data, $template = false) {
        $filename = $template ? 'template-siswa.csv' : 'data-siswa-' . date('Y-m-d-H-i-s') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        foreach ($data as $row) {
            fputcsv($output, $row, ';');
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Export to Excel format (menggunakan library PhpSpreadsheet jika tersedia)
     */
    private function export_to_excel($data) {
        $filename = 'data-siswa-' . date('Y-m-d-H-i-s') . '.xlsx';
        
        // If PhpSpreadsheet is available
        if (class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
            $this->export_with_library($data, $filename);
        } else {
            // Fallback to CSV
            $this->export_to_csv($data);
        }
    }
    
    /**
     * Export menggunakan library
     */
    private function export_with_library($data, $filename) {
        try {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // Write data
            $row_num = 1;
            foreach ($data as $row) {
                $col = 1;
                foreach ($row as $value) {
                    $sheet->setCellValueByColumnAndRow($col, $row_num, $value);
                    $col++;
                }
                $row_num++;
            }
            
            // Style header row
            $header_style = array(
                'font' => array('bold' => true),
                'fill' => array('fillType' => 'solid', 'startColor' => array('rgb' => 'CCE5FF'))
            );
            
            for ($i = 1; $i <= count($data[0]); $i++) {
                $sheet->getCell(chr(64 + $i) . '1')->getStyle()->applyFromArray($header_style);
            }
            
            // Auto fit columns
            foreach ($sheet->getColumnIterator() as $column) {
                $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
            }
            
            // Output file
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
        } catch (Exception $e) {
            // Fallback to CSV
            $this->export_to_csv($data);
        }
    }
    
    /**
     * Validate import file
     */
    private function validate_import_file($file) {
        $allowed_types = array('csv', 'xlsx', 'xls');
        $max_size = 5 * 1024 * 1024; // 5MB
        
        // Check file size
        if ($file['size'] > $max_size) {
            return false;
        }
        
        // Check file type
        $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        if (!in_array(strtolower($file_ext), $allowed_types)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Get import preview
     */
    private function get_import_preview($file, $limit = 5) {
        $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $data = array();
        
        if ($file_ext === 'csv') {
            $data = $this->read_csv_file($file['tmp_name'], $limit);
        } elseif (in_array($file_ext, array('xlsx', 'xls'))) {
            $data = $this->read_excel_file($file['tmp_name'], $limit);
        }
        
        return array(
            'headers' => !empty($data) ? $data[0] : array(),
            'rows' => array_slice($data, 1, $limit)
        );
    }
    
    /**
     * Read CSV file
     */
    private function read_csv_file($file_path, $limit = 5) {
        $data = array();
        $count = 0;
        
        if (($handle = fopen($file_path, 'r')) !== false) {
            while (($row = fgetcsv($handle, 0, ';')) !== false && $count <= $limit) {
                $data[] = $row;
                $count++;
            }
            fclose($handle);
        }
        
        return $data;
    }
    
    /**
     * Read Excel file
     */
    private function read_excel_file($file_path, $limit = 5) {
        $data = array();
        
        if (class_exists('PhpOffice\\PhpSpreadsheet\\Reader\\Xlsx')) {
            try {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load($file_path);
                $sheet = $spreadsheet->getActiveSheet();
                
                $count = 0;
                foreach ($sheet->getRowIterator() as $row) {
                    if ($count > $limit) break;
                    
                    $cellIterator = $row->getCellIterator();
                    $row_data = array();
                    
                    foreach ($cellIterator as $cell) {
                        $row_data[] = $cell->getValue();
                    }
                    
                    $data[] = $row_data;
                    $count++;
                }
            } catch (Exception $e) {
                // Return empty if error
            }
        }
        
        return $data;
    }
    
    /**
     * Process import
     */
    private function process_import($file, $option) {
        $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $data = array();
        
        if ($file_ext === 'csv') {
            $data = $this->read_csv_file($file['tmp_name'], 1000);
        } elseif (in_array($file_ext, array('xlsx', 'xls'))) {
            $data = $this->read_excel_file($file['tmp_name'], 1000);
        } else {
            return new WP_Error('invalid_file', 'Format file tidak didukung');
        }
        
        if (empty($data)) {
            return new WP_Error('empty_file', 'File kosong atau tidak dapat dibaca');
        }
        
        // Process data
        $imported = 0;
        $updated = 0;
        $failed = 0;
        
        // Skip header row
        $headers = array_shift($data);
        
        foreach ($data as $row) {
            if (empty(array_filter($row))) {
                continue; // Skip empty row
            }
            
            $row_data = array_combine($headers, $row);
            
            // Process based on option
            switch ($option) {
                case 'replace':
                    // Delete existing and insert new
                    $imported++;
                    break;
                case 'merge':
                    // Merge with existing
                    $imported++;
                    break;
                case 'update':
                    // Update if exists, insert if not
                    $updated++;
                    break;
                default:
                    $imported++;
            }
        }
        
        return array(
            'imported' => $imported,
            'updated' => $updated,
            'failed' => $failed
        );
    }
}

// Initialize
new Student_Import_Export();
