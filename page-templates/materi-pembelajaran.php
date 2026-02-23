<?php
/**
 * Template Name: Elearning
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
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/absensi-siswa')); ?>"><i class="bi bi-calendar-check"></i> Absensi</a></li>
                        <li class="nav-item"><a class="nav-link active" href="<?php echo esc_url(home_url('/elearning')); ?>"><i class="bi bi-book"></i> Elearning</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/tagihan-spp')); ?>"><i class="bi bi-credit-card"></i> Tagihan SPP</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/jadwal-pelajaran')); ?>"><i class="bi bi-calendar-week"></i> Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/pengumuman')); ?>"><i class="bi bi-megaphone"></i> Pengumuman</a></li>
                    </ul>
                </div>
            </nav>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Elearning</h1>
                    <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                </div>
                
                <!-- Fitur Utama Elearning -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 10px;">📚</div>
                                <h5 class="card-title">Materi</h5>
                                <p class="card-text small text-muted mb-2">Video, dokumen, buku, tautan eksternal</p>
                                <small class="text-secondary">Menyediakan konten belajar yang kaya dan terstruktur</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 10px;">📝</div>
                                <h5 class="card-title">Evaluasi</h5>
                                <p class="card-text small text-muted mb-2">Kuis, tugas, penilaian antar teman</p>
                                <small class="text-secondary">Mengukur pemahaman dan memberi umpan balik yang efektif</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 10px;">💬</div>
                                <h5 class="card-title">Kolaborasi</h5>
                                <p class="card-text small text-muted mb-2">Forum, chat, kelas virtual</p>
                                <small class="text-secondary">Memfasilitasi diskusi dan kerja sama tim</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 10px;">⚙️</div>
                                <h5 class="card-title">Manajemen</h5>
                                <p class="card-text small text-muted mb-2">Pelacakan progres, kalender, laporan</p>
                                <small class="text-secondary">Membantu pengelolaan kelas dan pemantauan siswa</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Pilih Mata Pelajaran</label>
                                <select class="form-select" id="filterMapel">
                                    <option value="">Semua Mata Pelajaran</option>
                                    <option value="Matematika">Matematika</option>
                                    <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                    <option value="Bahasa Inggris">Bahasa Inggris</option>
                                    <option value="IPA">Ilmu Pengetahuan Alam</option>
                                    <option value="IPS">Ilmu Pengetahuan Sosial</option>
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button class="btn btn-primary w-100" id="filterMateriBtn"><i class="bi bi-search"></i> Cari Materi</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4" id="materiContainer">
                    <div class="col-12">
                        <div class="alert alert-info" role="alert">
                            <i class="bi bi-hourglass-split"></i> Memuat elearning...
                        </div>
                    </div>
                </div>

                <script>
                // Wait for sekolahAjax before loading data
                function initMateriSiswa() {
                    if (typeof sekolahAjax === 'undefined') {
                        setTimeout(initMateriSiswa, 50);
                        return;
                    }

                    function getFileIcon(fileType) {
                        const icons = {
                            'pdf': 'bi-file-pdf text-danger',
                            'doc': 'bi-file-word text-primary',
                            'docx': 'bi-file-word text-primary',
                            'xls': 'bi-file-earmark-spreadsheet text-success',
                            'xlsx': 'bi-file-earmark-spreadsheet text-success',
                            'ppt': 'bi-file-powerpoint text-warning',
                            'pptx': 'bi-file-powerpoint text-warning',
                            'zip': 'bi-file-zip text-success',
                            'video': 'bi-play-circle text-danger'
                        };
                        return icons[fileType] || 'bi-file text-secondary';
                    }

                    function getHeaderColor(fileType) {
                        const colors = {
                            'pdf': 'bg-danger',
                            'doc': 'bg-primary',
                            'docx': 'bg-primary',
                            'xls': 'bg-success',
                            'xlsx': 'bg-success',
                            'ppt': 'bg-warning text-dark',
                            'pptx': 'bg-warning text-dark',
                            'zip': 'bg-success',
                            'video': 'bg-danger'
                        };
                        return colors[fileType] || 'bg-secondary';
                    }

                    function formatFileSize(bytes) {
                        if (bytes === 0) return '0 B';
                        const k = 1024;
                        const sizes = ['B', 'KB', 'MB'];
                        const i = Math.floor(Math.log(bytes) / Math.log(k));
                        return (bytes / Math.pow(k, i)).toFixed(1) + ' ' + sizes[i];
                    }

                    function loadMateri(mapel = '') {
                        fetch(sekolahAjax.ajaxurl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: new URLSearchParams({
                                action: 'load_materi_student',
                                nonce: sekolahAjax.nonce,
                                mapel: mapel
                            })
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                const materi = data.data.materi;
                                let html = '';

                                if (materi.length === 0) {
                                    html = '<div class="col-12"><div class="alert alert-info">Belum ada elearning</div></div>';
                                } else {
                                    materi.forEach(m => {
                                        if (mapel === '' || m.mata_pelajaran === mapel) {
                                            const tglUpload = new Date(m.tanggal_upload).toLocaleDateString('id-ID');
                                            const fileExt = m.file_type?.toLowerCase() || 'file';
                                            const headerClass = getHeaderColor(fileExt);
                                            const icon = getFileIcon(fileExt);
                                            const fileSize = m.file_size ? formatFileSize(m.file_size) : 'N/A';

                                            html += `<div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-header ${headerClass} text-white">
                                                        <h6 class="mb-0"><i class="bi ${icon}"></i> ${m.judul}</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <p class="text-muted">${m.mata_pelajaran}</p>
                                                        <p>${m.deskripsi || 'Elearning content'}</p>
                                                        <small class="text-muted">Diupload: ${tglUpload} (${fileSize})</small>
                                                    </div>
                                                    <div class="card-footer">
                                                        ${m.file_path ? `<a href="${m.file_path}" target="_blank" class="btn btn-sm btn-primary"><i class="bi bi-download"></i> Download</a>` : ''}
                                                    </div>
                                                </div>
                                            </div>`;
                                        }
                                    });

                                    if (html === '') {
                                        html = '<div class="col-12"><div class="alert alert-info">Tidak ada materi untuk mata pelajaran ini</div></div>';
                                    }
                                }

                                document.getElementById('materiContainer').innerHTML = html;
                            } else {
                                alert(data.data);
                            }
                        })
                        .catch(e => {
                            console.error(e);
                            document.getElementById('materiContainer').innerHTML = '<div class="col-12"><div class="alert alert-danger">Gagal memuat materi</div></div>';
                        });
                    }

                    document.getElementById('filterMateriBtn')?.addEventListener('click', function() {
                        const mapel = document.getElementById('filterMapel').value;
                        loadMateri(mapel);
                    });

                    // Load on page load
                    loadMateri('');
                }

                // Start when DOM is ready
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initMateriSiswa);
                } else {
                    initMateriSiswa();
                }
                </script>
            </main>
        </div>
    </div>
</div>

<?php get_footer(); ?>
