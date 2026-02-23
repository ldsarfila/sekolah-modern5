<?php
/**
 * Template Name: Jadwal Mengajar
 * Template Post Type: page
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

// Redirect if not logged in or not a teacher
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

$current_user = wp_get_current_user();
if (!in_array('guru', $current_user->roles) && !in_array('administrator', $current_user->roles)) {
    wp_redirect(home_url());
    exit;
}

get_header();
?>

<div class="portal-page">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block portal-sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/portal-guru')); ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/input-nilai')); ?>">
                                <i class="bi bi-journal-text"></i> Input Nilai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/input-absensi')); ?>">
                                <i class="bi bi-calendar-check"></i> Input Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/upload-materi')); ?>">
                                <i class="bi bi-cloud-upload"></i> Upload Elearning
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo esc_url(home_url('/jadwal-mengajar')); ?>">
                                <i class="bi bi-calendar-week"></i> Jadwal Mengajar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/data-siswa')); ?>">
                                <i class="bi bi-people"></i> Data Siswa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/rapor-siswa')); ?>">
                                <i class="bi bi-file-earmark-text"></i> Cetak Rapor
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Jadwal Mengajar</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                    </div>
                </div>
                
                <!-- Form Tambah Jadwal -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Jadwal Mengajar</h5>
                    </div>
                    <div class="card-body">
                        <form id="formTambahJadwal">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Hari</label>
                                    <select class="form-select" id="inputHari" required>
                                        <option value="">Pilih Hari</option>
                                        <option value="Senin">Senin</option>
                                        <option value="Selasa">Selasa</option>
                                        <option value="Rabu">Rabu</option>
                                        <option value="Kamis">Kamis</option>
                                        <option value="Jumat">Jumat</option>
                                        <option value="Sabtu">Sabtu</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" class="form-control" id="inputTanggal" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Jam Pelajaran</label>
                                    <input type="text" class="form-control" id="inputJam" placeholder="07:00 - 08:30" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Kelas</label>
                                    <select class="form-select" id="inputKelas" required>
                                        <option value="">Pilih Kelas</option>
                                        <option value="X IPA 1">X IPA 1</option>
                                        <option value="X IPA 2">X IPA 2</option>
                                        <option value="X IPS 1">X IPS 1</option>
                                        <option value="X IPS 2">X IPS 2</option>
                                        <option value="XI IPA 1">XI IPA 1</option>
                                        <option value="XI IPA 2">XI IPA 2</option>
                                        <option value="XI IPS 1">XI IPS 1</option>
                                        <option value="XI IPS 2">XI IPS 2</option>
                                        <option value="XII IPA 1">XII IPA 1</option>
                                        <option value="XII IPA 2">XII IPA 2</option>
                                        <option value="XII IPS 1">XII IPS 1</option>
                                        <option value="XII IPS 2">XII IPS 2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <label class="form-label">Mata Pelajaran</label>
                                    <input type="text" class="form-control" id="inputMataPelajaran" placeholder="Matematika" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Ruang</label>
                                    <input type="text" class="form-control" id="inputRuang" placeholder="Ruang 101" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Keterangan</label>
                                    <select class="form-select" id="inputKeterangan">
                                        <option value="Aktif">Aktif</option>
                                        <option value="Praktikum">Praktikum</option>
                                        <option value="Pengganti">Pengganti</option>
                                        <option value="Remedial">Remedial</option>
                                        <option value="Ujian">Ujian</option>
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success w-100" id="btnTambahJadwal">
                                        <i class="bi bi-plus-circle"></i> Tambah Jadwal
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Filter Jadwal -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Pilih Minggu</label>
                                <select class="form-select" id="filterMinggu">
                                    <option value="">Minggu Ini</option>
                                    <option value="1">Minggu Depan</option>
                                    <option value="2">2 Minggu Mendatang</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pilih Hari</label>
                                <select class="form-select" id="filterHari">
                                    <option value="">Semua Hari</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button class="btn btn-primary w-100" id="filterBtn">
                                    <i class="bi bi-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jadwal Minggu Ini -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-calendar-week"></i> Jadwal Minggu Ini</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Hari/Tanggal</th>
                                        <th>Jam Pelajaran</th>
                                        <th>Kelas</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Ruang</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Senin, 17 Feb 2026</td>
                                        <td>07:00 - 08:30</td>
                                        <td>X IPA 1</td>
                                        <td>Matematika</td>
                                        <td>Ruang 101</td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td>Senin, 17 Feb 2026</td>
                                        <td>08:30 - 10:00</td>
                                        <td>X IPS 1</td>
                                        <td>Bahasa Indonesia</td>
                                        <td>Ruang 102</td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td>Selasa, 18 Feb 2026</td>
                                        <td>07:00 - 08:30</td>
                                        <td>X IPA 2</td>
                                        <td>Matematika</td>
                                        <td>Ruang 103</td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td>Selasa, 18 Feb 2026</td>
                                        <td>10:00 - 11:30</td>
                                        <td>XI IPA 1</td>
                                        <td>IPA</td>
                                        <td>Lab IPA</td>
                                        <td><span class="badge bg-info">Praktikum</span></td>
                                    </tr>
                                    <tr>
                                        <td>Rabu, 19 Feb 2026</td>
                                        <td>08:30 - 10:00</td>
                                        <td>X IPA 1</td>
                                        <td>Bahasa Inggris</td>
                                        <td>Ruang 101</td>
                                        <td><span class="badge bg-warning text-dark">Pengganti</span></td>
                                    </tr>
                                    <tr>
                                        <td>Kamis, 20 Feb 2026</td>
                                        <td>07:00 - 08:30</td>
                                        <td>X IPS 1</td>
                                        <td>Sejarah</td>
                                        <td>Ruang 104</td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Statistik Mengajar -->
                <div class="row g-4 mt-4 mb-4">
                    <div class="col-md-3">
                        <div class="card border-left-primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4>6</h4>
                                        <p>Total Jam Mengajar</p>
                                    </div>
                                    <i class="bi bi-calendar2-check text-primary" style="font-size: 2.5rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4>4</h4>
                                        <p>Kelas Ajar</p>
                                    </div>
                                    <i class="bi bi-people text-success" style="font-size: 2.5rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4>2</h4>
                                        <p>Mata Pelajaran</p>
                                    </div>
                                    <i class="bi bi-book text-warning" style="font-size: 2.5rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-info">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4>128</h4>
                                        <p>Total Siswa</p>
                                    </div>
                                    <i class="bi bi-people-fill text-info" style="font-size: 2.5rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<script>
// Wait for sekolahAjax before initializing
function initJadwalMengajar() {
    if (typeof sekolahAjax === 'undefined') {
        setTimeout(initJadwalMengajar, 50);
        return;
    }

    (function() {
        'use strict';

        // ===== LOAD JADWAL DATA FROM LOCALSTORAGE =====
        let jadwalList = [];

        function loadJadwalData() {
            const saved = localStorage.getItem('jadwalData');
            if (saved) {
                jadwalList = JSON.parse(saved);
            } else {
                // Default jadwal
                jadwalList = [
                    { hari: 'Senin', tanggal: '17 Feb 2026', jam: '07:00 - 08:30', kelas: 'X IPA 1', mataPelajaran: 'Matematika', ruang: 'Ruang 101', keterangan: 'Aktif' },
                    { hari: 'Senin', tanggal: '17 Feb 2026', jam: '08:30 - 10:00', kelas: 'X IPS 1', mataPelajaran: 'Bahasa Indonesia', ruang: 'Ruang 102', keterangan: 'Aktif' },
                    { hari: 'Selasa', tanggal: '18 Feb 2026', jam: '07:00 - 08:30', kelas: 'X IPA 2', mataPelajaran: 'Matematika', ruang: 'Ruang 103', keterangan: 'Aktif' },
                    { hari: 'Selasa', tanggal: '18 Feb 2026', jam: '10:00 - 11:30', kelas: 'XI IPA 1', mataPelajaran: 'IPA', ruang: 'Lab IPA', keterangan: 'Praktikum' },
                    { hari: 'Rabu', tanggal: '19 Feb 2026', jam: '08:30 - 10:00', kelas: 'X IPA 1', mataPelajaran: 'Bahasa Inggris', ruang: 'Ruang 101', keterangan: 'Pengganti' },
                    { hari: 'Kamis', tanggal: '20 Feb 2026', jam: '07:00 - 08:30', kelas: 'X IPS 1', mataPelajaran: 'Sejarah', ruang: 'Ruang 104', keterangan: 'Aktif' }
                ];
                saveJadwalData();
            }
            displayJadwal();
        }

        function saveJadwalData() {
            localStorage.setItem('jadwalData', JSON.stringify(jadwalList));
        }

        // ===== DISPLAY JADWAL TABLE =====
        function displayJadwal() {
            const tbody = document.querySelector('table tbody');
            if (!tbody) return;

            tbody.innerHTML = '';

            jadwalList.forEach((jadwal, index) => {
                const badgeClass = jadwal.keterangan === 'Aktif' ? 'bg-success' : 
                                   jadwal.keterangan === 'Praktikum' ? 'bg-info' :
                                   jadwal.keterangan === 'Pengganti' ? 'bg-warning text-dark' :
                                   jadwal.keterangan === 'Remedial' ? 'bg-danger' :
                                   'bg-primary';

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${jadwal.hari}, ${jadwal.tanggal}</td>
                    <td>${jadwal.jam}</td>
                    <td>${jadwal.kelas}</td>
                    <td>${jadwal.mataPelajaran}</td>
                    <td>${jadwal.ruang}</td>
                    <td>
                        <span class="badge ${badgeClass}">${jadwal.keterangan}</span>
                        <button type="button" class="btn btn-sm btn-danger ms-2" onclick="deleteJadwal(${index})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });

            updateStatistik();
        }

        // ===== DELETE JADWAL =====
        window.deleteJadwal = function(index) {
            if (confirm('Hapus jadwal ini?')) {
                const jadwal = jadwalList[index];
                
                // Delete from database via AJAX
                const formData = new FormData();
                formData.append('action', 'hapus_jadwal');
                formData.append('nonce', sekolahAjax.nonce);
                formData.append('id', jadwal.id);

                fetch(sekolahAjax.ajaxurl, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        jadwalList.splice(index, 1);
                        saveJadwalData();
                        displayJadwal();
                        showAlert('✅ Jadwal berhasil dihapus', 'success');
                    } else {
                        showAlert('❌ ' + data.data, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('❌ Terjadi kesalahan', 'danger');
                });
            }
        };

        // ===== FORM SUBMIT HANDLER =====
        const formTambahJadwal = document.getElementById('formTambahJadwal');
        if (formTambahJadwal) {
            formTambahJadwal.addEventListener('submit', function(e) {
                e.preventDefault();

                const hari = document.getElementById('inputHari').value;
                const tanggal = document.getElementById('inputTanggal').value;
                const jam = document.getElementById('inputJam').value;
                const kelas = document.getElementById('inputKelas').value;
                const mataPelajaran = document.getElementById('inputMataPelajaran').value;
                const ruang = document.getElementById('inputRuang').value;
                const keterangan = document.getElementById('inputKeterangan').value;

                if (!hari || !tanggal || !jam || !kelas || !mataPelajaran || !ruang) {
                    showAlert('Semua field wajib diisi', 'danger');
                    return;
                }

                // Send to server via AJAX
                const formData = new FormData();
                formData.append('action', 'tambah_jadwal');
                formData.append('nonce', sekolahAjax.nonce);
                formData.append('hari', hari);
                formData.append('tanggal', tanggal);
                formData.append('jam', jam);
                formData.append('kelas', kelas);
                formData.append('mata_pelajaran', mataPelajaran);
                formData.append('ruang', ruang);
                formData.append('keterangan', keterangan);

                fetch(sekolahAjax.ajaxurl, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Format tanggal untuk display
                        const dateObj = new Date(tanggal);
                        const options = { year: 'numeric', month: 'short', day: 'numeric' };
                        const tanggalFormat = dateObj.toLocaleDateString('id-ID', options);

                        const newJadwal = {
                            id: Date.now(),
                            hari: hari,
                            tanggal: tanggalFormat,
                            jam: jam,
                            kelas: kelas,
                            mataPelajaran: mataPelajaran,
                            ruang: ruang,
                            keterangan: keterangan
                        };

                        jadwalList.push(newJadwal);
                        saveJadwalData();
                        displayJadwal();
                        this.reset();
                        showAlert('✅ ' + data.data.message, 'success');
                    } else {
                        showAlert('❌ ' + data.data, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('❌ Terjadi kesalahan', 'danger');
                });
            });
        }

        // ===== UPDATE STATISTIK =====
        function updateStatistik() {
            const totalJam = jadwalList.length;
            const kelas = new Set(jadwalList.map(j => j.kelas)).size;
            const mataPelajaran = new Set(jadwalList.map(j => j.mataPelajaran)).size;

            const jamElement = document.querySelector('.card-body .d-flex:nth-child(1) h4');
            const kelasElement = document.querySelector('.card-body .d-flex:nth-child(2) h4');
            const mapelElement = document.querySelector('.card-body .d-flex:nth-child(3) h4');

            if (jamElement) jamElement.textContent = totalJam;
            if (kelasElement) kelasElement.textContent = kelas;
            if (mapelElement) mapelElement.textContent = mataPelajaran;
        }

        // ===== SHOW ALERT =====
        function showAlert(message, type = 'info') {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.setAttribute('role', 'alert');
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;

            const container = document.querySelector('.portal-content');
            if (container) {
                container.insertBefore(alertDiv, container.firstChild);

                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.remove();
                    }
                }, 4000);
            }
        }

        // ===== INITIALIZE =====
        loadJadwalData();
    })();
}

// Start when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initJadwalMengajar);
} else {
    initJadwalMengajar();
}
</script>

<?php get_footer(); ?>
