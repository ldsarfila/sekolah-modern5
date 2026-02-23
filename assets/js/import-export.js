/**
 * Student Data Import/Export Handler
 * 
 * @package Sekolah_Pro
 * @version 1.0.0
 */

(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize
        initExportFeature();
        initImportFeature();
        initTemplateDownload();
    });

    /**
     * Initialize Export Feature
     */
    function initExportFeature() {
        const exportBtn = document.getElementById('exportBtn');
        const confirmExportBtn = document.getElementById('confirmExportBtn');
        const exportAllClasses = document.getElementById('exportAllClasses');
        const exportSelectedClass = document.getElementById('exportSelectedClass');

        if (!exportBtn) return;

        // Handle export all/selected toggle
        exportAllClasses.addEventListener('change', function() {
            exportSelectedClass.checked = false;
        });

        exportSelectedClass.addEventListener('change', function() {
            exportAllClasses.checked = false;
        });

        // Handle export confirmation
        confirmExportBtn.addEventListener('click', function() {
            const format = document.querySelector('input[name="exportFormat"]:checked').value;
            const allClasses = document.getElementById('exportAllClasses').checked;
            const selectedColumns = getSelectedExportColumns();

            if (selectedColumns.length === 0) {
                showAlert('Pilih minimal 1 kolom untuk diexport', 'warning');
                return;
            }

            performExport({
                format: format,
                allClasses: allClasses,
                columns: selectedColumns
            });
        });
    }

    /**
     * Initialize Import Feature
     */
    function initImportFeature() {
        const importFile = document.getElementById('importFile');
        const previewImportBtn = document.getElementById('previewImportBtn');
        const confirmImportBtn = document.getElementById('confirmImportBtn');

        if (!importFile) return;

        // Handle file selection
        importFile.addEventListener('change', function() {
            if (this.files.length > 0) {
                validateImportFile(this.files[0]);
            }
        });

        // Handle preview
        previewImportBtn.addEventListener('click', function() {
            if (!importFile.files[0]) {
                showAlert('Pilih file terlebih dahulu', 'warning');
                return;
            }

            performPreview(importFile.files[0]);
        });

        // Handle confirm import
        confirmImportBtn.addEventListener('click', function() {
            if (!importFile.files[0]) {
                showAlert('Pilih file terlebih dahulu', 'warning');
                return;
            }

            const option = document.querySelector('input[name="importOption"]:checked').value;
            performImport(importFile.files[0], option);
        });
    }

    /**
     * Initialize Template Download
     */
    function initTemplateDownload() {
        const downloadTemplateBtn = document.getElementById('downloadTemplateBtn');
        const downloadTemplateLink = document.getElementById('downloadTemplateLink');

        if (!downloadTemplateBtn) return;

        downloadTemplateBtn.addEventListener('click', function() {
            downloadTemplate();
        });

        if (downloadTemplateLink) {
            downloadTemplateLink.addEventListener('click', function(e) {
                e.preventDefault();
                downloadTemplate();
            });
        }
    }

    /**
     * Get selected export columns
     */
    function getSelectedExportColumns() {
        const columns = [];

        const columnMapping = {
            'colNIS': 'NIS',
            'colNama': 'Nama Siswa',
            'colJenisKelamin': 'Jenis Kelamin',
            'colTglLahir': 'Tanggal Lahir',
            'colAlamat': 'Alamat',
            'colNoHP': 'No. HP'
        };

        for (const [id, name] of Object.entries(columnMapping)) {
            const element = document.getElementById(id);
            if (element && element.checked) {
                columns.push(name);
            }
        }

        return columns;
    }

    /**
     * Validate import file
     */
    function validateImportFile(file) {
        const maxSize = 5 * 1024 * 1024; // 5MB
        const allowedTypes = ['csv', 'xlsx', 'xls'];
        const fileExt = file.name.split('.').pop().toLowerCase();

        if (file.size > maxSize) {
            showAlert('Ukuran file melebihi 5MB', 'danger');
            document.getElementById('importFile').value = '';
            return false;
        }

        if (!allowedTypes.includes(fileExt)) {
            showAlert('Format file tidak didukung. Gunakan CSV, XLSX, atau XLS', 'danger');
            document.getElementById('importFile').value = '';
            return false;
        }

        showAlert('File valid. Klik Preview untuk melihat data', 'success');
        return true;
    }

    /**
     * Perform export
     */
    function performExport(params) {
        const button = document.getElementById('confirmExportBtn');
        const originalText = button.innerHTML;

        try {
            // Show progress
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengexport...';

            // Simulate export for now (implement actual backend call)
            setTimeout(() => {
                // In production, call backend endpoint
                console.log('Export params:', params);
                
                showAlert(
                    `Export dimulai dalam format ${params.format.toUpperCase()} dengan ${params.columns.length} kolom`,
                    'success'
                );

                button.disabled = false;
                button.innerHTML = originalText;

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));
                if (modal) {
                    modal.hide();
                }
            }, 1500);
        } catch (error) {
            showAlert('Terjadi kesalahan: ' + error.message, 'danger');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    }

    /**
     * Perform preview import
     */
    function performPreview(file) {
        const button = document.getElementById('previewImportBtn');
        const originalText = button.innerHTML;

        try {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Preview...';

            // Read file (client-side preview)
            const reader = new FileReader();

            reader.onload = function(e) {
                const content = e.target.result;
                const rows = parseFileContent(file.name, content);

                if (rows.length === 0) {
                    showAlert('File kosong atau tidak dapat dibaca', 'warning');
                } else {
                    displayPreview(rows);
                    showAlert('Preview berhasil dimuat', 'success');
                }

                button.disabled = false;
                button.innerHTML = originalText;
            };

            reader.onerror = function() {
                showAlert('Gagal membaca file', 'danger');
                button.disabled = false;
                button.innerHTML = originalText;
            };

            reader.readAsText(file);
        } catch (error) {
            showAlert('Terjadi kesalahan: ' + error.message, 'danger');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    }

    /**
     * Parse file content
     */
    function parseFileContent(filename, content) {
        const fileExt = filename.split('.').pop().toLowerCase();
        let rows = [];

        if (fileExt === 'csv') {
            // Parse CSV
            rows = content.split('\n')
                .filter(line => line.trim() !== '')
                .map(line => {
                    // Handle CSV with semicolon or comma
                    return line.split(';').length > 1 
                        ? line.split(';') 
                        : line.split(',');
                });
        }
        // For XLSX, would need a library like XLSX.js

        return rows;
    }

    /**
     * Display preview
     */
    function displayPreview(rows) {
        if (rows.length === 0) return;

        const previewTable = document.getElementById('previewTable');
        const headersRow = document.getElementById('previewHeaders');
        const bodyRows = document.getElementById('previewBody');

        // Clear previous content
        headersRow.innerHTML = '';
        bodyRows.innerHTML = '';

        // Add headers
        const headers = rows[0].map(h => h.trim());
        headers.forEach(header => {
            const th = document.createElement('th');
            th.textContent = header;
            headersRow.appendChild(th);
        });

        // Add preview data (max 5 rows)
        const previewRows = rows.slice(1, 6);
        previewRows.forEach(row => {
            const tr = document.createElement('tr');
            row.forEach(cell => {
                const td = document.createElement('td');
                td.textContent = cell ? cell.trim() : '';
                tr.appendChild(td);
            });
            bodyRows.appendChild(tr);
        });

        // Show preview
        document.getElementById('importPreview').style.display = 'block';
    }

    /**
     * Perform import
     */
    function performImport(file, option) {
        const button = document.getElementById('confirmImportBtn');
        const originalText = button.innerHTML;

        try {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengimport...';

            // Simulate import
            setTimeout(() => {
                console.log('Import file:', file.name, 'Option:', option);
                
                showAlert(
                    `Data berhasil diimport dengan opsi "${getOptionLabel(option)}"`,
                    'success'
                );

                button.disabled = false;
                button.innerHTML = originalText;

                // Clear file input
                document.getElementById('importFile').value = '';
                document.getElementById('importPreview').style.display = 'none';

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('importModal'));
                if (modal) {
                    modal.hide();
                }

                // Refresh table (in production)
                // location.reload();
            }, 2000);
        } catch (error) {
            showAlert('Terjadi kesalahan: ' + error.message, 'danger');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    }

    /**
     * Download template
     */
    function downloadTemplate() {
        const button = document.getElementById('downloadTemplateBtn');
        const originalText = button.innerHTML;

        try {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengunduh...';

            // Create sample CSV
            const csvContent = [
                ['NIS', 'Nama Siswa', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Alamat', 'No. HP', 'Email', 'Kelas'],
                ['10001', 'Ahmad Rivandi', 'Laki-Laki', 'Jakarta', '2008-01-05', 'Jl. Merdeka No. 10', '081234567890', 'ahmad@email.com', 'X IPA 1'],
                ['10002', 'Budi Santoso', 'Laki-Laki', 'Bogor', '2008-02-12', 'Jl. Sudirman No. 20', '081987654321', 'budi@email.com', 'X IPA 1']
            ];

            const csvString = csvContent.map(row => 
                row.map(cell => `"${cell}"`).join(';')
            ).join('\n');

            // Create download
            const blob = new Blob(['\ufeff' + csvString], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);

            link.setAttribute('href', url);
            link.setAttribute('download', `template-siswa-${new Date().toISOString().split('T')[0]}.csv`);
            link.style.visibility = 'hidden';

            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            setTimeout(() => {
                button.disabled = false;
                button.innerHTML = originalText;
                showAlert('Template berhasil diunduh', 'success');
            }, 500);
        } catch (error) {
            showAlert('Gagal mengunduh template: ' + error.message, 'danger');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    }

    /**
     * Get option label
     */
    function getOptionLabel(option) {
        const options = {
            'replace': 'Ganti Data Lama',
            'merge': 'Gabung dengan Data Lama',
            'update': 'Perbarui Data yang Ada'
        };
        return options[option] || option;
    }

    /**
     * Show alert message
     */
    function showAlert(message, type = 'info') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.setAttribute('role', 'alert');
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;

        // Find alert container or create one
        let container = document.querySelector('.portal-content');
        if (!container) {
            container = document.body;
        }

        container.insertBefore(alertDiv, container.firstChild);

        // Auto dismiss after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
})();
