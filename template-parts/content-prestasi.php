<?php
/**
 * Template part for displaying prestasi posts
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

$nama_siswa = get_post_meta(get_the_ID(), '_prestasi_nama_siswa', true);
$kelas = get_post_meta(get_the_ID(), '_prestasi_kelas', true);
$lomba = get_post_meta(get_the_ID(), '_prestasi_lomba', true);
$penyelenggara = get_post_meta(get_the_ID(), '_prestasi_penyelenggara', true);
$tahun = get_post_meta(get_the_ID(), '_prestasi_tahun', true);
$tingkat_terms = get_the_terms(get_the_ID(), 'tingkat_prestasi');
$tingkat = $tingkat_terms && !is_wp_error($tingkat_terms) ? $tingkat_terms[0]->name : 'Kabupaten';

// Determine badge color
$tingkat_class = 'tingkat-kabupaten';
if (stripos($tingkat, 'nasional') !== false) {
    $tingkat_class = 'tingkat-nasional';
} elseif (stripos($tingkat, 'provinsi') !== false) {
    $tingkat_class = 'tingkat-provinsi';
}
?>

<div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 prestasi-card">
        <div class="prestasi-img" style="height: 200px; overflow: hidden;">
            <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('sekolah-card', array('class' => 'w-100 h-100', 'style' => 'object-fit: cover;')); ?>
            <?php else: ?>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/prestasi-placeholder.jpg'); ?>" 
                     alt="<?php the_title_attribute(); ?>" 
                     class="w-100 h-100" 
                     style="object-fit: cover;">
            <?php endif; ?>
        </div>
        
        <div class="card-body">
            <span class="prestasi-tingkat <?php echo esc_attr($tingkat_class); ?>">
                <?php echo esc_html($tingkat); ?>
            </span>
            
            <h5 class="card-title mt-2"><?php the_title(); ?></h5>
            
            <?php if ($lomba): ?>
                <p class="card-text text-muted mb-1">
                    <i class="bi bi-trophy"></i> <?php echo esc_html($lomba); ?>
                </p>
            <?php endif; ?>
            
            <?php if ($nama_siswa): ?>
                <p class="card-text text-primary fw-bold mb-1">
                    <i class="bi bi-person"></i> <?php echo esc_html($nama_siswa); ?>
                </p>
            <?php endif; ?>
            
            <?php if ($kelas): ?>
                <p class="card-text text-muted mb-1">
                    <i class="bi bi-building"></i> Kelas <?php echo esc_html($kelas); ?>
                </p>
            <?php endif; ?>
            
            <?php if ($penyelenggara): ?>
                <p class="card-text text-muted mb-1">
                    <i class="bi bi-geo-alt"></i> <?php echo esc_html($penyelenggara); ?>
                </p>
            <?php endif; ?>
            
            <?php if ($tahun): ?>
                <p class="card-text text-muted mb-0">
                    <i class="bi bi-calendar"></i> Tahun <?php echo esc_html($tahun); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>
