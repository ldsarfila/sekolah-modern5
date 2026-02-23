<?php
/**
 * Admin Settings Template
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Save settings
if (isset($_POST['sekolah_save_settings']) && check_admin_referer('sekolah_settings_nonce')) {
    // Save theme mods
    $fields = array(
        'sekolah_npsn',
        'sekolah_nss',
        'sekolah_akreditasi',
        'sekolah_tahun_berdiri',
        'sekolah_jumlah_siswa',
        'sekolah_alamat',
        'sekolah_telepon',
        'sekolah_email',
        'sekolah_whatsapp',
        'sekolah_maps',
        'sekolah_facebook',
        'sekolah_instagram',
        'sekolah_twitter',
        'sekolah_youtube',
        'sekolah_tiktok',
        'sekolah_ppdb_status',
        'sekolah_ppdb_start',
        'sekolah_ppdb_end',
        'sekolah_kop_kabupaten',
        'sekolah_kop_dinas',
        'sekolah_kop_nama_sekolah',
        'sekolah_kop_alamat_sekolah',
    );
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            set_theme_mod($field, sanitize_text_field($_POST[$field]));
        }
    }
    
    // Save kepala sekolah
    if (isset($_POST['sekolah_kepala_sekolah_nama'])) {
        set_theme_mod('sekolah_kepala_sekolah_nama', sanitize_text_field($_POST['sekolah_kepala_sekolah_nama']));
    }
    
    // Handle kepala sekolah signature upload
    if (!empty($_FILES['sekolah_kepala_sekolah_foto']) && isset($_FILES['sekolah_kepala_sekolah_foto']['name']) && $_FILES['sekolah_kepala_sekolah_foto']['size'] > 0) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $file = wp_handle_upload($_FILES['sekolah_kepala_sekolah_foto'], array('test_form' => false));
        if (!isset($file['error'])) {
            // store URL in theme mod
            set_theme_mod('sekolah_kepala_sekolah_foto', esc_url_raw($file['url']));
        }
    }
    
    if (isset($_POST['sekolah_sambutan'])) {
        set_theme_mod('sekolah_sambutan', sanitize_textarea_field($_POST['sekolah_sambutan']));
    }
    
    echo '<div class="notice notice-success is-dismissible"><p>Pengaturan berhasil disimpan!</p></div>';
}

// Get current values
$npsn = get_theme_mod('sekolah_npsn', '');
$nss = get_theme_mod('sekolah_nss', '');
$akreditasi = get_theme_mod('sekolah_akreditasi', 'A');
$tahun_berdiri = get_theme_mod('sekolah_tahun_berdiri', date('Y'));
$jumlah_siswa = get_theme_mod('sekolah_jumlah_siswa', 0);
$alamat = get_theme_mod('sekolah_alamat', '');
$telepon = get_theme_mod('sekolah_telepon', '');
$email = get_theme_mod('sekolah_email', '');
$whatsapp = get_theme_mod('sekolah_whatsapp', '');
$maps = get_theme_mod('sekolah_maps', '');
$facebook = get_theme_mod('sekolah_facebook', '');
$instagram = get_theme_mod('sekolah_instagram', '');
$twitter = get_theme_mod('sekolah_twitter', '');
$youtube = get_theme_mod('sekolah_youtube', '');
$tiktok = get_theme_mod('sekolah_tiktok', '');
$ppdb_status = get_theme_mod('sekolah_ppdb_status', 'tutup');
$ppdb_start = get_theme_mod('sekolah_ppdb_start', '');
$ppdb_end = get_theme_mod('sekolah_ppdb_end', '');
$kepala_sekolah_nama = get_theme_mod('sekolah_kepala_sekolah_nama', '');
$sambutan = get_theme_mod('sekolah_sambutan', '');
$kop_kabupaten = get_theme_mod('sekolah_kop_kabupaten', '');
$kop_dinas = get_theme_mod('sekolah_kop_dinas', '');
$kop_nama_sekolah = get_theme_mod('sekolah_kop_nama_sekolah', '');
$kop_alamat_sekolah = get_theme_mod('sekolah_kop_alamat_sekolah', '');
?>

<div class="wrap sekolah-settings">
    <h1><i class="dashicons dashicons-admin-settings"></i> Pengaturan Sekolah</h1>
    
    <form method="post" action="">
        <?php wp_nonce_field('sekolah_settings_nonce'); ?>
        
        <h2 class="nav-tab-wrapper">
            <a href="#umum" class="nav-tab nav-tab-active">Umum</a>
            <a href="#kontak" class="nav-tab">Kontak</a>
            <a href="#sosial" class="nav-tab">Media Sosial</a>
            <a href="#ppdb" class="nav-tab">PPDB</a>
            <a href="#profil" class="nav-tab">Profil</a>
            <a href="#kopsurat" class="nav-tab">Kop Surat</a>
        </h2>
        
        <!-- Tab: Umum -->
        <div id="tab-umum" class="tab-content active">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="sekolah_npsn">NPSN</label></th>
                    <td>
                        <input type="text" id="sekolah_npsn" name="sekolah_npsn" 
                               value="<?php echo esc_attr($npsn); ?>" class="regular-text">
                        <p class="description">Nomor Pokok Sekolah Nasional</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_nss">NSS</label></th>
                    <td>
                        <input type="text" id="sekolah_nss" name="sekolah_nss" 
                               value="<?php echo esc_attr($nss); ?>" class="regular-text">
                        <p class="description">Nomor Statistik Sekolah</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_akreditasi">Akreditasi</label></th>
                    <td>
                        <select id="sekolah_akreditasi" name="sekolah_akreditasi">
                            <option value="A" <?php selected($akreditasi, 'A'); ?>>A (Unggul)</option>
                            <option value="B" <?php selected($akreditasi, 'B'); ?>>B (Baik)</option>
                            <option value="C" <?php selected($akreditasi, 'C'); ?>>C (Cukup)</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_tahun_berdiri">Tahun Berdiri</label></th>
                    <td>
                        <input type="number" id="sekolah_tahun_berdiri" name="sekolah_tahun_berdiri" 
                               value="<?php echo esc_attr($tahun_berdiri); ?>" class="small-text" min="1900" max="2099">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_jumlah_siswa">Jumlah Siswa</label></th>
                    <td>
                        <input type="number" id="sekolah_jumlah_siswa" name="sekolah_jumlah_siswa" 
                               value="<?php echo esc_attr($jumlah_siswa); ?>" class="regular-text">
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Tab: Kontak -->
        <div id="tab-kontak" class="tab-content" style="display: none;">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="sekolah_alamat">Alamat Lengkap</label></th>
                    <td>
                        <textarea id="sekolah_alamat" name="sekolah_alamat" rows="4" class="large-text"><?php echo esc_textarea($alamat); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_telepon">Telepon</label></th>
                    <td>
                        <input type="tel" id="sekolah_telepon" name="sekolah_telepon" 
                               value="<?php echo esc_attr($telepon); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_email">Email</label></th>
                    <td>
                        <input type="email" id="sekolah_email" name="sekolah_email" 
                               value="<?php echo esc_attr($email); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_whatsapp">WhatsApp</label></th>
                    <td>
                        <input type="tel" id="sekolah_whatsapp" name="sekolah_whatsapp" 
                               value="<?php echo esc_attr($whatsapp); ?>" class="regular-text">
                        <p class="description">Contoh: 0812-3456-7890</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_maps">Google Maps Embed</label></th>
                    <td>
                        <textarea id="sekolah_maps" name="sekolah_maps" rows="4" class="large-text code"><?php echo esc_textarea($maps); ?></textarea>
                        <p class="description">Paste kode embed Google Maps di sini</p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Tab: Media Sosial -->
        <div id="tab-sosial" class="tab-content" style="display: none;">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="sekolah_facebook">Facebook</label></th>
                    <td>
                        <input type="url" id="sekolah_facebook" name="sekolah_facebook" 
                               value="<?php echo esc_attr($facebook); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_instagram">Instagram</label></th>
                    <td>
                        <input type="url" id="sekolah_instagram" name="sekolah_instagram" 
                               value="<?php echo esc_attr($instagram); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_twitter">Twitter</label></th>
                    <td>
                        <input type="url" id="sekolah_twitter" name="sekolah_twitter" 
                               value="<?php echo esc_attr($twitter); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_youtube">YouTube</label></th>
                    <td>
                        <input type="url" id="sekolah_youtube" name="sekolah_youtube" 
                               value="<?php echo esc_attr($youtube); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_tiktok">TikTok</label></th>
                    <td>
                        <input type="url" id="sekolah_tiktok" name="sekolah_tiktok" 
                               value="<?php echo esc_attr($tiktok); ?>" class="regular-text">
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Tab: PPDB -->
        <div id="tab-ppdb" class="tab-content" style="display: none;">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="sekolah_ppdb_status">Status PPDB</label></th>
                    <td>
                        <select id="sekolah_ppdb_status" name="sekolah_ppdb_status">
                            <option value="tutup" <?php selected($ppdb_status, 'tutup'); ?>>Ditutup</option>
                            <option value="buka" <?php selected($ppdb_status, 'buka'); ?>>Dibuka</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_ppdb_start">Tanggal Mulai</label></th>
                    <td>
                        <input type="date" id="sekolah_ppdb_start" name="sekolah_ppdb_start" 
                               value="<?php echo esc_attr($ppdb_start); ?>">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_ppdb_end">Tanggal Selesai</label></th>
                    <td>
                        <input type="date" id="sekolah_ppdb_end" name="sekolah_ppdb_end" 
                               value="<?php echo esc_attr($ppdb_end); ?>">
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Tab: Profil -->
        <div id="tab-profil" class="tab-content" style="display: none;">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="sekolah_kepala_sekolah_nama">Nama Kepala Sekolah</label></th>
                    <td>
                        <input type="text" id="sekolah_kepala_sekolah_nama" name="sekolah_kepala_sekolah_nama" 
                               value="<?php echo esc_attr($kepala_sekolah_nama); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_kepala_sekolah_foto">Tanda Tangan Kepala Sekolah (gambar)</label></th>
                    <td>
                        <?php $kepala_foto = get_theme_mod('sekolah_kepala_sekolah_foto'); ?>
                        <?php if ($kepala_foto): ?>
                            <div style="margin-bottom:8px"><img src="<?php echo esc_url($kepala_foto); ?>" alt="TTD" style="max-width:200px;height:auto;border:1px solid #ddd;padding:6px;background:#fff"></div>
                        <?php endif; ?>
                        <input type="file" id="sekolah_kepala_sekolah_foto" name="sekolah_kepala_sekolah_foto" accept="image/*">
                        <p class="description">Upload gambar tanda tangan kepala sekolah (PNG/JPG). Ukuran ideal: 400x200px.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_sambutan">Sambutan Kepala Sekolah</label></th>
                    <td>
                        <textarea id="sekolah_sambutan" name="sekolah_sambutan" rows="10" class="large-text"><?php echo esc_textarea($sambutan); ?></textarea>
                        <p class="description">Teks sambutan yang akan ditampilkan di homepage</p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Tab: Kop Surat -->
        <div id="tab-kopsurat" class="tab-content" style="display: none;">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="sekolah_kop_kabupaten">Kabupaten/Provinsi</label></th>
                    <td>
                        <input type="text" id="sekolah_kop_kabupaten" name="sekolah_kop_kabupaten" 
                               value="<?php echo esc_attr($kop_kabupaten); ?>" class="regular-text">
                        <p class="description">Contoh: Kabupaten Jakarta Selatan (Font 13pt)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_kop_dinas">Dinas Pendidikan</label></th>
                    <td>
                        <input type="text" id="sekolah_kop_dinas" name="sekolah_kop_dinas" 
                               value="<?php echo esc_attr($kop_dinas); ?>" class="regular-text">
                        <p class="description">Contoh: Dinas Pendidikan Kabupaten Jakarta Selatan (Font 13pt)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_kop_nama_sekolah">Nama Sekolah</label></th>
                    <td>
                        <input type="text" id="sekolah_kop_nama_sekolah" name="sekolah_kop_nama_sekolah" 
                               value="<?php echo esc_attr($kop_nama_sekolah); ?>" class="regular-text">
                        <p class="description">Nama sekolah untuk kop surat (Font 14pt)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sekolah_kop_alamat_sekolah">Alamat Sekolah</label></th>
                    <td>
                        <textarea id="sekolah_kop_alamat_sekolah" name="sekolah_kop_alamat_sekolah" rows="3" class="large-text"><?php echo esc_textarea($kop_alamat_sekolah); ?></textarea>
                        <p class="description">Alamat lengkap sekolah untuk kop surat (Font 11pt)</p>
                    </td>
                </tr>
            </table>
        </div>
        
        <p class="submit">
            <input type="submit" name="sekolah_save_settings" class="button button-primary" value="Simpan Pengaturan">
        </p>
    </form>
</div>

<script>
jQuery(document).ready(function($) {
    // Tab navigation
    $('.nav-tab').on('click', function(e) {
        e.preventDefault();
        
        $('.nav-tab').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');
        
        var target = $(this).attr('href').substring(1);
        $('.tab-content').hide();
        $('#tab-' + target).show();
    });
});
</script>

<style>
.sekolah-settings .tab-content {
    background: #fff;
    padding: 20px;
    border: 1px solid #c3c4c7;
    border-top: none;
}

.sekolah-settings .nav-tab-wrapper {
    margin-bottom: 0;
}
</style>
