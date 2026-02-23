/**
 * Student Data Import/Export Handler v2
 * With full functionality for export/import/manual input
 * 
 * @package Sekolah_Pro
 * @version 2.0.0
 */

(function() {
    'use strict';

    // Data storage in localStorage
    let siswaData = [];

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadSiswaData();
        initExportFeature();
        initImportFeature();
        initTemplateDownload();
        initManualInput();
    });

    /**
     * Load siswa data from localStorage
     */
    function loadSiswaData() {
        const saved = localStorage.getItem('siswaData');
        if (saved) {
            siswaData = JSON.parse(saved);
        } else {
            // Default data - 35 siswa
            siswaData = [
                { NIS: '10001', 'Nama Siswa': 'Ahmad Rivandi', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Jakarta', 'Tanggal Lahir': '2008-01-05', 'Alamat': 'Jl. Merdeka No. 10', 'No. HP': '081234567890', 'Kelas': 'X-IPA-1' },
                { NIS: '10002', 'Nama Siswa': 'Budi Santoso', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Bogor', 'Tanggal Lahir': '2008-02-12', 'Alamat': 'Jl. Sudirman No. 20', 'No. HP': '081987654321', 'Kelas': 'X-IPA-1' },
                { NIS: '10003', 'Nama Siswa': 'Citra Dewi', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Tangerang', 'Tanggal Lahir': '2008-03-18', 'Alamat': 'Jl. Gatot Subroto No. 30', 'No. HP': '089876543210', 'Kelas': 'X-IPA-1' },
                { NIS: '10004', 'Nama Siswa': 'Diana Kusuma', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Depok', 'Tanggal Lahir': '2008-04-22', 'Alamat': 'Jl. Ahmad Yani No. 40', 'No. HP': '085612345678', 'Kelas': 'X-IPA-1' },
                { NIS: '10005', 'Nama Siswa': 'Eka Pratama', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Jakarta', 'Tanggal Lahir': '2008-05-30', 'Alamat': 'Jl. Imam Bonjol No. 50', 'No. HP': '082456789012', 'Kelas': 'X-IPA-1' },
                { NIS: '10006', 'Nama Siswa': 'Farah Habib', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Bandung', 'Tanggal Lahir': '2008-06-14', 'Alamat': 'Jl. Flores No. 60', 'No. HP': '087123456789', 'Kelas': 'X-IPA-2' },
                { NIS: '10007', 'Nama Siswa': 'Ginting Hendra', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Medan', 'Tanggal Lahir': '2008-07-09', 'Alamat': 'Jl. Pattimura No. 70', 'No. HP': '081345678901', 'Kelas': 'X-IPA-2' },
                { NIS: '10008', 'Nama Siswa': 'Hana Indriani', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Surabaya', 'Tanggal Lahir': '2008-08-25', 'Alamat': 'Jl. Hos Cokro No. 80', 'No. HP': '082234567890', 'Kelas': 'X-IPA-2' },
                { NIS: '10009', 'Nama Siswa': 'Ilham Jaya', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Semarang', 'Tanggal Lahir': '2008-09-11', 'Alamat': 'Jl. Diponegoro No. 90', 'No. HP': '086567890123', 'Kelas': 'X-IPA-2' },
                { NIS: '10010', 'Nama Siswa': 'Jelita Kusuma', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Jakarta', 'Tanggal Lahir': '2008-10-19', 'Alamat': 'Jl. Kartini No. 100', 'No. HP': '085678901234', 'Kelas': 'X-IPA-2' },
                { NIS: '10011', 'Nama Siswa': 'Karim Luqman', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Yogyakarta', 'Tanggal Lahir': '2008-11-03', 'Alamat': 'Jl. Jenderal Sudirman No. 110', 'No. HP': '087890123456', 'Kelas': 'X-IPS-1' },
                { NIS: '10012', 'Nama Siswa': 'Lina Mardiana', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Bandung', 'Tanggal Lahir': '2008-12-27', 'Alamat': 'Jl. Gatot Subroto No. 120', 'No. HP': '082789012345', 'Kelas': 'X-IPS-1' },
                { NIS: '10013', 'Nama Siswa': 'Miftah Nur', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Bekasi', 'Tanggal Lahir': '2009-01-15', 'Alamat': 'Jl. Habibie No. 130', 'No. HP': '081290345678', 'Kelas': 'X-IPS-1' },
                { NIS: '10014', 'Nama Siswa': 'Nur Aini', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Cirebon', 'Tanggal Lahir': '2009-02-22', 'Alamat': 'Jl. Gunung Sahari No. 140', 'No. HP': '086890012345', 'Kelas': 'X-IPS-1' },
                { NIS: '10015', 'Nama Siswa': 'Oki Permadi', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Purwokerto', 'Tanggal Lahir': '2009-03-08', 'Alamat': 'Jl. Hayam Wuruk No. 150', 'No. HP': '085390012345', 'Kelas': 'X-IPS-2' },
                { NIS: '10016', 'Nama Siswa': 'Prima Ratna', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Klaten', 'Tanggal Lahir': '2009-04-16', 'Alamat': 'Jl. Jenderal Ahmad Yani No. 160', 'No. HP': '082490012345', 'Kelas': 'X-IPS-2' },
                { NIS: '10017', 'Nama Siswa': 'Qismah Riyanti', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Kediri', 'Tanggal Lahir': '2009-05-24', 'Alamat': 'Jl. Imam Bonjol No. 170', 'No. HP': '087490012345', 'Kelas': 'X-IPS-2' },
                { NIS: '10018', 'Nama Siswa': 'Randi Sugiono', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Malang', 'Tanggal Lahir': '2009-06-11', 'Alamat': 'Jl. Kaliurang No. 180', 'No. HP': '081590012345', 'Kelas': 'X-IPS-2' },
                { NIS: '10019', 'Nama Siswa': 'Sinta Teguh', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Jakarta', 'Tanggal Lahir': '2009-07-19', 'Alamat': 'Jl. Lenteng Agung No. 190', 'No. HP': '086590012345', 'Kelas': 'X-IPS-2' },
                { NIS: '10020', 'Nama Siswa': 'Taufik Udi', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Bogor', 'Tanggal Lahir': '2009-08-07', 'Alamat': 'Jl. Matraman No. 200', 'No. HP': '085690012345', 'Kelas': 'X-IPA-1' },
                { NIS: '10021', 'Nama Siswa': 'Utari Vika', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Tangerang', 'Tanggal Lahir': '2009-09-13', 'Alamat': 'Jl. Merbabu No. 210', 'No. HP': '082690012345', 'Kelas': 'X-IPA-1' },
                { NIS: '10022', 'Nama Siswa': 'Vivian Wicaksono', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Depok', 'Tanggal Lahir': '2009-10-29', 'Alamat': 'Jl. Nusantara No. 220', 'No. HP': '087690012345', 'Kelas': 'X-IPA-1' },
                { NIS: '10023', 'Nama Siswa': 'Wahyu Yusmanto', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Bandung', 'Tanggal Lahir': '2009-11-20', 'Alamat': 'Jl. Panjang No. 230', 'No. HP': '081690012345', 'Kelas': 'X-IPA-1' },
                { NIS: '10024', 'Nama Siswa': 'Xandra Zahra', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Jakarta', 'Tanggal Lahir': '2009-12-05', 'Alamat': 'Jl. Qadafi No. 240', 'No. HP': '085790012345', 'Kelas': 'X-IPA-2' },
                { NIS: '10025', 'Nama Siswa': 'Yoga Agus', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Semarang', 'Tanggal Lahir': '2010-01-12', 'Alamat': 'Jl. Raden Saleh No. 250', 'No. HP': '086790012345', 'Kelas': 'X-IPA-2' },
                { NIS: '10026', 'Nama Siswa': 'Yana Budi', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Bekasi', 'Tanggal Lahir': '2010-02-18', 'Alamat': 'Jl. Setia Budi No. 260', 'No. HP': '082790012345', 'Kelas': 'X-IPA-2' },
                { NIS: '10027', 'Nama Siswa': 'Zainul Citra', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Bandung', 'Tanggal Lahir': '2010-03-26', 'Alamat': 'Jl. Tanjungsari No. 270', 'No. HP': '087790012345', 'Kelas': 'X-IPA-2' },
                { NIS: '10028', 'Nama Siswa': 'Anisa Dinda', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Surabaya', 'Tanggal Lahir': '2010-04-10', 'Alamat': 'Jl. Urip Sumoharjo No. 280', 'No. HP': '081790012345', 'Kelas': 'X-IPS-1' },
                { NIS: '10029', 'Nama Siswa': 'Bima Eswara', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Yogyakarta', 'Tanggal Lahir': '2010-05-17', 'Alamat': 'Jl. Vereenigde Oost No. 290', 'No. HP': '085890012345', 'Kelas': 'X-IPS-1' },
                { NIS: '10030', 'Nama Siswa': 'Citra Fatimah', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Jakarta', 'Tanggal Lahir': '2010-06-23', 'Alamat': 'Jl. Wahid Hasyim No. 300', 'No. HP': '086890012345', 'Kelas': 'X-IPS-1' },
                { NIS: '10031', 'Nama Siswa': 'Dini Gunawan', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Bandung', 'Tanggal Lahir': '2010-07-31', 'Alamat': 'Jl. Xenia No. 310', 'No. HP': '082890012345', 'Kelas': 'X-IPS-1' },
                { NIS: '10032', 'Nama Siswa': 'Erik Hendra', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Bogor', 'Tanggal Lahir': '2010-08-14', 'Alamat': 'Jl. Yachya No. 320', 'No. HP': '087890012345', 'Kelas': 'X-IPS-2' },
                { NIS: '10033', 'Nama Siswa': 'Fina Indri', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Tangerang', 'Tanggal Lahir': '2010-09-21', 'Alamat': 'Jl. Zainal Abidin No. 330', 'No. HP': '081890012345', 'Kelas': 'X-IPS-2' },
                { NIS: '10034', 'Nama Siswa': 'Gandi Joko', 'Jenis Kelamin': 'Laki-Laki', 'Tempat Lahir': 'Depok', 'Tanggal Lahir': '2010-10-09', 'Alamat': 'Jl. Ahmad Dahlan No. 340', 'No. HP': '085990012345', 'Kelas': 'X-IPS-2' },
                { NIS: '10035', 'Nama Siswa': 'Hesti Karina', 'Jenis Kelamin': 'Perempuan', 'Tempat Lahir': 'Semarang', 'Tanggal Lahir': '2010-11-28', 'Alamat': 'Jl. Barata No. 350', 'No. HP': '086990012345', 'Kelas': 'X-IPS-2' }
            ];
            saveSiswaData();
        }
    }

    /**
     * Save siswa data to localStorage
     */
    function saveSiswaData() {
        localStorage.setItem('siswaData', JSON.stringify(siswaData));
    }

    /**
     * Initialize Manual Input Feature
     */
    function initManualInput() {
        const tambahSiswaBtn = document.getElementById('tambahSiswaBtn');
        if (!tambahSiswaBtn) return;

        tambahSiswaBtn.addEventListener('click', function() {
            if (validateForm()) {
                const newSiswa = collectFormData();
                
                // Save to database via AJAX
                const formData = new FormData();
                formData.append('action', 'tambah_siswa');
                formData.append('nonce', sekolahAjax.nonce);
                formData.append('NIS', newSiswa['NIS']);
                formData.append('nama_siswa', newSiswa['Nama Siswa']);
                formData.append('jenis_kelamin', newSiswa['Jenis Kelamin']);
                formData.append('tempat_lahir', newSiswa['Tempat Lahir']);
                formData.append('tanggal_lahir', newSiswa['Tanggal Lahir']);
                formData.append('alamat', newSiswa['Alamat']);
                formData.append('no_hp', newSiswa['No. HP']);
                formData.append('kelas', newSiswa['Kelas']);

                fetch(sekolahAjax.ajaxurl, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        siswaData.push(newSiswa);
                        saveSiswaData();
                        showAlert(`✅ Siswa ${newSiswa['Nama Siswa']} berhasil ditambahkan!`, 'success');
                        clearForm();
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showAlert('❌ ' + data.data, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('❌ Terjadi kesalahan', 'danger');
                });
            }
        });
    }

    /**
     * Validate form
     */
    function validateForm() {
        let isValid = true;
        const errors = {
            'nisiInput': 'nisiError',
            'namaInput': 'namaError',
            'jenisKelaminInput': 'jenisKelaminError',
            'kelasInput': 'kelasError'
        };

        // Reset errors
        Object.values(errors).forEach(errorId => {
            const el = document.getElementById(errorId);
            if (el) el.classList.remove('show');
        });

        // Validate required fields
        for (const [inputId, errorId] of Object.entries(errors)) {
            const input = document.getElementById(inputId);
            if (!input || !input.value.trim()) {
                const errorEl = document.getElementById(errorId);
                if (errorEl) errorEl.classList.add('show');
                isValid = false;
            }
        }

        // Check for duplicate NIS
        const nis = document.getElementById('nisiInput').value;
        if (siswaData.some(s => s.NIS === nis)) {
            showAlert('NIS sudah terdaftar!', 'danger');
            return false;
        }

        return isValid;
    }

    /**
     * Collect form data
     */
    function collectFormData() {
        return {
            'NIS': document.getElementById('nisiInput').value.trim(),
            'Nama Siswa': document.getElementById('namaInput').value.trim(),
            'Jenis Kelamin': document.getElementById('jenisKelaminInput').value,
            'Tempat Lahir': document.getElementById('tempatLahirInput').value.trim(),
            'Tanggal Lahir': document.getElementById('tglLahirInput').value,
            'Alamat': document.getElementById('alamatInput').value.trim(),
            'No. HP': document.getElementById('noHpInput').value.trim(),
            'Kelas': document.getElementById('kelasInput').value
        };
    }

    /**
     * Clear form
     */
    function clearForm() {
        const fields = ['nisiInput', 'namaInput', 'jenisKelaminInput', 'tempatLahirInput', 'tglLahirInput', 'alamatInput', 'noHpInput', 'kelasInput'];
        fields.forEach(field => {
            const el = document.getElementById(field);
            if (el) el.value = '';
        });
    }

    /**
     * Initialize Export Feature
     */
    function initExportFeature() {
        const exportBtn = document.getElementById('exportBtn');
        const confirmExportBtn = document.getElementById('confirmExportBtn');

        if (!exportBtn) return;

        // Handle quick export (default columns)
        exportBtn.addEventListener('click', function() {
            performExport({
                format: 'excel',
                columns: ['NIS', 'Nama Siswa', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Alamat', 'No. HP', 'Kelas']
            });
        });

        // Confirm export button
        if (confirmExportBtn) {
            confirmExportBtn.addEventListener('click', function() {
                const format = document.querySelector('input[name="exportFormat"]:checked').value;
                const selectedColumns = getSelectedExportColumns();

                if (selectedColumns.length === 0) {
                    showAlert('Pilih minimal 1 kolom untuk diexport', 'warning');
                    return;
                }

                performExport({
                    format: format,
                    columns: selectedColumns
                });
            });
        }
    }

    /**
     * Initialize Import Feature
     */
    function initImportFeature() {
        const importFile = document.getElementById('importFile');
        const previewImportBtn = document.getElementById('previewImportBtn');
        const confirmImportBtn = document.getElementById('confirmImportBtn');

        if (!importFile) return;

        importFile.addEventListener('change', function() {
            if (this.files.length > 0) {
                validateImportFile(this.files[0]);
            }
        });

        if (previewImportBtn) {
            previewImportBtn.addEventListener('click', function() {
                if (!importFile.files[0]) {
                    showAlert('Pilih file terlebih dahulu', 'warning');
                    return;
                }
                performPreview(importFile.files[0]);
            });
        }

        if (confirmImportBtn) {
            confirmImportBtn.addEventListener('click', function() {
                if (!importFile.files[0]) {
                    showAlert('Pilih file terlebih dahulu', 'warning');
                    return;
                }

                const option = document.querySelector('input[name="importOption"]:checked').value;
                performImport(importFile.files[0], option);
            });
        }
    }

    /**
     * Initialize Template Download
     */
    function initTemplateDownload() {
        const downloadTemplateBtn = document.getElementById('downloadTemplateBtn');
        if (!downloadTemplateBtn) return;

        downloadTemplateBtn.addEventListener('click', function() {
            downloadTemplate();
        });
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

        // If no columns selected, return all columns
        if (columns.length === 0) {
            return Object.values(columnMapping);
        }

        return columns;
    }

    /**
     * Validate import file
     */
    function validateImportFile(file) {
        const maxSize = 5 * 1024 * 1024;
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
        const button = document.getElementById('confirmExportBtn') || document.getElementById('exportBtn');
        const originalText = button.innerHTML;

        try {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengexport...';

            setTimeout(() => {
                if (params.format === 'csv') {
                    downloadCSVFile(siswaData, params.columns);
                } else {
                    downloadExcelFile(siswaData, params.columns);
                }

                showAlert(`✅ Berhasil export ${siswaData.length} data siswa dalam format ${params.format.toUpperCase()}`, 'success');

                button.disabled = false;
                button.innerHTML = originalText;

                // Close modal
                const modal = document.getElementById('exportModal');
                if (modal) {
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                }
            }, 1500);
        } catch (error) {
            showAlert('❌ Terjadi kesalahan: ' + error.message, 'danger');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    }

    /**
     * Download CSV File
     */
    function downloadCSVFile(data, columns) {
        let csvContent = columns.join(';') + '\n';

        data.forEach(row => {
            const values = columns.map(col => {
                const value = row[col] || '';
                return `"${value}"`;
            });
            csvContent += values.join(';') + '\n';
        });

        const blob = new Blob(['\ufeff' + csvContent], { type: 'text/csv;charset=utf-8;' });
        downloadFile(blob, `data-siswa-${formatDateTime(new Date())}.csv`);
    }

    /**
     * Download Excel File
     */
    function downloadExcelFile(data, columns) {
        let csvContent = columns.join(';') + '\n';

        data.forEach(row => {
            const values = columns.map(col => {
                const value = row[col] || '';
                return `"${value}"`;
            });
            csvContent += values.join(';') + '\n';
        });

        const blob = new Blob(['\ufeff' + csvContent], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=utf-8;' });
        downloadFile(blob, `data-siswa-${formatDateTime(new Date())}.xlsx`);
    }

    /**
     * Download file helper
     */
    function downloadFile(blob, filename) {
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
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

            const reader = new FileReader();

            reader.onload = function(e) {
                const content = e.target.result;
                const rows = parseFileContent(file.name, content);

                if (rows.length === 0) {
                    showAlert('File kosong atau tidak dapat dibaca', 'warning');
                } else {
                    displayPreview(rows);
                    showAlert('✅ Preview berhasil dimuat', 'success');
                }

                button.disabled = false;
                button.innerHTML = originalText;
            };

            reader.onerror = function() {
                showAlert('❌ Gagal membaca file', 'danger');
                button.disabled = false;
                button.innerHTML = originalText;
            };

            reader.readAsText(file);
        } catch (error) {
            showAlert('❌ Terjadi kesalahan: ' + error.message, 'danger');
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

        if (fileExt === 'csv' || fileExt === 'xlsx' || fileExt === 'xls') {
            rows = content.split('\n')
                .filter(line => line.trim() !== '')
                .map(line => {
                    return line.split(';').length > 1 
                        ? line.split(';') 
                        : line.split(',');
                });
        }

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

        if (!headersRow || !bodyRows) return;

        headersRow.innerHTML = '';
        bodyRows.innerHTML = '';

        const headers = rows[0].map(h => h.trim().replace(/"/g, ''));
        headers.forEach(header => {
            const th = document.createElement('th');
            th.textContent = header;
            headersRow.appendChild(th);
        });

        const previewRows = rows.slice(1, 6);
        previewRows.forEach(row => {
            const tr = document.createElement('tr');
            row.forEach(cell => {
                const td = document.createElement('td');
                td.textContent = cell ? cell.trim().replace(/"/g, '') : '';
                tr.appendChild(td);
            });
            bodyRows.appendChild(tr);
        });

        const previewSection = document.getElementById('importPreview');
        if (previewSection) previewSection.style.display = 'block';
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

            const reader = new FileReader();

            reader.onload = function(e) {
                const content = e.target.result;
                const rows = parseFileContent(file.name, content);

                if (rows.length < 2) {
                    showAlert('File tidak memiliki data', 'warning');
                    button.disabled = false;
                    button.innerHTML = originalText;
                    return;
                }

                // Process import
                const headers = rows[0].map(h => h.trim().replace(/"/g, ''));
                const dataRows = rows.slice(1);

                let imported = 0;
                let updated = 0;

                if (option === 'replace') {
                    siswaData = [];
                }

                dataRows.forEach(row => {
                    if (row.length === 0 || !row[0].trim()) return;

                    const rowData = {};
                    headers.forEach((header, index) => {
                        rowData[header] = row[index] ? row[index].trim().replace(/"/g, '') : '';
                    });

                    // Check if NIS already exists
                    const existingIndex = siswaData.findIndex(s => s.NIS === rowData.NIS);

                    if (existingIndex !== -1) {
                        if (option === 'update') {
                            siswaData[existingIndex] = rowData;
                            updated++;
                        }
                        // Skip if merge and already exists
                    } else {
                        siswaData.push(rowData);
                        imported++;
                    }
                });

                saveSiswaData();
                showAlert(`✅ Import berhasil! Ditambahkan: ${imported}, Diperbarui: ${updated}`, 'success');

                button.disabled = false;
                button.innerHTML = originalText;

                // Clear form
                document.getElementById('importFile').value = '';
                const previewSection = document.getElementById('importPreview');
                if (previewSection) previewSection.style.display = 'none';

                // Close modal
                const modal = document.getElementById('importModal');
                if (modal) {
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                }

                // Refresh table
                setTimeout(() => location.reload(), 1000);
            };

            reader.onerror = function() {
                showAlert('❌ Gagal membaca file', 'danger');
                button.disabled = false;
                button.innerHTML = originalText;
            };

            reader.readAsText(file);
        } catch (error) {
            showAlert('❌ Terjadi kesalahan: ' + error.message, 'danger');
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

            const templateData = [
                ['NIS', 'Nama Siswa', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Alamat', 'No. HP', 'Kelas'],
                ['10001', 'Ahmad Rivandi', 'Laki-Laki', 'Jakarta', '2008-01-05', 'Jl. Merdeka No. 10', '081234567890', 'X IPA 1'],
                ['10002', 'Budi Santoso', 'Laki-Laki', 'Bogor', '2008-02-12', 'Jl. Sudirman No. 20', '081987654321', 'X IPA 1'],
                ['10003', 'Citra Dewi', 'Perempuan', 'Tangerang', '2008-03-18', 'Jl. Gatot Subroto No. 30', '089876543210', 'X IPA 1']
            ];

            let csvContent = templateData.map(row => 
                row.map(cell => `"${cell}"`).join(';')
            ).join('\n');

            const blob = new Blob(['\ufeff' + csvContent], { type: 'text/csv;charset=utf-8;' });
            downloadFile(blob, `template-siswa-${formatDate(new Date())}.csv`);

            setTimeout(() => {
                button.disabled = false;
                button.innerHTML = originalText;
                showAlert('✅ Template berhasil diunduh', 'success');
            }, 500);
        } catch (error) {
            showAlert('❌ Gagal mengunduh template: ' + error.message, 'danger');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    }

    /**
     * Format date
     */
    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    /**
     * Format date time
     */
    function formatDateTime(date) {
        const dateStr = formatDate(date);
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        return `${dateStr}-${hours}-${minutes}`;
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

        let container = document.querySelector('.portal-content');
        if (!container) {
            container = document.body;
        }

        container.insertBefore(alertDiv, container.firstChild);

        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }
})();
