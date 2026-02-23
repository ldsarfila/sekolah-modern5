<?php
/**
 * Admin Dashboard Template
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get statistics
$stats = array(
    'guru'      => wp_count_posts('guru')->publish,
    'siswa'     => get_theme_mod('sekolah_jumlah_siswa', 0),
    'prestasi'  => wp_count_posts('prestasi')->publish,
    'pengumuman'=> wp_count_posts('pengumuman')->publish,
    'ppdb'      => wp_count_posts('ppdb')->publish,
    'galeri'    => wp_count_posts('galeri')->publish,
);

// Get recent posts
$recent_posts = wp_get_recent_posts(array(
    'numberposts' => 5,
    'post_status' => 'publish',
));

// Get pending PPDB
$pending_ppdb = new WP_Query(array(
    'post_type'      => 'ppdb',
    'posts_per_page' => 5,
    'meta_query'     => array(
        array(
            'key'   => '_ppdb_status',
            'value' => 'pending',
        ),
    ),
));
?>

<div class="wrap sekolah-dashboard">
    <div class="dashboard-header">
        <h1><i class="dashicons dashicons-dashboard"></i> Dashboard Sekolah</h1>
        <p>Selamat datang di panel administrasi <?php bloginfo('name'); ?></p>
    </div>
    
    <!-- Statistics -->
    <div class="sekolah-stats">
        <div class="sekolah-stat-card">
            <div class="sekolah-stat-icon blue">
                <i class="dashicons dashicons-groups"></i>
            </div>
            <div class="sekolah-stat-info">
                <h3><?php echo number_format($stats['guru']); ?></h3>
                <p>Guru & Staff</p>
            </div>
        </div>
        
        <div class="sekolah-stat-card">
            <div class="sekolah-stat-icon green">
                <i class="dashicons dashicons-welcome-learn-more"></i>
            </div>
            <div class="sekolah-stat-info">
                <h3><?php echo number_format($stats['siswa']); ?></h3>
                <p>Siswa Aktif</p>
            </div>
        </div>
        
        <div class="sekolah-stat-card">
            <div class="sekolah-stat-icon orange">
                <i class="dashicons dashicons-awards"></i>
            </div>
            <div class="sekolah-stat-info">
                <h3><?php echo number_format($stats['prestasi']); ?></h3>
                <p>Prestasi</p>
            </div>
        </div>
        
        <div class="sekolah-stat-card">
            <div class="sekolah-stat-icon red">
                <i class="dashicons dashicons-welcome-write-blog"></i>
            </div>
            <div class="sekolah-stat-info">
                <h3><?php echo number_format($stats['ppdb']); ?></h3>
                <p>Pendaftar PPDB</p>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="sekolah-widget mb-4">
        <div class="sekolah-widget-header">
            <h3><i class="dashicons dashicons-admin-tools"></i> Aksi Cepat</h3>
        </div>
        <div class="sekolah-widget-body">
            <div class="quick-actions">
                <a href="<?php echo admin_url('post-new.php?post_type=guru'); ?>" class="quick-action-btn">
                    <i class="dashicons dashicons-groups"></i>
                    <span>Tambah Guru</span>
                </a>
                <a href="<?php echo admin_url('post-new.php?post_type=pengumuman'); ?>" class="quick-action-btn">
                    <i class="dashicons dashicons-megaphone"></i>
                    <span>Buat Pengumuman</span>
                </a>
                <a href="<?php echo admin_url('post-new.php?post_type=prestasi'); ?>" class="quick-action-btn">
                    <i class="dashicons dashicons-awards"></i>
                    <span>Tambah Prestasi</span>
                </a>
                <a href="<?php echo admin_url('post-new.php?post_type=galeri'); ?>" class="quick-action-btn">
                    <i class="dashicons dashicons-format-gallery"></i>
                    <span>Upload Galeri</span>
                </a>
                <a href="<?php echo admin_url('edit.php?post_type=ppdb'); ?>" class="quick-action-btn">
                    <i class="dashicons dashicons-welcome-write-blog"></i>
                    <span>Kelola PPDB</span>
                </a>
                <a href="<?php echo admin_url('customize.php'); ?>" class="quick-action-btn">
                    <i class="dashicons dashicons-admin-customizer"></i>
                    <span>Pengaturan Tema</span>
                </a>
            </div>
        </div>
    </div>
    
    <div class="sekolah-widgets">
        <!-- Recent Posts -->
        <div class="sekolah-widget">
            <div class="sekolah-widget-header">
                <h3><i class="dashicons dashicons-clock"></i> Konten Terbaru</h3>
                <a href="<?php echo admin_url('edit.php'); ?>" class="button button-small">Lihat Semua</a>
            </div>
            <div class="sekolah-widget-body">
                <?php if (!empty($recent_posts)): ?>
                    <ul class="recent-list">
                        <?php foreach ($recent_posts as $post): ?>
                            <li>
                                <div>
                                    <span class="item-title"><?php echo esc_html($post['post_title']); ?></span>
                                    <span class="item-meta">
                                        <?php echo get_post_type_object(get_post_type($post['ID']))->label; ?> • 
                                        <?php echo human_time_diff(strtotime($post['post_date']), current_time('timestamp')); ?> lalu
                                    </span>
                                </div>
                                <a href="<?php echo get_edit_post_link($post['ID']); ?>" class="button button-small">Edit</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>Belum ada konten.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Pending PPDB -->
        <div class="sekolah-widget">
            <div class="sekolah-widget-header">
                <h3><i class="dashicons dashicons-warning"></i> PPDB Menunggu Verifikasi</h3>
                <a href="<?php echo admin_url('edit.php?post_type=ppdb'); ?>" class="button button-small">Lihat Semua</a>
            </div>
            <div class="sekolah-widget-body">
                <?php if ($pending_ppdb->have_posts()): ?>
                    <ul class="recent-list">
                        <?php while ($pending_ppdb->have_posts()): $pending_ppdb->the_post(); ?>
                            <li>
                                <div>
                                    <span class="item-title"><?php the_title(); ?></span>
                                    <span class="item-meta">
                                        No: <?php echo esc_html(get_post_meta(get_the_ID(), '_ppdb_no_pendaftaran', true)); ?> • 
                                        <?php echo human_time_diff(get_the_time('U'), current_time('timestamp')); ?> lalu
                                    </span>
                                </div>
                                <a href="<?php echo get_edit_post_link(); ?>" class="button button-small button-primary">Verifikasi</a>
                            </li>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </ul>
                <?php else: ?>
                    <p>Tidak ada pendaftar yang menunggu verifikasi.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- System Info -->
    <div class="sekolah-widget mt-4">
        <div class="sekolah-widget-header">
            <h3><i class="dashicons dashicons-info"></i> Informasi Sistem</h3>
        </div>
        <div class="sekolah-widget-body">
            <table class="widefat">
                <tbody>
                    <tr>
                        <td><strong>Versi Tema</strong></td>
                        <td><?php echo esc_html(wp_get_theme()->get('Version')); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Versi WordPress</strong></td>
                        <td><?php echo esc_html(get_bloginfo('version')); ?></td>
                    </tr>
                    <tr>
                        <td><strong>PHP Version</strong></td>
                        <td><?php echo esc_html(phpversion()); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Status PPDB</strong></td>
                        <td>
                            <?php 
                            $ppdb_status = get_theme_mod('sekolah_ppdb_status', 'tutup');
                            $status_class = $ppdb_status === 'buka' ? 'status-badge publish' : 'status-badge pending';
                            $status_text = $ppdb_status === 'buka' ? 'Dibuka' : 'Ditutup';
                            ?>
                            <span class="<?php echo esc_attr($status_class); ?>"><?php echo esc_html($status_text); ?></span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
