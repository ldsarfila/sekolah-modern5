# Dokumentasi Fitur Import/Export Data Siswa

## Pengenalan
Fitur Import/Export Data Siswa memungkinkan guru untuk mengekspor daftar siswa dalam format Excel atau CSV, serta mengimpor data siswa dari file terstruktur. Fitur ini tersedia di halaman **Data Siswa** di Portal Guru.

## Lokasi Fitur
- **Menu**: Portal Guru → Data Siswa
- **URL**: `/data-siswa/`
- **File Utama**: `page-templates/data-siswa.php`

## Komponen Fitur

### 1. Tombol Export
**Lokasi**: Bagian atas halaman Data Siswa

**Fitur**:
- **Export ke Excel**: Mengekspor data dalam format XLSX
- **Tombol Gear (Pengaturan)**: Membuka modal pengaturan export
- **Download Template**: Mengunduh template kosong untuk referensi

**Format Yang Didukung**:
- `.xlsx` (Excel Modern) - Rekomendasi
- `.csv` (Comma/Semicolon Separated Values)

**Opsi Export**:
- Semua Kelas atau Kelas Terpilih
- Pilih kolom yang akan diexport:
  - NIS
  - Nama Siswa
  - Jenis Kelamin
  - Tanggal Lahir
  - Alamat
  - No. HP

### 2. Tombol Import
**Lokasi**: Bagian atas halaman Data Siswa

**Fitur**:
- **Import dari Excel**: Membuka modal untuk upload file
- **Download Template**: Menyediakan template standar

**Format File Didukung**:
- `.xlsx` (Excel 2007+)
- `.xls` (Excel 97-2003)
- `.csv` (Comma/Semicolon Separated Values)

**Ukuran File Maksimal**: 5 MB

**Opsi Import**:
1. **Replace** - Mengganti seluruh data lama dengan data baru
2. **Merge** - Menggabungkan data baru dengan data lama (default)
3. **Update** - Memperbarui data yang sudah ada, menambah yang baru

### 3. Modal Export Data Siswa

**Struktur Modal**:
```
┌─────────────────────────────────────┐
│ Export Data Siswa                   │
├─────────────────────────────────────┤
│ Format File:                        │
│ ○ Excel (.xlsx)  (default)          │
│ ○ CSV (.csv)                        │
│                                     │
│ Pilih Data yang Akan Diexport:      │
│ ☑ Semua Kelas                       │
│ ☐ Kelas Terpilih                    │
│                                     │
│ Kolom yang Diexport:                │
│ ☑ NIS                               │
│ ☑ Nama Siswa                        │
│ ☑ Jenis Kelamin                     │
│ ☑ Tanggal Lahir                     │
│ ☑ Alamat                            │
│ ☑ No. HP                            │
├─────────────────────────────────────┤
│ [Batal]  [Export]                   │
└─────────────────────────────────────┘
```

### 4. Modal Import Data Siswa

**Struktur Modal**:
```
┌─────────────────────────────────────┐
│ Import Data Siswa                   │
├─────────────────────────────────────┤
│ Pilih File Excel                    │
│ [Browse File...]                    │
│ Format: Excel (.xlsx, .xls) atau    │
│ CSV (.csv). Maksimal 5MB            │
│                                     │
│ Pilihan Import:                     │
│ ○ Ganti Data Lama (Replace)         │
│ ○ Gabung dengan Data Lama (Merge)   │
│ ● Perbarui Data yang Ada (Update)   │
│                                     │
│ [Preview Data]        [Help]        │
│                                     │
│ Preview Data (5 Baris Pertama)      │
│ [Tabel Preview...]                  │
├─────────────────────────────────────┤
│ [Batal]  [Preview]  [Import]        │
└─────────────────────────────────────┘
```

## Template Format File

### Format CSV
```csv
NIS;Nama Siswa;Jenis Kelamin;Tempat Lahir;Tanggal Lahir;Alamat;No. HP;Email;Kelas
10001;Ahmad Rivandi;Laki-Laki;Jakarta;2008-01-05;Jl. Merdeka No. 10;081234567890;ahmad@email.com;X IPA 1
10002;Budi Santoso;Laki-Laki;Bogor;2008-02-12;Jl. Sudirman No. 20;081987654321;budi@email.com;X IPA 1
```

**Note**: Gunakan semicolon (;) sebagai pemisah untuk Excel lebih kompatibel.

### Format XLSX
Gunakan aplikasi seperti:
- Microsoft Excel
- Google Sheets
- LibreOffice Calc

Struktur kolom sama dengan CSV

## Cara Penggunaan

### Export Data
1. Buka halaman **Data Siswa** di Portal Guru
2. Klik tombol **Export ke Excel** atau **Export ke Excel** (dengan gear)
3. Jika menggunakan tombol gear, atur pengaturan:
   - Pilih format (Excel/CSV)
   - Pilih jenis data (Semua/Terpilih)
   - Pilih kolom yang akan diexport
4. Klik **Export** untuk mengunduh file
5. File akan tersimpan dengan nama: `data-siswa-YYYY-MM-DD-HH-MM-SS.xlsx`

### Import Data
1. Buka halaman **Data Siswa** di Portal Guru
2. Klik tombol **Import dari Excel**
3. Pada modal import:
   - Klik **Browse** untuk memilih file
   - Pilih file Excel atau CSV
4. (Opsional) Klik **Preview** untuk melihat data sebelum import
5. Pilih opsi import (Replace/Merge/Update)
6. Klik **Import** untuk memulai proses
7. Tunggu notifikasi keberhasilan

### Download Template
1. Klik tombol **Template** untuk mengunduh template
2. Template akan tersimpan dengan nama: `template-siswa.csv`
3. Gunakan sebagai referensi untuk struktur data yang benar

## File-File Terkait

### Backend (PHP)
- **File Handler**: `includes/import-export-data.php`
  - Class: `Student_Import_Export`
  - AJAX Actions:
    - `wp_ajax_export_siswa`
    - `wp_ajax_import_siswa`
    - `wp_ajax_download_template`
    - `wp_ajax_preview_import`

### Frontend (JavaScript)
- **File Script**: `assets/js/import-export.js`
  - Fungsi: `initExportFeature()`
  - Fungsi: `initImportFeature()`
  - Fungsi: `initTemplateDownload()`
  - Fungsi: `performExport()`
  - Fungsi: `performImport()`
  - Fungsi: `performPreview()`
  - Fungsi: `downloadTemplate()`

### Template/View
- **File Template**: `page-templates/data-siswa.php`
  - Modal Export
  - Modal Import
  - Inline JavaScript untuk handler

### Parent Theme
- **File Functions**: `functions.php`
  - Enqueue scripts
  - Localize AJAX variables

## Keamanan

### AJAX Nonce Protection
Semua AJAX request dilindungi dengan WordPress nonce:
```php
check_ajax_referer('siswa_nonce', 'nonce');
```

### User Capability Check
Hanya user dengan capability `edit_posts` (Admin/Guru) yang dapat:
- Export data siswa
- Import data siswa
- Download template

```php
if (!current_user_can('edit_posts')) {
    wp_send_json_error('Unauthorized');
}
```

### File Validation
- **Tipe File**: Hanya CSV, XLSX, XLS yang diizinkan
- **Ukuran File**: Maksimal 5 MB
- **Charset**: UTF-8 dengan BOM untuk CSV

## Troubleshooting

### Masalah: File Excel tidak dapat dibaca
**Solusi**:
- Pastikan file dalam format XLSX (bukan XLS lama)
- Gunakan template yang disediakan
- Simpan file dalam format UTF-8

### Masalah: Impor gagal dengan pesan "Format tidak didukung"
**Solusi**:
- Periksa ekstensi file (.csv, .xlsx, .xls)
- Ukuran file tidak lebih dari 5 MB
- Download dan gunakan template yang benar

### Masalah: Data tidak sesuai setelah import
**Solusi**:
- Gunakan opsi "Preview" sebelum import
- Pastikan urutan kolom sesuai template
- Periksa pemisah data (semicolon untuk CSV)

## Roadmap Pengembangan

### Versi 1.1 (Planned)
- [ ] Support untuk import data multiple sheets
- [ ] Export ke PDF
- [ ] Mapping kolom custom saat import
- [ ] Validasi data dengan rules

### Versi 1.2 (Planned)
- [ ] Batch import dengan progress indicator
- [ ] Scheduled auto export
- [ ] History log untuk setiap import/export
- [ ] Export template dengan formatasi

### Versi 2.0 (Planned)
- [ ] Integration dengan sistem database luar
- [ ] Cloud sync untuk data siswa
- [ ] Real-time collaboration
- [ ] Advanced filtering & sorting

## API Reference

### AJAX Export
```javascript
POST /wp-admin/admin-ajax.php
action: export_siswa
Parameters:
  - nonce: string
  - format: 'excel' | 'csv'
  - kelas: string
  - columns: string[]
```

### AJAX Import
```javascript
POST /wp-admin/admin-ajax.php
action: import_siswa
Parameters:
  - nonce: string
  - file: File object
  - option: 'replace' | 'merge' | 'update'
```

### AJAX Template Download
```javascript
POST /wp-admin/admin-ajax.php
action: download_template
Parameters:
  - nonce: string
```

### AJAX Preview Import
```javascript
POST /wp-admin/admin-ajax.php
action: preview_import
Parameters:
  - nonce: string
  - file: File object
```

## Support & Feedback
Untuk pertanyaan atau feedback, hubungi tim development Sekolah Pro.

---
**Last Updated**: 2024
**Version**: 1.0.0
**Author**: Sekolah Pro Dev Team
