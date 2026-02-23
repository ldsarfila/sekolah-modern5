<?php
/**
 * Template Name: Jadwal Pelajaran
 * Template Post Type: page
 */

// Check if this is the public version or student portal version
$is_student_portal = is_user_logged_in() && in_array('siswa', wp_get_current_user()->roles);

if ($is_student_portal && is_user_logged_in()) {
    // Render student portal version (existing code)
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
                            <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/absensi-siswa')); ?>"><i class="bi bi-calendar-check"></i> Absensi</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/elearning')); ?>"><i class="bi bi-book"></i> Elearning</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/tagihan-spp')); ?>"><i class="bi bi-credit-card"></i> Tagihan SPP</a></li>
                            <li class="nav-item"><a class="nav-link active" href="<?php echo esc_url(home_url('/jadwal-pelajaran')); ?>"><i class="bi bi-calendar-week"></i> Jadwal</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/pengumuman')); ?>"><i class="bi bi-megaphone"></i> Pengumuman</a></li>
                        </ul>
                    </div>
                </nav>
                
                <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Jadwal Pelajaran Saya</h1>
                    <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-calendar-week"></i> Jadwal Kelas <span id="kelasDisplay">-</span> - Minggu Ini</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="jadwalContainer">
                            <div class="alert alert-info">
                                <i class="bi bi-hourglass-split"></i> Memuat jadwal pelajaran...
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                // Wait for sekolahAjax before loading data
                function initJadwalSiswa() {
                    if (typeof sekolahAjax === 'undefined') {
                        setTimeout(initJadwalSiswa, 50);
                        return;
                    }

                    async function loadJadwalSiswa() {
                        // Get student class first
                        const formData = new FormData();
                        formData.append('action', 'load_siswa_student');
                        formData.append('nonce', sekolahAjax.nonce);

                        try {
                            const response = await fetch(sekolahAjax.ajaxurl, {
                                method: 'POST',
                                body: formData
                            });
                            const data = await response.json();

                            if (data.success) {
                                const kelas = data.data.siswa.kelas;
                                document.getElementById('kelasDisplay').textContent = kelas;

                                // Get jadwal for this class
                                const jadwalForm = new FormData();
                                jadwalForm.append('action', 'load_jadwal_siswa');
                                jadwalForm.append('nonce', sekolahAjax.nonce);
                                jadwalForm.append('kelas', kelas);

                                const jadwalResp = await fetch(sekolahAjax.ajaxurl, {
                                    method: 'POST',
                                    body: jadwalForm
                                });
                                const jadwalData = await jadwalResp.json();

                                if (jadwalData.success) {
                                    const jadwal = jadwalData.data.jadwal;
                                    displayJadwal(jadwal);
                                } else {
                                    alert(jadwalData.data);
                                }
                            } else {
                                alert(data.data);
                            }
                        } catch (e) {
                            console.error(e);
                            document.getElementById('jadwalContainer').innerHTML = '<div class="alert alert-danger">Gagal memuat jadwal</div>';
                        }
                    }

                    function displayJadwal(jadwalList) {
                        // Group jadwal by hari and jam
                        const schedule = {};
                        const hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                        const jamList = new Set();

                        jadwalList.forEach(j => {
                            if (!schedule[j.hari]) {
                                schedule[j.hari] = {};
                            }
                            // Get jam from post meta
                            const jamMulai = j.jam_mulai || '-';
                            const jamSelesai = j.jam_selesai || '-';
                            const jamKey = `${jamMulai} - ${jamSelesai}`;
                            jamList.add(jamKey);
                            schedule[j.hari][jamKey] = j;
                        });

                        const sortedJam = Array.from(jamList).sort();

                        // Build table
                        let html = '<table class="table table-striped table-bordered"><thead class="table-light"><tr><th>Jam</th>';
                        hari.forEach(h => {
                            html += `<th>${h}</th>`;
                        });
                        html += '</tr></thead><tbody>';

                        sortedJam.forEach(jam => {
                            html += `<tr><td><strong>${jam}</strong></td>`;
                            hari.forEach(h => {
                                if (schedule[h] && schedule[h][jam]) {
                                    const j = schedule[h][jam];
                                    html += `<td>
                                        <div class="jadwal-item">
                                            <strong>${j.mata_pelajaran || '-'}</strong><br>
                                            <small class="text-muted">Ruang: ${j.ruang || '-'}</small><br>
                                            <small class="text-muted">Guru: ${j.guru_nama || '-'}</small>
                                        </div>
                                    </td>`;
                                } else {
                                    html += `<td><em class="text-muted">-</em></td>`;
                                }
                            });
                            html += '</tr>';
                        });

                        html += '</tbody></table>';

                        if (jadwalList.length === 0) {
                            html = '<div class="alert alert-info">Belum ada jadwal untuk kelas Anda</div>';
                        }

                        document.getElementById('jadwalContainer').innerHTML = html;
                    }

                    // Load on page load
                    loadJadwalSiswa();
                }

                // Start when DOM is ready
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initJadwalSiswa);
                } else {
                    initJadwalSiswa();
                }
                </script>
            </main>
        </div>
    </div>
</div>

<?php 
    get_footer(); 
} else {
    // Public version - accessible to everyone
    get_header();
    
    // Get all classes taxonomy terms
    $kelas_terms = get_terms(array(
        'taxonomy' => 'kelas',
        'hide_empty' => false,
    ));
    
    // Get all jadwal posts
    $args = array(
        'post_type' => 'jadwal',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC',
    );
    
    $jadwal_query = new WP_Query($args);
    $jadwal_posts = $jadwal_query->posts;
    
    // Prepare schedule data
    $schedule_data = array();
    $hari_list = array('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
    $jam_list = array();
    
    foreach ($jadwal_posts as $post) {
        $post_id = $post->ID;
        
        // Get post meta
        $hari = get_post_meta($post_id, '_jadwal_hari', true);
        $jam_mulai = get_post_meta($post_id, '_jadwal_jam_mulai', true);
        $jam_selesai = get_post_meta($post_id, '_jadwal_jam_selesai', true);
        $ruang = get_post_meta($post_id, '_jadwal_ruang', true);
        $mata_pelajaran = get_post_meta($post_id, '_jadwal_mata_pelajaran', true);
        $guru_id = get_post_meta($post_id, '_jadwal_guru_id', true);
        
        // Get kelas from taxonomy
        $kelas_terms = wp_get_post_terms($post_id, 'kelas', array('fields' => 'names'));
        $kelas = !empty($kelas_terms) ? $kelas_terms[0] : '';
        
        // Get guru name if available
        $guru_nama = '';
        if ($guru_id) {
            $guru_post = get_post($guru_id);
            $guru_nama = $guru_post ? $guru_post->post_title : '';
        }
        
        if ($hari && $jam_mulai && $jam_selesai && $kelas) {
            $jam_key = $jam_mulai . '-' . $jam_selesai;
            $jam_display = date('H:i', strtotime($jam_mulai)) . ' - ' . date('H:i', strtotime($jam_selesai));
            
            if (!isset($schedule_data[$hari])) {
                $schedule_data[$hari] = array();
            }
            
            $schedule_data[$hari][] = array(
                'jam_key' => $jam_key,
                'jam_display' => $jam_display,
                'jam_mulai' => $jam_mulai,
                'jam_selesai' => $jam_selesai,
                'kelas' => $kelas,
                'mata_pelajaran' => $mata_pelajaran ?: $post->post_title,
                'ruang' => $ruang,
                'guru_nama' => $guru_nama,
                'post_id' => $post_id
            );
            
            $jam_list[$jam_key] = $jam_display;
        }
    }
    
    // Sort jam list by time
    uksort($jam_list, function($a, $b) {
        $time_a = strtotime(explode('-', $a)[0]);
        $time_b = strtotime(explode('-', $b)[0]);
        return $time_a - $time_b;
    });
    ?>

    <section class="page-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 60px 0;">
        <div class="container">
            <h1 class="mb-2">Jadwal Pelajaran</h1>
            <p class="lead mb-0">Jadwal pembelajaran yang terstruktur dan efektif untuk semua kelas</p>
        </div>
    </section>

    <section class="section py-5">
        <div class="container">
            <!-- Penjelasan -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-light border-primary border-3">
                        <h6 class="mb-2"><i class="bi bi-clock"></i> Informasi Jadwal</h6>
                        <ul class="small mb-0 ps-3">
                            <li>Jadwal pembelajaran dimulai Senin - Jumat (Sabtu untuk kegiatan khusus)</li>
                            <li>Setiap jam pelajaran terdiri dari 45 menit dengan istirahat 15 menit</li>
                            <li>Jadwal dapat berubah sesuai kebutuhan akademik</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Filter Kelas -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="filter_kelas" class="form-label fw-bold">Pilih Kelas:</label>
                        <select id="filter_kelas" class="form-select">
                            <option value="">-- Semua Kelas --</option>
                            <?php foreach ($kelas_terms as $term): ?>
                                <option value="<?php echo esc_attr($term->name); ?>">
                                    Kelas <?php echo esc_html($term->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tabel Jadwal -->
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="jadwal-table">
                            <thead class="table-primary">
                                <tr>
                                    <th width="12%">Jam</th>
                                    <th width="14%">Senin</th>
                                    <th width="14%">Selasa</th>
                                    <th width="14%">Rabu</th>
                                    <th width="14%">Kamis</th>
                                    <th width="14%">Jumat</th>
                                    <th width="14%">Sabtu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($jam_list)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-5">
                                            <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
                                            Belum ada jadwal pelajaran yang tersedia.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($jam_list as $jam_key => $jam_display): ?>
                                        <tr data-jam="<?php echo esc_attr($jam_key); ?>">
                                            <td class="fw-bold"><?php echo esc_html($jam_display); ?></td>
                                            <?php foreach ($hari_list as $hari): ?>
                                                <td class="jadwal-cell" data-hari="<?php echo esc_attr($hari); ?>">
                                                    <?php
                                                    $found = false;
                                                    if (isset($schedule_data[$hari])) {
                                                        foreach ($schedule_data[$hari] as $item) {
                                                            if ($item['jam_key'] === $jam_key) {
                                                                $found = true;
                                                                ?>
                                                                <div class="jadwal-item" data-kelas="<?php echo esc_attr($item['kelas']); ?>">
                                                                    <strong><?php echo esc_html($item['kelas']); ?></strong><br>
                                                                    <?php echo esc_html($item['mata_pelajaran']); ?><br>
                                                                    <?php if ($item['ruang']): ?>
                                                                        <small class="text-muted">Ruang: <?php echo esc_html($item['ruang']); ?></small><br>
                                                                    <?php endif; ?>
                                                                    <?php if ($item['guru_nama']): ?>
                                                                        <small class="text-muted">Guru: <?php echo esc_html($item['guru_nama']); ?></small>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <?php
                                                            }
                                                        }
                                                    }
                                                    if (!$found) {
                                                        echo '<span class="text-muted">-</span>';
                                                    }
                                                    ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Legenda -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="bi bi-list-check"></i> Keterangan:</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <small><i class="bi bi-building text-primary"></i> <strong>Ruang</strong> = Lokasi pembelajaran</small>
                                </div>
                                <div class="col-md-4">
                                    <small><i class="bi bi-person text-success"></i> <strong>Guru</strong> = Pengajar mata pelajaran</small>
                                </div>
                                <div class="col-md-4">
                                    <small><i class="bi bi-calendar-week text-info"></i> <strong>Hari</strong> = Jadwal mingguan reguler</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
    .jadwal-item {
        background-color: #f8f9fa;
        border-left: 4px solid #0056b3;
        border-radius: 4px;
        padding: 8px;
        margin: 4px 0;
        font-size: 0.9rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .jadwal-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        background-color: #ffffff;
    }
    .jadwal-item strong {
        color: #0056b3;
        font-size: 0.95rem;
    }
    .table thead th {
        background-color: #0056b3;
        color: white;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
    }
    .table td {
        vertical-align: top;
        min-width: 160px;
        padding: 8px;
    }
    .table-bordered {
        border: 2px solid #dee2e6;
    }
    .fw-bold {
        color: #0056b3;
        white-space: nowrap;
        background-color: #f0f7ff;
    }
    #filter_kelas {
        max-width: 300px;
        border: 2px solid #0056b3;
        border-radius: 8px;
        padding: 8px 15px;
        font-weight: 500;
    }
    #filter_kelas:focus {
        box-shadow: 0 0 0 0.25rem rgba(0,86,179,0.25);
        border-color: #0056b3;
    }
    .page-header {
        margin-bottom: 30px;
    }
    .section {
        padding: 40px 0;
    }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterSelect = document.getElementById('filter_kelas');
        
        filterSelect.addEventListener('change', function() {
            const selectedKelas = this.value;
            const items = document.querySelectorAll('.jadwal-item');
            const cells = document.querySelectorAll('.jadwal-cell');
            const rows = document.querySelectorAll('#jadwal-table tbody tr');
            
            if (!selectedKelas) {
                // Show all
                items.forEach(item => item.style.display = 'block');
                cells.forEach(cell => {
                    cell.querySelectorAll('.jadwal-item').forEach(item => {
                        item.style.display = 'block';
                    });
                });
                rows.forEach(row => row.style.display = '');
                return;
            }
            
            // Hide all rows first
            rows.forEach(row => row.style.display = 'none');
            
            // Show rows that have matching class
            rows.forEach(row => {
                const rowItems = row.querySelectorAll('.jadwal-item');
                let hasMatchingClass = false;
                
                rowItems.forEach(item => {
                    const itemKelas = item.getAttribute('data-kelas');
                    if (itemKelas === selectedKelas) {
                        hasMatchingClass = true;
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                if (hasMatchingClass) {
                    row.style.display = '';
                }
            });
            
            // Hide empty cells
            cells.forEach(cell => {
                const visibleItems = Array.from(cell.querySelectorAll('.jadwal-item'))
                    .filter(item => item.style.display !== 'none');
                
                if (visibleItems.length === 0) {
                    const placeholder = cell.querySelector('.text-muted');
                    if (placeholder) {
                        placeholder.style.display = 'inline';
                    }
                }
            });
        });
        
        // Check URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        const kelasParam = urlParams.get('kelas');
        if (kelasParam) {
            filterSelect.value = kelasParam;
            filterSelect.dispatchEvent(new Event('change'));
        }
    });
    </script>

    <?php
    get_footer();
}
?>