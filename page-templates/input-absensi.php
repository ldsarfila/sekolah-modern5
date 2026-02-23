<?php
/**
 * Template Name: Input Absensi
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
                            <a class="nav-link active" href="<?php echo esc_url(home_url('/input-absensi')); ?>">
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
                    <h1 class="h2">Input Absensi</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                    </div>
                </div>
                
                <!-- Form Input Absensi -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Form Input Absensi Siswa</h5>
                    </div>
                    <div class="card-body">
                        <form id="absensiForm">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="kelasAbsensi" class="form-label">Pilih Kelas</label>
                                    <select class="form-select" id="kelasAbsensi" name="kelasAbsensi" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <option value="X-IPA-1">X IPA 1</option>
                                        <option value="X-IPA-2">X IPA 2</option>
                                        <option value="X-IPS-1">X IPS 1</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="tanggalAbsensi" class="form-label">Tanggal</label>
                                    <input type="date" class="form-control" id="tanggalAbsensi" name="tanggalAbsensi" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="jamPelajaran" class="form-label">Jam Pelajaran</label>
                                    <select class="form-select" id="jamPelajaran" name="jamPelajaran" required>
                                        <option value="">-- Pilih Jam --</option>
                                        <option value="1">Jam ke-1 (07:00 - 08:30)</option>
                                        <option value="2">Jam ke-2 (08:30 - 10:00)</option>
                                        <option value="3">Jam ke-3 (10:00 - 11:30)</option>
                                        <option value="4">Jam ke-4 (11:30 - 13:00)</option>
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
                                            <th colspan="4" class="text-center">Status Kehadiran</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th><span class="badge bg-success">Hadir</span></th>
                                            <th><span class="badge bg-warning text-dark">Sakit</span></th>
                                            <th><span class="badge bg-info">Izin</span></th>
                                            <th><span class="badge bg-danger">Alfa</span></th>
                                        </tr>
                                    </thead>
                                    <tbody id="absensiTableBody">
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-3">
                                                Pilih kelas terlebih dahulu
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-success" id="submitAbsensiBtn" disabled>
                                    <i class="bi bi-check-circle"></i> Simpan Absensi
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="bi bi-arrow-clockwise"></i> Reset
                                </button>
                            </div>
                        </form>

                        <script>
                        // Initialize form once sekolahAjax is available
                        function initAbsensiForm() {
                            if (typeof sekolahAjax === 'undefined') {
                                // sekolahAjax not available yet, retry after 50ms
                                setTimeout(initAbsensiForm, 50);
                                return;
                            }

                            // sekolahAjax is available, attach event listeners
                            document.getElementById('kelasAbsensi').addEventListener('change', async function() {
                                const kelas = this.value;
                                if (!kelas) {
                                    document.getElementById('absensiTableBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted py-3">Pilih kelas terlebih dahulu</td></tr>';
                                    document.getElementById('submitAbsensiBtn').disabled = true;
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
                                                    <td class="text-center"><input type="radio" name="kehadiran_${s.NIS}" value="Hadir" class="absensi-radio" data-nis="${s.NIS}"></td>
                                                    <td class="text-center"><input type="radio" name="kehadiran_${s.NIS}" value="Sakit" class="absensi-radio" data-nis="${s.NIS}"></td>
                                                    <td class="text-center"><input type="radio" name="kehadiran_${s.NIS}" value="Izin" class="absensi-radio" data-nis="${s.NIS}"></td>
                                                    <td class="text-center"><input type="radio" name="kehadiran_${s.NIS}" value="Alfa" class="absensi-radio" data-nis="${s.NIS}"></td>
                                                </tr>`;
                                            });
                                        }

                                        document.getElementById('absensiTableBody').innerHTML = html;
                                        document.getElementById('submitAbsensiBtn').disabled = false;
                                    } else {
                                        alert(data.data);
                                    }
                                } catch (e) {
                                    console.error(e);
                                    alert('Gagal memuat data siswa');
                                }
                            });

                            document.getElementById('absensiForm').addEventListener('submit', async function(e) {
                                e.preventDefault();

                                const kelas = document.getElementById('kelasAbsensi').value;
                                const tanggal = document.getElementById('tanggalAbsensi').value;

                                if (!kelas || !tanggal) {
                                    alert('Pilih kelas dan tanggal');
                                    return;
                                }

                                // Collect absensi data
                                const absensiData = {};
                                document.querySelectorAll('.absensi-radio:checked').forEach(radio => {
                                    const nis = radio.getAttribute('data-nis');
                                    const status = radio.value;
                                    absensiData[nis] = status;
                                });

                                if (Object.keys(absensiData).length === 0) {
                                    alert('Pilih status kehadiran untuk minimal satu siswa');
                                    return;
                                }

                                const formData = new FormData();
                                formData.append('action', 'simpan_absensi');
                                formData.append('nonce', sekolahAjax.nonce);
                                formData.append('kelas', kelas);
                                formData.append('tanggal', tanggal);
                                formData.append('absensi_data', JSON.stringify(absensiData));

                                try {
                                    const response = await fetch(sekolahAjax.ajaxurl, {
                                        method: 'POST',
                                        body: formData
                                    });
                                    const data = await response.json();

                                    if (data.success) {
                                        alert('✅ Absensi berhasil disimpan');
                                        this.reset();
                                        document.getElementById('absensiTableBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted py-3">Pilih kelas terlebih dahulu</td></tr>';
                                    } else {
                                        alert('❌ ' + data.data);
                                    }
                                } catch (e) {
                                    console.error(e);
                                    alert('Gagal menyimpan absensi');
                                }
                            });
                        }

                        // Start initialization when DOM is ready
                        if (document.readyState === 'loading') {
                            document.addEventListener('DOMContentLoaded', initAbsensiForm);
                        } else {
                            initAbsensiForm();
                        }
                        </script>
                    </div>
                </div>

                <!-- Riwayat Absensi -->
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Absensi</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Kelas</th>
                                        <th>Jam Pelajaran</th>
                                        <th>Hadir</th>
                                        <th>Sakit</th>
                                        <th>Alpa</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>15 Feb 2026</td>
                                        <td>X IPA 1</td>
                                        <td>Jam ke-1</td>
                                        <td>30</td>
                                        <td>1</td>
                                        <td>1</td>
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
