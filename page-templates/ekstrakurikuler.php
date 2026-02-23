<?php
/**
 * Template Name: Ekstrakurikuler
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();
?>

<section class="page-header" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 60px 0;">
    <div class="container">
        <h1 class="mb-2">Ekstrakurikuler</h1>
        <p class="lead mb-0">Berbagai kegiatan ekstrakurikuler untuk mengembangkan dan menyalurkan bakat siswa</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Info Ekstrakurikuler -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="alert alert-light border-warning border-3">
                    <h6 class="mb-2"><i class="bi bi-star"></i> Tentang Ekstrakurikuler</h6>
                    <p class="mb-0 small">
                        Ekstrakurikuler adalah kegiatan pembelajaran di luar jam pelajaran yang dirancang untuk mengembangkan bakat, minat, dan potensi 
                        siswa. Siswa dapat memilih lebih dari satu kegiatan ekstrakurikuler sesuai dengan minat mereka. Kegiatan ini dilakukan secara 
                        rutin dan terstruktur dengan pembimbing yang berpengalaman.
                    </p>
                </div>
            </div>
        </div>

        <!-- Daftar Ekstrakurikuler -->
        <div class="row g-4">
            <?php
            $ekstrakurikuler = array(
                array(
                    'nama' => 'Pramuka',
                    'icon' => '<i class="bi bi-fire"></i>',
                    'deskripsi' => 'Pendidikan kepramukaan untuk mengembangkan karakter, kepemimpinan, dan keterampilan',
                    'hari' => 'Jumat & Sabtu',
                    'pembimbing' => 'Pak Suryanto',
                    'kuota' => 60,
                    'terdaftar' => 48,
                ),
                array(
                    'nama' => 'Basket',
                    'icon' => '<i class="bi bi-basketball"></i>',
                    'deskripsi' => 'Olahraga basket untuk melatih kerja sama tim dan sportivitas',
                    'hari' => 'Senin & Rabu',
                    'pembimbing' => 'Pak Doni',
                    'kuota' => 30,
                    'terdaftar' => 26,
                ),
                array(
                    'nama' => 'Voley',
                    'icon' => '<i class="bi bi-circle"></i>',
                    'deskripsi' => 'Olahraga voley untuk meningkatkan ketangkasan dan kekompakan tim',
                    'hari' => 'Selasa & Kamis',
                    'pembimbing' => 'Ibu Sinta',
                    'kuota' => 30,
                    'terdaftar' => 28,
                ),
                array(
                    'nama' => 'Band & Musik',
                    'icon' => '<i class="bi bi-music-note-beamed"></i>',
                    'deskripsi' => 'Seni musik untuk mengembangkan bakat dan apresiasi musik siswa',
                    'hari' => 'Rabu malam',
                    'pembimbing' => 'Pak Bambang',
                    'kuota' => 20,
                    'terdaftar' => 18,
                ),
                array(
                    'nama' => 'Tari Tradisional',
                    'icon' => '<i class="bi bi-person-raised-hand"></i>',
                    'deskripsi' => 'Seni tari tradisional untuk melestarikan budaya lokal',
                    'hari' => 'Jumat sore',
                    'pembimbing' => 'Ibu Ratna',
                    'kuota' => 25,
                    'terdaftar' => 22,
                ),
                array(
                    'nama' => 'Robotika',
                    'icon' => '<i class="bi bi-gear"></i>',
                    'deskripsi' => 'Teknologi robotika untuk mengembangkan kreativitas dan logika',
                    'hari' => 'Sabtu pagi',
                    'pembimbing' => 'Pak Ahmad',
                    'kuota' => 20,
                    'terdaftar' => 15,
                ),
                array(
                    'nama' => 'Jurnalistik',
                    'icon' => '<i class="bi bi-newspaper"></i>',
                    'deskripsi' => 'Seni menulis dan jurnalistik untuk mengembangkan kemampuan komunikasi',
                    'hari' => 'Kamis sore',
                    'pembimbing' => 'Ibu Nani',
                    'kuota' => 25,
                    'terdaftar' => 20,
                ),
                array(
                    'nama' => 'Fotografi',
                    'icon' => '<i class="bi bi-camera"></i>',
                    'deskripsi' => 'Seni fotografi untuk mengembangkan cara pandang kreatif',
                    'hari' => 'Sabtu sore',
                    'pembimbing' => 'Pak Hari',
                    'kuota' => 20,
                    'terdaftar' => 17,
                ),
                array(
                    'nama' => 'English Club',
                    'icon' => '<i class="bi bi-chat"></i>',
                    'deskripsi' => 'Klub bahasa Inggris untuk meningkatkan kemampuan berkomunikasi',
                    'hari' => 'Senin sore',
                    'pembimbing' => 'Mrs. Diana',
                    'kuota' => 30,
                    'terdaftar' => 25,
                ),
                array(
                    'nama' => 'Debat',
                    'icon' => '<i class="bi bi-megaphone"></i>',
                    'deskripsi' => 'Seni berdebat untuk melatih kemampuan berpikir kritis',
                    'hari' => 'Selasa malam',
                    'pembimbing' => 'Pak Edi',
                    'kuota' => 20,
                    'terdaftar' => 18,
                ),
                array(
                    'nama' => 'Pencak Silat',
                    'icon' => '<i class="bi bi-hand-fist"></i>',
                    'deskripsi' => 'Bela diri tradisional untuk meningkatkan disiplin dan mental',
                    'hari' => 'Rabu & Jumat',
                    'pembimbing' => 'Pak Iwan',
                    'kuota' => 35,
                    'terdaftar' => 32,
                ),
                array(
                    'nama' => 'Sains Club',
                    'icon' => '<i class="bi bi-beaker"></i>',
                    'deskripsi' => 'Klub sains untuk eksplorasi dan penelitian ilmiah',
                    'hari' => 'Sabtu pagi',
                    'pembimbing' => 'Pak Roni',
                    'kuota' => 25,
                    'terdaftar' => 21,
                ),
            );

            foreach ($ekstrakurikuler as $ekskul):
                $persentase = ($ekskul['terdaftar'] / $ekskul['kuota']) * 100;
                $status_warna = $persentase >= 80 ? 'danger' : ($persentase >= 50 ? 'warning' : 'success');
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm hover-lift">
                        <div class="card-body">
                            <div style="font-size: 2.5rem; color: #667eea; margin-bottom: 10px;">
                                <?php echo $ekskul['icon']; ?>
                            </div>
                            <h5 class="card-title"><?php echo esc_html($ekskul['nama']); ?></h5>
                            <p class="card-text text-muted small"><?php echo esc_html($ekskul['deskripsi']); ?></p>
                            
                            <div class="bg-light p-3 rounded mb-3">
                                <div class="small mb-2">
                                    <strong><i class="bi bi-calendar-event"></i> Jadwal:</strong><br>
                                    <?php echo esc_html($ekskul['hari']); ?>
                                </div>
                                <div class="small mb-2">
                                    <strong><i class="bi bi-person-badge"></i> Pembimbing:</strong><br>
                                    <?php echo esc_html($ekskul['pembimbing']); ?>
                                </div>
                                <div class="small">
                                    <strong><i class="bi bi-people"></i> Pendaftar:</strong><br>
                                    <?php echo esc_html($ekskul['terdaftar']); ?> / <?php echo esc_html($ekskul['kuota']); ?> siswa
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mb-3">
                                <small class="text-muted">Kuota Terisi</small>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-<?php echo esc_attr($status_warna); ?>" style="width: <?php echo esc_attr($persentase); ?>%"></div>
                                </div>
                                <small class="text-muted"><?php echo number_format($persentase, 0); ?>%</small>
                            </div>

                            <a href="#" class="btn btn-sm btn-outline-primary" style="width: 100%;">
                                <i class="bi bi-pencil-square"></i> Daftar
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Info & Tips -->
        <div class="row mt-5 pt-4 border-top">
            <div class="col-md-6">
                <div class="card bg-info bg-opacity-10 border-info">
                    <div class="card-body">
                        <h6 class="card-title text-info"><i class="bi bi-info-circle"></i> Cara Mendaftar</h6>
                        <ol class="small">
                            <li>Pilih ekstrakurikuler yang diminati</li>
                            <li>Klik tombol "Daftar" pada kartu ekstrakurikuler</li>
                            <li>Isi formulir pendaftaran dengan lengkap</li>
                            <li>Tunggu konfirmasi dari pembimbing ekstrakurikuler</li>
                            <li>Mulai mengikuti kegiatan sesuai jadwal</li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success bg-opacity-10 border-success">
                    <div class="card-body">
                        <h6 class="card-title text-success"><i class="bi bi-lightbulb"></i> Tips & Manfaat</h6>
                        <ul class="small mb-0">
                            <li>Pilih ekstrakurikuler sesuai minat dan kemampuan</li>
                            <li>Minimal ikuti 1 ekstrakurikuler</li>
                            <li>Kehadiran minimal 80% untuk mendapat sertifikat</li>
                            <li>Ekstrakurikuler akan dicatat dalam rapor</li>
                            <li>Berbagi pengalaman dengan teman-teman baru</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg) !important;
    }
</style>

<?php
get_footer();
?>
