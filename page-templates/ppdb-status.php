<?php
/**
 * Template Name: PPDB Status Check
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

get_header();

// Collect status data from query parameter or session
$data = null;
$error = null;

if (isset($_GET['nisn'])) {
    // Called via GET with NISN parameter; fetch data server-side
    $nisn = sanitize_text_field($_GET['nisn']);
    if (!empty($nisn)) {
        $args = array(
            'post_type' => 'ppdb',
            'post_status' => 'publish',
            'meta_query' => array(
                array(
                    'key' => '_ppdb_nisn',
                    'value' => $nisn,
                    'compare' => '='
                )
            ),
            'posts_per_page' => 1,
        );

        $query = new WP_Query($args);
        if ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            
            $data = array(
                'nama' => get_post_meta($post_id, '_ppdb_nama_lengkap', true) ?: get_the_title($post_id),
                'no_pendaftaran' => get_post_meta($post_id, '_ppdb_no_pendaftaran', true),
                'nisn' => get_post_meta($post_id, '_ppdb_nisn', true),
                'status' => get_post_meta($post_id, '_ppdb_status', true) ?: 'pending',
                'tanggal' => get_the_date('Y-m-d H:i:s', $post_id),
                'post_id' => $post_id,
            );

            // Attachments
            $data['file_kk'] = get_post_meta($post_id, '_ppdb_file_kk_url', true) ?: wp_get_attachment_url(get_post_meta($post_id, '_ppdb_file_kk_id', true));
            $data['file_akte'] = get_post_meta($post_id, '_ppdb_file_akte_url', true) ?: wp_get_attachment_url(get_post_meta($post_id, '_ppdb_file_akte_id', true));
            $data['file_ijazah'] = get_post_meta($post_id, '_ppdb_file_ijazah_url', true) ?: wp_get_attachment_url(get_post_meta($post_id, '_ppdb_file_ijazah_id', true));
            $data['file_foto'] = get_post_meta($post_id, '_ppdb_file_foto_url', true) ?: wp_get_attachment_url(get_post_meta($post_id, '_ppdb_file_foto_id', true));

            // Print URL with nonce
            $print_nonce = wp_create_nonce('sekolah_print_' . $post_id);
            $data['print_url'] = add_query_arg(array(
                'action' => 'sekolah_ppdb_print',
                'post_id' => $post_id,
                'nonce' => $print_nonce,
            ), admin_url('admin-post.php'));
        } else {
            $error = 'NISN tidak terdaftar dalam sistem PPDB';
        }
        wp_reset_postdata();
    } else {
        $error = 'NISN tidak boleh kosong';
    }
}
?>

<section class="ppdb-status-section" style="min-height: 70vh; padding: 60px 0;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h1 class="section-title">Status Pendaftaran PPDB</h1>
            <p class="section-subtitle">Periksa status pendaftaran Anda di sini</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Search Form -->
                <div class="card mb-5" data-aos="fade-up">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-search"></i> Cari Status Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <form method="get" action="<?php echo esc_url(get_permalink()); ?>">
                            <div class="input-group mb-3">
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       name="nisn" 
                                       placeholder="Masukkan NISN (10 digit)" 
                                       maxlength="10"
                                       value="<?php echo isset($_GET['nisn']) ? esc_attr($_GET['nisn']) : ''; ?>">
                                <button class="btn btn-primary btn-lg" type="submit">
                                    <i class="bi bi-search"></i> Cari
                                </button>
                            </div>
                            <small class="text-muted">Contoh: 1234567890</small>
                        </form>
                    </div>
                </div>

                <!-- Results or Error -->
                <?php if ($error): ?>
                    <!-- Error State -->
                    <div class="card border-danger" data-aos="fade-up">
                        <div class="card-body text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="text-danger"><?php echo esc_html($error); ?></h5>
                            <p class="text-muted mb-4">Silakan periksa kembali NISN Anda atau hubungi admin sekolah</p>
                            <a href="<?php echo esc_url(get_permalink()); ?>" class="btn btn-primary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Pencarian
                            </a>
                        </div>
                    </div>
                <?php elseif ($data): ?>
                    <!-- Success State -->
                    <div class="card" data-aos="fade-up">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-check-circle"></i> Data Pendaftaran Ditemukan</h5>
                        </div>
                        <div class="card-body">
                            <!-- Main Status Info -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small fw-bold">NAMA</label>
                                        <p class="fs-5">
                                            <i class="bi bi-person text-primary"></i> 
                                            <strong><?php echo esc_html($data['nama']); ?></strong>
                                        </p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="text-muted small fw-bold">NISN</label>
                                        <p class="fs-5">
                                            <i class="bi bi-hash text-primary"></i> 
                                            <strong><?php echo esc_html($data['nisn']); ?></strong>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small fw-bold">NO. PENDAFTARAN</label>
                                        <p class="fs-5">
                                            <i class="bi bi-ticket text-primary"></i> 
                                            <strong><?php echo esc_html($data['no_pendaftaran']); ?></strong>
                                        </p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="text-muted small fw-bold">TANGGAL DAFTAR</label>
                                        <p class="fs-5">
                                            <i class="bi bi-calendar text-primary"></i> 
                                            <strong><?php echo esc_html(sekolah_format_date($data['tanggal'])); ?></strong>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Status Badge -->
                            <div class="text-center mb-4">
                                <label class="text-muted small fw-bold d-block mb-2">STATUS PENDAFTARAN</label>
                                <?php
                                    $status = $data['status'];
                                    $status_lower = strtolower($status);
                                    $badge_color = 'secondary';
                                    $status_label = $status;

                                    if ($status_lower === 'approved' || $status_lower === 'diterima') {
                                        $badge_color = 'success';
                                        $status_label = 'Diterima';
                                    } elseif ($status_lower === 'rejected' || $status_lower === 'ditolak') {
                                        $badge_color = 'danger';
                                        $status_label = 'Ditolak';
                                    } elseif ($status_lower === 'pending' || $status_lower === 'menunggu') {
                                        $badge_color = 'warning';
                                        $status_label = 'Menunggu Verifikasi';
                                    } else {
                                        $status_label = ucfirst($status_lower);
                                    }
                                ?>
                                <span class="badge bg-<?php echo esc_attr($badge_color); ?>" style="font-size: 1.2rem; padding: 0.5rem 1.5rem;">
                                    <?php echo esc_html($status_label); ?>
                                </span>
                            </div>

                            <hr class="my-4">

                            <!-- Documents Section -->
                            <div class="mb-4">
                                <h6 class="fw-bold mb-3"><i class="bi bi-file-earmark"></i> File Dokumen</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="p-2 border rounded">
                                            <i class="bi bi-file-pdf text-danger"></i>
                                            <strong> Kartu Keluarga</strong>
                                            <?php if ($data['file_kk']): ?>
                                                <br><a href="<?php echo esc_url($data['file_kk']); ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                                                    <i class="bi bi-download"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                <br><span class="text-muted">Tidak ada file</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="p-2 border rounded">
                                            <i class="bi bi-file-pdf text-danger"></i>
                                            <strong> Akta Kelahiran</strong>
                                            <?php if ($data['file_akte']): ?>
                                                <br><a href="<?php echo esc_url($data['file_akte']); ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                                                    <i class="bi bi-download"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                <br><span class="text-muted">Tidak ada file</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="p-2 border rounded">
                                            <i class="bi bi-file-pdf text-danger"></i>
                                            <strong> Ijazah/SKL</strong>
                                            <?php if ($data['file_ijazah']): ?>
                                                <br><a href="<?php echo esc_url($data['file_ijazah']); ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                                                    <i class="bi bi-download"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                <br><span class="text-muted">Tidak ada file</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="p-2 border rounded">
                                            <i class="bi bi-file-image text-info"></i>
                                            <strong> Pas Foto 3x4</strong>
                                            <?php if ($data['file_foto']): ?>
                                                <br><a href="<?php echo esc_url($data['file_foto']); ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                                                    <i class="bi bi-download"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                <br><span class="text-muted">Tidak ada file</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Action Buttons -->
                            <div class="text-center">
                                <a href="<?php echo esc_url($data['print_url']); ?>" target="_blank" class="btn btn-primary btn-lg">
                                    <i class="bi bi-printer"></i> Cetak Bukti Pendaftaran
                                </a>
                                <a href="<?php echo esc_url(get_permalink()); ?>" class="btn btn-outline-secondary btn-lg ms-2">
                                    <i class="bi bi-arrow-left"></i> Cek Status Lain
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Initial State (No search yet) -->
                    <div class="card" data-aos="fade-up">
                        <div class="card-body text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-info-circle text-info" style="font-size: 3rem;"></i>
                            </div>
                            <h5>Gunakan Form di Atas untuk Cek Status</h5>
                            <p class="text-muted">Masukkan NISN (Nomor Induk Siswa Nasional) Anda untuk melihat status pendaftaran</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
?>
