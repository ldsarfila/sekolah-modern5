# Sekolah Modern5

Template WordPress premium untuk website sekolah dengan fitur lengkap, desain modern, dan SEO-friendly.

![Sekolah Pro Theme](screenshot.png)

## 🎉 Update Terbaru v1.0.0

### ✨ Fitur Baru: Import/Export Data Siswa
Fitur lengkap untuk mengimpor dan mengekspor data siswa dengan mudah:

- **📤 Export Data**: Ke format Excel (.xlsx) atau CSV (.csv)
- **📥 Import Data**: Dari file Excel/CSV dengan 3 mode (Replace/Merge/Update)
- **👀 Preview**: Lihat data sebelum mengimpor
- **📋 Template**: Download template kosong sebagai referensi

👉 **[Dokumentasi Lengkap](INDEX.md)** | **[Quick Start](QUICKSTART.md)** | **[User Guide](IMPORT_EXPORT_DOCS.md)**

**Status**: ✅ Production Ready | **Security**: ⭐⭐⭐⭐⭐ | **Documentation**: Complete

---

## Fitur Utama

### 1. Profil Sekolah Lengkap
- Visi, Misi, dan Sejarah Sekolah
- Fasilitas Sekolah
- Struktur Organisasi
- Informasi lengkap tentang sekolah

### 2. Informasi Akademik
- Kurikulum Pembelajaran
- Data Kelas
- Jadwal Pelajaran
- Kalender Akademik
- Ekstrakurikuler

### 3. PPDB Online (Penerimaan Peserta Didik Baru)
- Form pendaftaran online multi-step
- Upload dokumen (KK, Akta, Ijazah, Foto)
- Cetak bukti pendaftaran
- Tracking status pendaftaran
- Notifikasi email otomatis

### 4. Data Guru & Tenaga Pendidik
- Profil lengkap guru dengan foto
- Mata pelajaran yang diampu
- Kualifikasi pendidikan
- Informasi kontak

### 5. Berita & Pengumuman
- Sistem posting berita
- Kategori pengumuman
- Tampilan card modern
- Share ke media sosial

### 6. Galeri Foto & Video
- Album foto kegiatan
- Dokumentasi acara
- Video profil/kegiatan
- Lightbox preview

### 7. Download Center
- Repository file sekolah
- Formulir, silabus, jadwal
- Panduan dan dokumen penting
- Statistik download

### 8. Prestasi & Penghargaan
- Showcase prestasi siswa
- Prestasi sekolah
- Tingkat kompetisi (Kabupaten/Provinsi/Nasional)

### 9. Kalender Kegiatan
- Kalender akademik interaktif (FullCalendar)
- Jadwal ujian, libur, dan kegiatan
- Integrasi dengan post type kegiatan

### 10. Form Kontak & Live Chat
- Form kontak untuk pertanyaan
- Integrasi WhatsApp
- Google Maps embed

### 11. Mobile Friendly
- Responsive design (Bootstrap 5)
- Optimal di smartphone, tablet, dan desktop
- Offcanvas menu untuk mobile

### 12. Portal Siswa
- Login dengan NIS/NISN
- Akses nilai dan rapor
- Data absensi
- Elearning
- Tagihan SPP

### 13. Portal Guru
- Input nilai siswa
- Upload Elearning
- Input absensi
- Jadwal mengajar
- Cetak rapor

### 14. E-Learning / LMS (Basic)
- Upload Elearning
- Kategori mata pelajaran
- Progress tracking

### 15. Sistem Pembayaran SPP Online
- Daftar tagihan SPP
- Status pembayaran
- Riwayat pembayaran
- Integrasi payment gateway (opsional)

## Teknologi

- **Framework CSS**: Bootstrap 5.3
- **Icons**: Bootstrap Icons 1.10
- **Animation**: AOS (Animate On Scroll)
- **Calendar**: FullCalendar 5.11
- **Charts**: Chart.js 3.9
- **Alerts**: SweetAlert2
- **Font**: Poppins & Open Sans (Google Fonts)

## Persyaratan Sistem

- WordPress 5.8 atau lebih tinggi
- PHP 7.4 atau lebih tinggi
- MySQL 5.6 atau lebih tinggi

## Instalasi

### 1. Instalasi Tema

#### Metode 1: Upload via WordPress Admin
1. Download file tema (`sekolah-wp-theme.zip`)
2. Login ke WordPress Admin
3. Pergi ke **Appearance > Themes > Add New > Upload Theme**
4. Pilih file zip dan klik **Install Now**
5. Aktifkan tema

#### Metode 2: Upload via FTP
1. Extract file tema
2. Upload folder `sekolah-wp-theme` ke `/wp-content/themes/`
3. Login ke WordPress Admin
4. Pergi ke **Appearance > Themes**
5. Aktifkan tema "Sekolah Pro"

### 2. Konfigurasi Awal

Setelah mengaktifkan tema:

1. **Pergi ke Sekolah > Pengaturan**
   - Isi data identitas sekolah (NPSN, NSS, Akreditasi)
   - Isi data kontak (Alamat, Telepon, Email, WhatsApp)
   - Konfigurasi media sosial
   - Atur pengaturan PPDB

2. **Buat Halaman Utama**
   - Buat halaman baru dengan judul "Beranda"
   - Atur sebagai **Homepage** di **Settings > Reading**

3. **Buat Menu Navigasi**
   - Pergi ke **Appearance > Menus**
   - Buat menu baru dan tambahkan item
   - Atur lokasi menu sebagai "Primary Menu"

4. **Tambahkan Widget**
   - Pergi ke **Appearance > Widgets**
   - Tambahkan widget ke sidebar dan footer

### 3. Setup Custom Post Types

Tema ini menggunakan beberapa custom post types:

#### Guru
- Pergi ke **Guru & Staff > Tambah Guru**
- Isi detail guru (NIP, Jabatan, Pendidikan, dll)
- Upload foto guru
- Pilih mata pelajaran

#### Pengumuman
- Pergi ke **Pengumuman > Tambah Pengumuman**
- Buat pengumuman penting untuk siswa/orangtua

#### Prestasi
- Pergi ke **Prestasi > Tambah Prestasi**
- Input data prestasi siswa/sekolah
- Pilih tingkat prestasi

#### Galeri
- Pergi ke **Galeri > Tambah Album**
- Upload foto kegiatan
- Pilih/kategori album

#### Download
- Pergi ke **Download Center > Tambah File**
- Upload file atau masukkan URL
- Pilih kategori file

#### Kegiatan (Kalender)
- Pergi ke **Kalender Kegiatan > Tambah Kegiatan**
- Input tanggal, waktu, dan lokasi
- Data akan muncul di kalender

### 4. Setup PPDB Online

1. **Aktifkan PPDB**
   - Pergi ke **Sekolah > Pengaturan > Tab PPDB**
   - Ubah status menjadi "Dibuka"
   - Atur tanggal mulai dan selesai

2. **Buat Halaman PPDB**
   - Buat halaman baru
   - Pilih template "PPDB Online"
   - Publish halaman

3. **Konfigurasi Email**
   - Install plugin SMTP (rekomendasi: WP Mail SMTP)
   - Konfigurasi pengiriman email untuk notifikasi

### 5. Setup Portal Siswa & Guru

#### Portal Siswa
1. Buat halaman baru dengan template "Portal Siswa"
2. Buat user role "siswa" (otomatis dibuat saat tema aktif)
3. Tambahkan user siswa dengan role "siswa"

#### Portal Guru
1. Buat halaman baru dengan template "Portal Guru"
2. Buat user role "guru" (otomatis dibuat saat tema aktif)
3. Tambahkan user guru dengan role "guru"

## Struktur Folder

```
sekolah-wp-theme/
├── assets/
│   ├── css/
│   │   └── admin.css
│   ├── js/
│   │   ├── main.js
│   │   ├── portal.js
│   │   └── ppdb.js
│   ├── images/
│   └── fonts/
├── inc/
│   └── (helper functions)
├── template-parts/
│   ├── content/
│   ├── header/
│   ├── footer/
│   └── sidebar/
├── page-templates/
│   ├── ppdb.php
│   ├── portal-siswa.php
│   └── portal-guru.php
├── admin/
│   ├── dashboard.php
│   └── settings.php
├── portal/
│   ├── siswa/
│   └── guru/
├── languages/
├── style.css
├── functions.php
├── index.php
├── header.php
├── footer.php
├── sidebar.php
├── page.php
├── single.php
├── archive.php
├── screenshot.png
└── README.md
```

## Customization

### Mengubah Warna Tema

Edit file `style.css` dan ubah variabel CSS:

```css
:root {
    --primary-color: #1e40af;    /* Ubah warna utama */
    --secondary-color: #059669;  /* Ubah warna sekunder */
}
```

### Menambah Custom CSS

1. Pergi ke **Appearance > Customize > Additional CSS**
2. Tambahkan kode CSS custom Anda

### Mengubah Logo

1. Pergi ke **Appearance > Customize > Site Identity**
2. Upload logo sekolah
3. Rekomendasi ukuran: 200x200px

## Shortcodes

Tema ini menyediakan beberapa shortcodes:

### [sekolah_stats]
Menampilkan statistik sekolah

### [sekolah_guru count="4"]
Menampilkan daftar guru

### [sekolah_prestasi count="6"]
Menampilkan prestasi terbaru

### [sekolah_berita count="3"]
Menampilkan berita terbaru

### [sekolah_pengumuman count="5"]
Menampilkan pengumuman

## Hooks & Filters

### Actions

```php
// Sebelum header
do_action('sekolah_before_header');

// Setelah header
do_action('sekolah_after_header');

// Sebelum footer
do_action('sekolah_before_footer');

// Setelah footer
do_action('sekolah_after_footer');
```

### Filters

```php
// Filter statistik
$stats = apply_filters('sekolah_statistics', $stats);

// Filter jumlah post per halaman
$posts_per_page = apply_filters('sekolah_posts_per_page', 10);
```

## Troubleshooting

### Kalender Tidak Muncul
- Pastikan FullCalendar JS ter-load dengan benar
- Cek console browser untuk error JavaScript

### PPDB Form Error
- Pastikan nonce field ada di form
- Cek permission folder upload

### Portal Tidak Bisa Diakses
- Pastikan user sudah login
- Cek user role (siswa/guru)
- Pastikan halaman menggunakan template yang benar

### Email Notifikasi Tidak Terkirim
- Install dan konfigurasi plugin WP Mail SMTP
- Cek spam folder
- Verifikasi pengaturan email server

## Changelog

### Version 1.0.0
- Initial release
- Fitur PPDB Online
- Portal Siswa & Guru
- Kalender Akademik
- Galeri & Download Center

## Support

Untuk bantuan dan support:
- Email: support@sekolahpro.com
- Website: https://sekolahpro.com
- Dokumentasi: https://docs.sekolahpro.com

## License

This theme is licensed under GPL v2 or later.

## Credits

- Bootstrap 5 - https://getbootstrap.com
- Bootstrap Icons - https://icons.getbootstrap.com
- AOS Animation - https://michalsnik.github.io/aos/
- FullCalendar - https://fullcalendar.io
- Chart.js - https://www.chartjs.org
- SweetAlert2 - https://sweetalert2.github.io

---

**Sekolah Pro Theme** - WordPress Theme for Schools
© 2024 Sekolah Pro Team. All Rights Reserved.

