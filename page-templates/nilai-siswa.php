<?php
/**
 * Template Name: Nilai Siswa
 * Template Post Type: page
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

// Redirect if not logged in or not a student
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

$current_user = wp_get_current_user();
if (!in_array('siswa', $current_user->roles) && !in_array('administrator', $current_user->roles)) {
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
                            <a class="nav-link" href="<?php echo esc_url(home_url('/portal-siswa')); ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo esc_url(home_url('/nilai-siswa')); ?>">
                                <i class="bi bi-journal-text"></i> Nilai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/absensi-siswa')); ?>">
                                <i class="bi bi-calendar-check"></i> Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/elearning')); ?>">
                                <i class="bi bi-book"></i> Elearning
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/tagihan-spp')); ?>">
                                <i class="bi bi-credit-card"></i> Tagihan SPP
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/jadwal-pelajaran')); ?>">
                                <i class="bi bi-calendar-week"></i> Jadwal
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/pengumuman')); ?>">
                                <i class="bi bi-megaphone"></i> Pengumuman
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Daftar Nilai</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                    </div>
                </div>
                
                <!-- Filter Nilai -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Pilih Semester</label>
                                <select class="form-select" id="filterSemester">
                                    <option value="">Semester 1</option>
                                    <option value="2">Semester 2</option>
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button class="btn btn-primary w-100" id="filterNilaiBtn">
                                    <i class="bi bi-search"></i> Lihat Nilai
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Nilai -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-journal-text"></i> Nilai Semester <span id="semesterDisplay">1</span> - Tahun Ajaran 2025/2026</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Tugas</th>
                                        <th>UH</th>
                                        <th>UTS</th>
                                        <th>UAS</th>
                                        <th>Nilai Akhir</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody id="nilaiTableBody">
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="bi bi-hourglass-split"></i> Memuat data nilai...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Rangkuman Nilai -->
                        <div class="row g-3 mt-4" id="nilaiSummary">
                            <div class="col-md-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body text-center">
                                        <h5>Rata-rata</h5>
                                        <h2 class="text-primary" id="rataRata">0</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body text-center">
                                        <h5>Nilai Tertinggi</h5>
                                        <h2 class="text-success" id="nilaiTertinggi">0</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body text-center">
                                        <h5>Nilai Terendah</h5>
                                        <h2 class="text-warning" id="nilaiTerendah">0</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body text-center">
                                        <h5>Jumlah Mata Pelajaran</h5>
                                        <h2 class="text-info" id="jumlahMapel">0</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                // Wait for sekolahAjax before loading data
                function initNilaiSiswa() {
                    if (typeof sekolahAjax === 'undefined') {
                        setTimeout(initNilaiSiswa, 50);
                        return;
                    }

                    function getGrade(nilai) {
                        if (nilai >= 85) return 'A';
                        if (nilai >= 75) return 'B';
                        if (nilai >= 65) return 'C';
                        return 'D';
                    }

                    function getBadgeColor(grade) {
                        const colors = { 'A': 'bg-success', 'B': 'bg-info', 'C': 'bg-warning', 'D': 'bg-danger' };
                        return colors[grade] || 'bg-secondary';
                    }

                    function loadNilai(semester = 1) {
                        fetch(sekolahAjax.ajaxurl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: new URLSearchParams({
                                action: 'load_nilai_student',
                                nonce: sekolahAjax.nonce,
                                semester: semester
                            })
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                const nilai = data.data.nilai;
                                let html = '';
                                let no = 1;
                                let total = 0;
                                let max = 0, min = 100;

                                if (nilai.length === 0) {
                                    html = '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada nilai</td></tr>';
                                } else {
                                    nilai.forEach(n => {
                                        const akhir = n.nilai_akhir || 0;
                                        const grade = getGrade(akhir);
                                        total += akhir;
                                        max = Math.max(max, akhir);
                                        min = Math.min(min, akhir);

                                        html += `<tr>
                                            <td>${no++}</td>
                                            <td>${n.mata_pelajaran}</td>
                                            <td>${n.nilai_tugas || '-'}</td>
                                            <td>${n.nilai_harian || '-'}</td>
                                            <td>${n.nilai_uts || '-'}</td>
                                            <td>${n.nilai_uas || '-'}</td>
                                            <td><strong>${akhir}</strong></td>
                                            <td><span class="badge ${getBadgeColor(grade)}">${grade}</span></td>
                                        </tr>`;
                                    });

                                    const rata = (total / nilai.length).toFixed(2);
                                    document.getElementById('rataRata').textContent = rata;
                                    document.getElementById('nilaiTertinggi').textContent = max;
                                    document.getElementById('nilaiTerendah').textContent = min;
                                }

                                document.getElementById('nilaiTableBody').innerHTML = html;
                                document.getElementById('jumlahMapel').textContent = nilai.length;
                                document.getElementById('semesterDisplay').textContent = semester;
                            } else {
                                alert(data.data);
                            }
                        })
                        .catch(e => {
                            console.error(e);
                            document.getElementById('nilaiTableBody').innerHTML = '<tr><td colspan="8" class="text-center text-danger">Gagal memuat data</td></tr>';
                        });
                    }

                    document.getElementById('filterNilaiBtn')?.addEventListener('click', function() {
                        const semester = document.getElementById('filterSemester').value || 1;
                        loadNilai(semester);
                    });

                    // Load on page load
                    loadNilai(1);
                }

                // Start when DOM is ready
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initNilaiSiswa);
                } else {
                    initNilaiSiswa();
                }
                </script>
            </main>
        </div>
    </div>
</div>

<?php get_footer(); ?>
