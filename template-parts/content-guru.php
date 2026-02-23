<?php
/**
 * Template part for displaying guru posts
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

$nip = get_post_meta(get_the_ID(), '_guru_nip', true);
$jabatan = get_post_meta(get_the_ID(), '_guru_jabatan', true);
$pendidikan = get_post_meta(get_the_ID(), '_guru_pendidikan', true);
$email = get_post_meta(get_the_ID(), '_guru_email', true);
$telepon = get_post_meta(get_the_ID(), '_guru_telepon', true);
$mapel_terms = get_the_terms(get_the_ID(), 'mata_pelajaran');
$mapel = $mapel_terms && !is_wp_error($mapel_terms) ? $mapel_terms[0]->name : '';
?>

<div class="col-sm-6 col-md-4 col-lg-3 mb-4">
    <div class="card h-100 text-center">
        <div class="card-body p-3">
            <div class="mb-2">
                <?php if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('sekolah-square', array('class' => 'rounded-circle mx-auto', 'style' => 'width: 120px; height: 120px; object-fit: cover;')); ?>
                <?php else: ?>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/guru-placeholder.jpg'); ?>" 
                         alt="<?php the_title_attribute(); ?>" 
                         class="rounded-circle mx-auto" 
                         style="width: 120px; height: 120px; object-fit: cover;">
                <?php endif; ?>
            </div>
            
            <h6 class="card-title"><?php the_title(); ?></h6>
            
            <?php if ($jabatan): ?>
                <p class="text-primary fw-bold mb-1" style="font-size: 13px;"><?php echo esc_html($jabatan); ?></p>
            <?php endif; ?>
            
            <?php if ($mapel): ?>
                <p class="text-muted mb-2" style="font-size: 12px;">
                    <i class="bi bi-book"></i> <?php echo esc_html($mapel); ?>
                </p>
            <?php endif; ?>
            
            <?php if ($nip): ?>
                <p class="small text-muted mb-1" style="font-size: 11px;">NIP: <?php echo esc_html($nip); ?></p>
            <?php endif; ?>
            
            <?php if ($pendidikan): ?>
                <p class="small text-muted mb-2" style="font-size: 11px;"><?php echo esc_html($pendidikan); ?></p>
            <?php endif; ?>
            
            <div class="mt-2">
                <?php if ($email): ?>
                    <a href="mailto:<?php echo esc_attr($email); ?>" class="btn btn-sm btn-outline-primary me-1" style="padding: 4px 8px; font-size: 12px;">
                        <i class="bi bi-envelope"></i>
                    </a>
                <?php endif; ?>
                
                <?php if ($telepon): ?>
                    <a href="tel:<?php echo esc_attr($telepon); ?>" class="btn btn-sm btn-outline-success" style="padding: 4px 8px; font-size: 12px;">
                        <i class="bi bi-telephone"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
