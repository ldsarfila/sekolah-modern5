<?php
/**
 * Template Name: Input Nilai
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
                            <a class="nav-link active" href="<?php echo esc_url(home_url('/input-nilai')); ?>">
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
                            <a class="nav-link" href="<?php echo esc_url(home_url('/jadwal-mengajar')); ?>">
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
                    <h1 class="h2">Input Nilai</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                    </div>
                </div>
                
                <!-- Form Input Nilai -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-journal-text"></i> Form Input Nilai Siswa</h5>
                    </div>
                    <div class="card-body">
                        <form id="nilaiForm">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="kelas" class="form-label">Pilih Kelas</label>
                                    <select class="form-select" id="kelas" name="kelas" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <option value="X-IPA-1">X IPA 1</option>
                                        <option value="X-IPA-2">X IPA 2</option>
                                        <option value="X-IPS-1">X IPS 1</option>
                                        <option value="XI-IPA-1">XI IPA 1</option>
                                        <option value="XI-IPA-2">XI IPA 2</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="mataPelajaran" class="form-label">Mata Pelajaran</label>
                                    <select class="form-select" id="mataPelajaran" name="mataPelajaran" required>
                                        <option value="">-- Pilih Mata Pelajaran --</option>
                                        <option value="Matematika">Matematika</option>
                                        <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                        <option value="Bahasa Inggris">Bahasa Inggris</option>
                                        <option value="IPA">Ilmu Pengetahuan Alam</option>
                                    </select>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>No</th>
                                            <th>NIS</th>
                                            <th>Nama Siswa</th>
                                            <th>Nilai Tugas</th>
                                            <th>Nilai UH</th>
                                            <th>Nilai UTS</th>
                                            <th>Nilai UAS</th>
                                            <th>Nilai Akhir</th>
                                        </tr>
                                    </thead>
                                    <tbody id="nilaiTableBody">
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-3">
                                                Pilih kelas terlebih dahulu
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary" id="submitNilaiBtn" disabled>
                                    <i class="bi bi-check-circle"></i> Simpan Nilai
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="bi bi-arrow-clockwise"></i> Reset
                                </button>
                            </div>
                        </form>

                        <script>
                        // Initialize form once sekolahAjax is available
                        function initNilaiForm() {
                            if (typeof sekolahAjax === 'undefined') {
                                // sekolahAjax not available yet, retry after 50ms
                                setTimeout(initNilaiForm, 50);
                                return;
                            }

                            // sekolahAjax is available, attach event listeners
                            document.getElementById('kelas').addEventListener('change', async function() {
                                const kelas = this.value;
                                if (!kelas) {
                                    document.getElementById('nilaiTableBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted py-3">Pilih kelas terlebih dahulu</td></tr>';
                                    document.getElementById('submitNilaiBtn').disabled = true;
                                    return;
                                }

                                // Load siswa for selected class
                                const formData = new FormData();
                                formData.append('action', 'load_siswa_list');
                                formData.append('nonce', sekolahAjax.nonce);
                                formData.append('kelas', kelas);

                                try {
                                    const response = await fetch(sekolahAjax.ajaxurl, {
                                        method: 'POST',
                                        body: formData
                                    });
                                    const data = await response.json();

                                    if (data.success) {
                                        const siswa = data.data.siswa;
                                        let html = '';
                                        
                                        if (siswa.length === 0) {
                                            html = '<tr><td colspan="8" class="text-center text-muted py-3">Tidak ada siswa di kelas ini</td></tr>';
                                        } else {
                                            siswa.forEach((s, index) => {
                                                html += `<tr>
                                                    <td>${index + 1}</td>
                                                    <td>${s.NIS}</td>
                                                    <td>${s.nama_siswa}</td>
                                                    <td><input type="number" class="form-control form-control-sm nilai-input" data-nis="${s.NIS}" data-jenis="tugas" min="0" max="100" placeholder="0-100"></td>
                                                    <td><input type="number" class="form-control form-control-sm nilai-input" data-nis="${s.NIS}" data-jenis="harian" min="0" max="100" placeholder="0-100"></td>
                                                    <td><input type="number" class="form-control form-control-sm nilai-input" data-nis="${s.NIS}" data-jenis="uts" min="0" max="100" placeholder="0-100"></td>
                                                    <td><input type="number" class="form-control form-control-sm nilai-input" data-nis="${s.NIS}" data-jenis="uas" min="0" max="100" placeholder="0-100"></td>
                                                    <td><span class="badge bg-info nilai-akhir-${s.NIS}">-</span></td>
                                                </tr>`;
                                            });

                                            // Add input change listeners to calculate nilai akhir
                                            document.querySelectorAll('.nilai-input').forEach(input => {
                                                input.addEventListener('change', function() {
                                                    const nis = this.getAttribute('data-nis');
                                                    const row = this.closest('tr');
                                                    const tugas = parseFloat(row.querySelector('[data-jenis="tugas"]').value) || 0;
                                                    const harian = parseFloat(row.querySelector('[data-jenis="harian"]').value) || 0;
                                                    const uts = parseFloat(row.querySelector('[data-jenis="uts"]').value) || 0;
                                                    const uas = parseFloat(row.querySelector('[data-jenis="uas"]').value) || 0;
                                                    
                                                    const akhir = ((tugas + harian) / 2 * 0.3 + uts * 0.3 + uas * 0.4).toFixed(2);
                                                    row.querySelector(`.nilai-akhir-${nis}`).textContent = akhir;
                                                });
                                            });
                                        }

                                        document.getElementById('nilaiTableBody').innerHTML = html;
                                        document.getElementById('submitNilaiBtn').disabled = false;
                                    } else {
                                        alert(data.data);
                                    }
                                } catch (e) {
                                    console.error(e);
                                    alert('Gagal memuat data siswa');
                                }
                            });

                            document.getElementById('nilaiForm').addEventListener('submit', async function(e) {
                                e.preventDefault();

                                const kelas = document.getElementById('kelas').value;
                                const mapel = document.getElementById('mataPelajaran').value;

                                if (!kelas || !mapel) {
                                    alert('Pilih kelas dan mata pelajaran');
                                    return;
                                }

                                // Collect nilai data
                                const nilaiData = {};
                                document.querySelectorAll('.nilai-input').forEach(input => {
                                    const nis = input.getAttribute('data-nis');
                                    const jenis = input.getAttribute('data-jenis');
                                    const value = parseFloat(input.value) || null;

                                    if (!nilaiData[nis]) {
                                        nilaiData[nis] = {};
                                    }
                                    nilaiData[nis][`nilai_${jenis}`] = value;
                                });

                                const formData = new FormData();
                                formData.append('action', 'simpan_nilai');
                                formData.append('nonce', sekolahAjax.nonce);
                                formData.append('kelas', kelas);
                                formData.append('mata_pelajaran', mapel);
                                formData.append('nilai_data', JSON.stringify(nilaiData));

                                try {
                                    const response = await fetch(sekolahAjax.ajaxurl, {
                                        method: 'POST',
                                        body: formData
                                    });
                                    const data = await response.json();

                                    if (data.success) {
                                        alert('✅ Nilai berhasil disimpan');
                                        this.reset();
                                        document.getElementById('nilaiTableBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted py-3">Pilih kelas terlebih dahulu</td></tr>';
                                    } else {
                                        alert('❌ ' + data.data);
                                    }
                                } catch (e) {
                                    console.error(e);
                                    alert('Gagal menyimpan nilai');
                                }
                            });
                        }

                        // Start initialization when DOM is ready
                        if (document.readyState === 'loading') {
                            document.addEventListener('DOMContentLoaded', initNilaiForm);
                        } else {
                            initNilaiForm();
                        }
                        </script>
                    </div>
                </div>

                <!-- Riwayat Input Nilai -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Input Nilai</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Kelas</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Tipe Nilai</th>
                                        <th>Jumlah Siswa</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>15 Feb 2026</td>
                                        <td>X IPA 1</td>
                                        <td>Matematika</td>
                                        <td><span class="badge bg-primary">Tugas</span></td>
                                        <td>32</td>
                                        <td><span class="badge bg-success">Selesai</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>14 Feb 2026</td>
                                        <td>X IPA 1</td>
                                        <td>Matematika</td>
                                        <td><span class="badge bg-info">UH</span></td>
                                        <td>32</td>
                                        <td><span class="badge bg-success">Selesai</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<?php get_footer(); ?>
