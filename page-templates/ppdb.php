<?php
/**
 * Template Name: PPDB Online
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();

// Get PPDB settings
$ppdb_status = get_theme_mod('sekolah_ppdb_status', 'tutup');
$ppdb_start = get_theme_mod('sekolah_ppdb_start');
$ppdb_end = get_theme_mod('sekolah_ppdb_end');

// Format dates
$start_formatted = $ppdb_start ? sekolah_format_date($ppdb_start) : '-';
$end_formatted = $ppdb_end ? sekolah_format_date($ppdb_end) : '-';

// Calculate days remaining
$days_remaining = 0;
if ($ppdb_end) {
    $end_timestamp = strtotime($ppdb_end);
    $today = strtotime(date('Y-m-d'));
    $days_remaining = ceil(($end_timestamp - $today) / (60 * 60 * 24));
}
?>

<!-- PPDB Hero -->
<section class="ppdb-hero">
    <div class="container">
        <span class="ppdb-status <?php echo esc_attr($ppdb_status); ?>">
            <i class="bi bi-<?php echo $ppdb_status === 'buka' ? 'check-circle' : 'x-circle'; ?>"></i>
            PPDB <?php echo $ppdb_status === 'buka' ? 'Dibuka' : 'Ditutup'; ?>
        </span>
        <h1>Penerimaan Peserta Didik Baru</h1>
        <p class="lead"><?php bloginfo('name'); ?> Tahun Ajaran <?php echo date('Y'); ?>/<?php echo date('Y') + 1; ?></p>
        
        <?php if ($ppdb_status === 'buka' && $days_remaining > 0): ?>
            <div class="alert alert-light d-inline-block mt-3">
                <i class="bi bi-clock"></i> Sisa waktu pendaftaran: <strong><?php echo $days_remaining; ?> hari</strong>
            </div>
        <?php endif; ?>
        
        <!-- Timeline -->
        <div class="ppdb-timeline">
            <div class="ppdb-timeline-item">
                <div class="ppdb-timeline-date">
                    <span><?php echo esc_html($start_formatted); ?></span>
                    <small>Pendaftaran Dibuka</small>
                </div>
            </div>
            <div class="ppdb-timeline-item">
                <div class="ppdb-timeline-date">
                    <span><?php echo esc_html($end_formatted); ?></span>
                    <small>Pendaftaran Ditutup</small>
                </div>
            </div>
            <div class="ppdb-timeline-item">
                <div class="ppdb-timeline-date">
                    <span>Pengumuman</span>
                    <small>Hasil Seleksi</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PPDB Content -->
<section class="ppdb-form-section">
    <div class="container">
        <div class="row">
            <!-- Form Pendaftaran -->
            <div class="col-lg-8">
                <?php if ($ppdb_status === 'buka'): ?>
                    <div class="ppdb-form-card" data-aos="fade-up">
                        <h3><i class="bi bi-file-earmark-text"></i> Formulir Pendaftaran</h3>
                        
                        <!-- Step Indicator -->
                        <div class="step-indicator">
                            <div class="step-item active" data-step="1">
                                <div class="step-number">1</div>
                            </div>
                            <div class="step-line"></div>
                            <div class="step-item" data-step="2">
                                <div class="step-number">2</div>
                            </div>
                            <div class="step-line"></div>
                            <div class="step-item" data-step="3">
                                <div class="step-number">3</div>
                            </div>
                        </div>
                        
                        <form id="ppdbForm" method="post" enctype="multipart/form-data">
                            <?php wp_nonce_field('sekolah_ppdb_nonce', 'ppdb_nonce'); ?>
                            
                            <!-- Step 1: Data Pribadi -->
                            <div class="form-step active" id="step1">
                                <h5 class="mb-4">Data Pribadi Siswa</h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nama_lengkap" class="form-label">Nama Lengkap *</label>
                                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nisn" class="form-label">NISN *</label>
                                        <input type="text" class="form-control" id="nisn" name="nisn" maxlength="10" required>
                                        <small class="text-muted">Nomor Induk Siswa Nasional (10 digit)</small>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nik" class="form-label">NIK *</label>
                                        <input type="text" class="form-control" id="nik" name="nik" maxlength="16" required>
                                        <small class="text-muted">Nomor Induk Kependudukan (16 digit)</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin *</label>
                                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                            <option value="">Pilih</option>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="tempat_lahir" class="form-label">Tempat Lahir *</label>
                                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir *</label>
                                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat Lengkap *</label>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                                </div>
                                
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                                        Selanjutnya <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Step 2: Data Orang Tua -->
                            <div class="form-step" id="step2">
                                <h5 class="mb-4">Data Orang Tua/Wali</h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nama_ayah" class="form-label">Nama Ayah *</label>
                                        <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nama_ibu" class="form-label">Nama Ibu *</label>
                                        <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="telepon_ortu" class="form-label">No. Telepon Orang Tua *</label>
                                        <input type="tel" class="form-control" id="telepon_ortu" name="telepon_ortu" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email_ortu" class="form-label">Email Orang Tua</label>
                                        <input type="email" class="form-control" id="email_ortu" name="email_ortu">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="alamat_ortu" class="form-label">Alamat Orang Tua (jika berbeda)</label>
                                    <textarea class="form-control" id="alamat_ortu" name="alamat_ortu" rows="2"></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                                        <input type="text" class="form-control" id="pekerjaan_ayah" name="pekerjaan_ayah">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                                        <input type="text" class="form-control" id="pekerjaan_ibu" name="pekerjaan_ibu">
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary" onclick="prevStep(1)">
                                        <i class="bi bi-arrow-left"></i> Sebelumnya
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                                        Selanjutnya <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Step 3: Data Sekolah & Dokumen -->
                            <div class="form-step" id="step3">
                                <h5 class="mb-4">Data Asal Sekolah & Dokumen</h5>
                                
                                <div class="mb-3">
                                    <label for="asal_sekolah" class="form-label">Asal Sekolah *</label>
                                    <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" required>
                                    <small class="text-muted">Nama SD/MI asal</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="jalur_pendaftaran" class="form-label">Jalur Pendaftaran *</label>
                                        <select class="form-select" id="jalur_pendaftaran" name="jalur_pendaftaran" required>
                                            <option value="">Pilih Jalur</option>
                                            <option value="zona">Zona</option>
                                            <option value="pindahan">Pindahan</option>
                                            <option value="pindahan_antar_kab">Pindahan Antar Kab/Kota</option>
                                            <option value="prestasi">Prestasi Akademik</option>
                                            <option value="prestasi_non_akademik">Prestasi Non Akademik</option>
                                            <option value="anak_tnmd">Anak TNMD</option>
                                            <option value="anak_guru">Anak Guru</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nilai_un" class="form-label">Nilai Rata-rata UN</label>
                                        <input type="number" class="form-control" id="nilai_un" name="nilai_un" step="0.01" min="0" max="100">
                                    </div>
                                </div>
                                
                                <hr class="my-4">
                                <h6 class="mb-3">Upload Dokumen (PDF/JPG/PNG, max 2MB)</h6>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="file_kk" class="form-label">Kartu Keluarga *</label>
                                        <input type="file" class="form-control" id="file_kk" name="file_kk" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="file_akte" class="form-label">Akta Kelahiran *</label>
                                        <input type="file" class="form-control" id="file_akte" name="file_akte" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="file_ijazah" class="form-label">Ijazah/SKL *</label>
                                        <input type="file" class="form-control" id="file_ijazah" name="file_ijazah" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="file_foto" class="form-label">Pas Foto 3x4 *</label>
                                        <input type="file" class="form-control" id="file_foto" name="file_foto" accept=".jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="setuju" name="setuju" required>
                                        <label class="form-check-label" for="setuju">
                                            Saya menyatakan bahwa data yang saya isi adalah benar dan dapat dipertanggungjawabkan. 
                                            Apabila di kemudian hari ditemukan data yang tidak benar, saya bersedia menerima sanksi 
                                            pembatalan pendaftaran.
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary" onclick="prevStep(2)">
                                        <i class="bi bi-arrow-left"></i> Sebelumnya
                                    </button>
                                    <button type="submit" class="btn btn-success" id="submitPpdb">
                                        <i class="bi bi-check-circle"></i> Kirim Pendaftaran
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning" data-aos="fade-up">
                        <h4 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> PPDB Ditutup</h4>
                        <p>Mohon maaf, pendaftaran peserta didik baru saat ini sedang ditutup. </p>
                        <hr>
                        <p class="mb-0">Silakan hubungi kami untuk informasi lebih lanjut tentang jadwal PPDB berikutnya.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar Info -->
            <div class="col-lg-4">
                <div class="card mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi PPDB</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3">
                                <strong><i class="bi bi-calendar-check text-primary"></i> Jadwal:</strong><br>
                                <?php echo esc_html($start_formatted); ?> - <?php echo esc_html($end_formatted); ?>
                            </li>
                            <li class="mb-3">
                                <strong><i class="bi bi-telephone text-primary"></i> Kontak:</strong><br>
                                <?php echo esc_html(get_theme_mod('sekolah_telepon', '(021) 1234-5678')); ?>
                            </li>
                            <li class="mb-3">
                                <strong><i class="bi bi-envelope text-primary"></i> Email:</strong><br>
                                <?php echo esc_html(get_theme_mod('sekolah_email', 'ppdb@sekolah.sch.id')); ?>
                            </li>
                            <li>
                                <strong><i class="bi bi-whatsapp text-primary"></i> WhatsApp:</strong><br>
                                <?php echo esc_html(get_theme_mod('sekolah_whatsapp', '0812-3456-7890')); ?>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="card mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-list-check"></i> Persyaratan</h5>
                    </div>
                    <div class="card-body">
                        <ol class="mb-0">
                            <li>Lulusan SD/MI/sederajat</li>
                            <li>Usia maksimal 15 tahun</li>
                            <li>Nilai rapor minimal 7.0</li>
                            <li>Sehat jasmani dan rohani</li>
                            <li>Berkelakuan baik</li>
                        </ol>
                    </div>
                </div>
                
                <div class="card" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Dokumen Required</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li><i class="bi bi-check-circle-fill text-success"></i> Kartu Keluarga</li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> Akta Kelahiran</li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> Ijazah/SKL</li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> Pas Foto 3x4</li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> Nilai Rapor</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Cek Status Pendaftaran -->
                <div class="card mt-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-search"></i> Cek Status Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <form id="cekStatusForm">
                            <div class="mb-3">
                                <label for="cek_nisn" class="form-label">Masukkan NISN</label>
                                <input type="text" class="form-control" id="cek_nisn" name="cek_nisn" maxlength="10" placeholder="10 digit NISN">
                            </div>
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-search"></i> Cek Status
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Alur PPDB -->
<section class="section section-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Alur Pendaftaran PPDB</h2>
            <p class="section-subtitle">Ikuti langkah-langkah berikut untuk mendaftar</p>
        </div>
        
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="0">
                <div class="text-center">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-laptop fs-2"></i>
                    </div>
                    <h5>1. Daftar Online</h5>
                    <p class="text-muted">Isi formulir pendaftaran online dengan data yang benar</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-upload fs-2"></i>
                    </div>
                    <h5>2. Upload Dokumen</h5>
                    <p class="text-muted">Upload dokumen persyaratan dalam format PDF/JPG</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-check-circle fs-2"></i>
                    </div>
                    <h5>3. Verifikasi</h5>
                    <p class="text-muted">Tim kami akan memverifikasi data dan dokumen Anda</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-trophy fs-2"></i>
                    </div>
                    <h5>4. Pengumuman</h5>
                    <p class="text-muted">Cek hasil seleksi melalui website atau email</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Multi-step form navigation
function nextStep(step) {
    // Validate current step
    const currentStep = document.querySelector('.form-step.active');
    const inputs = currentStep.querySelectorAll('input[required], select[required], textarea[required]');
    let valid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            valid = false;
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    if (!valid) {
        Swal.fire({
            icon: 'error',
            title: 'Data Belum Lengkap',
            text: 'Mohon lengkapi semua field yang wajib diisi',
        });
        return;
    }
    
    // Hide all steps
    document.querySelectorAll('.form-step').forEach(s => s.classList.remove('active'));
    
    // Show target step
    document.getElementById('step' + step).classList.add('active');
    
    // Update step indicator
    document.querySelectorAll('.step-item').forEach((item, index) => {
        if (index + 1 < step) {
            item.classList.add('completed');
            item.classList.remove('active');
        } else if (index + 1 === step) {
            item.classList.add('active');
            item.classList.remove('completed');
        } else {
            item.classList.remove('active', 'completed');
        }
    });
}

function prevStep(step) {
    document.querySelectorAll('.form-step').forEach(s => s.classList.remove('active'));
    document.getElementById('step' + step).classList.add('active');
    
    document.querySelectorAll('.step-item').forEach((item, index) => {
        if (index + 1 < step) {
            item.classList.add('completed');
            item.classList.remove('active');
        } else if (index + 1 === step) {
            item.classList.add('active');
            item.classList.remove('completed');
        } else {
            item.classList.remove('active', 'completed');
        }
    });
}

// Form submission (only attach if the form exists on the page)
var ppdbFormEl = document.getElementById('ppdbForm');
if (ppdbFormEl) {
    ppdbFormEl.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        formData.append('action', 'sekolah_ppdb_register');
        // Append nonce for server-side verification
        if (typeof sekolah_ajax !== 'undefined' && sekolah_ajax.nonce) {
            formData.append('nonce', sekolah_ajax.nonce);
        }

        // Show loading
        Swal.fire({
            title: 'Mengirim...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch(sekolah_ajax.ajax_url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Pendaftaran Berhasil!',
                    html: `
                        <p>${data.data.message}</p>
                        <p class="fw-bold">Nomor Pendaftaran: ${data.data.no_pendaftaran}</p>
                        <p class="text-muted">Simpan nomor pendaftaran ini untuk cek status</p>
                    `,
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.data || 'Terjadi kesalahan. Silakan coba lagi.',
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan. Silakan coba lagi.',
            });
        });
    });
}

// Check status form - redirect to dedicated status page
document.getElementById('cekStatusForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const nisn = document.getElementById('cek_nisn').value;
    
    if (!nisn.trim()) {
        Swal.fire({
            icon: 'warning',
            title: 'NISN Diperlukan',
            text: 'Silakan masukkan NISN terlebih dahulu',
        });
        return;
    }
    
    // Redirect to dedicated status-check page with NISN parameter
    const statusPageUrl = new URL('<?php echo esc_url(get_site_url()); ?>/ppdb-status-check');
    statusPageUrl.searchParams.set('nisn', nisn);
    window.location.href = statusPageUrl.toString();
});
</script>

<?php
get_footer();
