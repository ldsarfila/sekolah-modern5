<?php
/**
 * Template Name: Absensi Siswa
 * Template Post Type: page
 */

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
            <nav class="col-md-3 col-lg-2 d-md-block portal-sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/portal-siswa')); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/nilai-siswa')); ?>"><i class="bi bi-journal-text"></i> Nilai</a></li>
                        <li class="nav-item"><a class="nav-link active" href="<?php echo esc_url(home_url('/absensi-siswa')); ?>"><i class="bi bi-calendar-check"></i> Absensi</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/elearning')); ?>"><i class="bi bi-book"></i> Elearning</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/tagihan-spp')); ?>"><i class="bi bi-credit-card"></i> Tagihan SPP</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/jadwal-pelajaran')); ?>"><i class="bi bi-calendar-week"></i> Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/pengumuman')); ?>"><i class="bi bi-megaphone"></i> Pengumuman</a></li>
                    </ul>
                </div>
            </nav>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Absensi Saya</h1>
                    <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                </div>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="text-success" id="countHadir">0</h4>
                                <p class="text-muted mb-0">Hadir</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="text-warning" id="countSakit">0</h4>
                                <p class="text-muted mb-0">Sakit</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="text-info" id="countIzin">0</h4>
                                <p class="text-muted mb-0">Izin</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="text-danger" id="countAlfa">0</h4>
                                <p class="text-muted mb-0">Alpa</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Pilih Bulan</label>
                                <select class="form-select" id="filterBulan">
                                    <option value="1">Januari</option>
                                    <option value="2" selected>Februari</option>
                                    <option value="3">Maret</option>
                                    <option value="4">April</option>
                                    <option value="5">Mei</option>
                                    <option value="6">Juni</option>
                                    <option value="7">Juli</option>
                                    <option value="8">Agustus</option>
                                    <option value="9">September</option>
                                    <option value="10">Oktober</option>
                                    <option value="11">November</option>
                                    <option value="12">Desember</option>
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button class="btn btn-primary w-100" id="filterAbsensiBtn">
                                    <i class="bi bi-search"></i> Lihat Absensi
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Riwayat Absensi Bulan <span id="bulanDisplay">Februari</span> 2026</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Hari</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody id="absensiTableBody">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="bi bi-hourglass-split"></i> Memuat data absensi...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <script>
                const bulanNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                const hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

                function getStatusBadge(status) {
                    const badges = {
                        'Hadir': 'bg-success',
                        'Sakit': 'bg-warning',
                        'Izin': 'bg-info',
                        'Alfa': 'bg-danger'
                    };
                    return badges[status] || 'bg-secondary';
                }

                function loadAbsensi(bulan = 2) {
                    fetch(sekolahAjax.ajaxurl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({
                            action: 'load_absensi_student',
                            nonce: sekolahAjax.nonce,
                            bulan: bulan
                        })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            const absensi = data.data.absensi;
                            const stats = data.data.stats;
                            let html = '';
                            let no = 1;

                            if (absensi.length === 0) {
                                html = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada catatan absensi</td></tr>';
                            } else {
                                absensi.forEach(a => {
                                    const date = new Date(a.tanggal);
                                    const hari = hariNames[date.getDay()];
                                    const tgl = date.toLocaleDateString('id-ID');

                                    html += `<tr>
                                        <td>${no++}</td>
                                        <td>${tgl}</td>
                                        <td>${hari}</td>
                                        <td><span class="badge ${getStatusBadge(a.status)}">${a.status}</span></td>
                                        <td>${a.keterangan || '-'}</td>
                                    </tr>`;
                                });
                            }

                            document.getElementById('absensiTableBody').innerHTML = html;
                            document.getElementById('countHadir').textContent = stats.hadir;
                            document.getElementById('countSakit').textContent = stats.sakit;
                            document.getElementById('countIzin').textContent = stats.izin;
                            document.getElementById('countAlfa').textContent = stats.alfa;
                            document.getElementById('bulanDisplay').textContent = bulanNames[bulan];
                        } else {
                            alert(data.data);
                        }
                    })
                    .catch(e => {
                        console.error(e);
                        document.getElementById('absensiTableBody').innerHTML = '<tr><td colspan="5" class="text-center text-danger">Gagal memuat data</td></tr>';
                    });
                }

                document.getElementById('filterAbsensiBtn')?.addEventListener('click', function() {
                    const bulan = document.getElementById('filterBulan').value;
                    loadAbsensi(bulan);
                });

                // Load on page load
                loadAbsensi(2);
                </script>
            </main>
        </div>
    </div>
</div>

<?php get_footer(); ?>
