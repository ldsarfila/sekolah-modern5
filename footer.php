<?php
/**
 * The template for displaying the footer
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

?>
</main><!-- #main-content -->

<!-- Footer -->
<footer class="main-footer">
    <div class="container">
        <div class="row">
            <!-- Kolom 1: Tentang Sekolah -->
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <div class="footer-widget">
                    <div class="d-flex align-items-center mb-4">
                        <?php if (has_custom_logo()): ?>
                            <?php the_custom_logo(); ?>
                        <?php else: ?>
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-sekolah-white.png'); ?>" 
                                 alt="<?php bloginfo('name'); ?>" style="height: 60px; margin-right: 1rem;">
                        <?php endif; ?>
                        <div>
                            <h4 class="mb-0"><?php bloginfo('name'); ?></h4>
                            <small><?php bloginfo('description'); ?></small>
                        </div>
                    </div>
                    
                    <p><?php echo esc_html(get_theme_mod('sekolah_alamat', 'Alamat lengkap sekolah')); ?></p>
                    
                    <ul class="footer-contact">
                        <li>
                            <i class="bi bi-telephone-fill"></i>
                            <div>
                                <strong>Telepon</strong><br>
                                <?php echo esc_html(get_theme_mod('sekolah_telepon', '(021) 1234-5678')); ?>
                            </div>
                        </li>
                        <li>
                            <i class="bi bi-envelope-fill"></i>
                            <div>
                                <strong>Email</strong><br>
                                <?php echo esc_html(get_theme_mod('sekolah_email', 'info@sekolah.sch.id')); ?>
                            </div>
                        </li>
                        <li>
                            <i class="bi bi-whatsapp"></i>
                            <div>
                                <strong>WhatsApp</strong><br>
                                <?php echo esc_html(get_theme_mod('sekolah_whatsapp', '0812-3456-7890')); ?>
                            </div>
                        </li>
                    </ul>
                    
                    <!-- Social Media -->
                    <div class="footer-social">
                        <?php if (get_theme_mod('sekolah_facebook')): ?>
                            <a href="<?php echo esc_url(get_theme_mod('sekolah_facebook')); ?>" target="_blank" rel="noopener" 
                               aria-label="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (get_theme_mod('sekolah_instagram')): ?>
                            <a href="<?php echo esc_url(get_theme_mod('sekolah_instagram')); ?>" target="_blank" rel="noopener" 
                               aria-label="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (get_theme_mod('sekolah_twitter')): ?>
                            <a href="<?php echo esc_url(get_theme_mod('sekolah_twitter')); ?>" target="_blank" rel="noopener" 
                               aria-label="Twitter">
                                <i class="bi bi-twitter"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (get_theme_mod('sekolah_youtube')): ?>
                            <a href="<?php echo esc_url(get_theme_mod('sekolah_youtube')); ?>" target="_blank" rel="noopener" 
                               aria-label="YouTube">
                                <i class="bi bi-youtube"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (get_theme_mod('sekolah_tiktok')): ?>
                            <a href="<?php echo esc_url(get_theme_mod('sekolah_tiktok')); ?>" target="_blank" rel="noopener" 
                               aria-label="TikTok">
                                <i class="bi bi-tiktok"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Kolom 2: Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                <div class="footer-widget">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url(home_url('/profil')); ?>">Profil Sekolah</a></li>
                        <li><a href="<?php echo esc_url(home_url('/guru')); ?>">Guru & Staff</a></li>
                        <li><a href="<?php echo esc_url(home_url('/prestasi')); ?>">Prestasi</a></li>
                        <li><a href="<?php echo esc_url(home_url('/galeri')); ?>">Galeri</a></li>
                        <li><a href="<?php echo esc_url(home_url('/download')); ?>">Download</a></li>
                        <li><a href="<?php echo esc_url(home_url('/ppdb')); ?>">PPDB Online</a></li>
                        <li><a href="<?php echo esc_url(home_url('/kontak')); ?>">Kontak Kami</a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Kolom 3: Informasi -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="footer-widget">
                    <h4>Informasi</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url(home_url('/pengumuman')); ?>">Pengumuman</a></li>
                        <li><a href="<?php echo esc_url(home_url('/berita')); ?>">Berita Terbaru</a></li>
                        <li><a href="<?php echo esc_url(home_url('/kegiatan')); ?>">Kalender Kegiatan</a></li>
                        <li><a href="<?php echo esc_url(home_url('/ekstrakurikuler')); ?>">Ekstrakurikuler</a></li>
                        <li><a href="<?php echo esc_url(home_url('/fasilitas')); ?>">Fasilitas</a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Kolom 4: Google Maps -->
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h4>Lokasi Kami</h4>
                    <div class="ratio ratio-4x3 rounded overflow-hidden">
                        <?php if (get_theme_mod('sekolah_maps')): ?>
                            <?php echo get_theme_mod('sekolah_maps'); ?>
                        <?php else: ?>
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.666!2d106.8456!3d-6.2088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTInMzEuNyJTIDEwNsKwNTAnNDQuMiJF!5e0!3m2!1sid!2sid!4v1234567890"
                                width="100%" 
                                height="200" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>Powered by <a href="https://wordpress.org" target="_blank" rel="noopener">WordPress</a> | 
                       Theme by <a href="https://sekolahpro.com" target="_blank" rel="noopener">Sekolah Pro</a></p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scroll to Top Button -->
<button type="button" class="scroll-top" id="scrollTop" aria-label="Scroll to top">
    <i class="bi bi-arrow-up"></i>
</button>

<!-- WhatsApp Float Button -->
<?php if (get_theme_mod('sekolah_whatsapp')): ?>
    <?php 
    $wa_number = preg_replace('/[^0-9]/', '', get_theme_mod('sekolah_whatsapp'));
    $wa_message = urlencode('Halo, saya ingin bertanya tentang ' . get_bloginfo('name'));
    ?>
    <a href="https://wa.me/<?php echo esc_attr($wa_number); ?>?text=<?php echo esc_attr($wa_message); ?>" 
       class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
<?php endif; ?>

<?php wp_footer(); ?>

<!-- Custom Scripts -->
<script>
// Initialize AOS Animation
document.addEventListener('DOMContentLoaded', function() {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
        });
    }
    
    // Sticky Header
    const header = document.getElementById('mainHeader');
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
    
    // Scroll to Top Button
    const scrollTopBtn = document.getElementById('scrollTop');
    if (scrollTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
                scrollTopBtn.classList.add('visible');
            } else {
                scrollTopBtn.classList.remove('visible');
            }
        });
        
        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>

</body>
</html>
