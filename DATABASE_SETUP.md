# Database Setup - Sekolah Modern Theme

## Overview
Sistem database telah diintegrasikan ke WordPress dengan custom tables untuk menyimpan semua data riil:
- Data Siswa
- Jadwal Mengajar
- Nilai Siswa
- Absensi Siswa
- Elearning

## Database Tables

### 1. wp_sekolah_siswa
Table untuk menyimpan data siswa
```sql
- id (Primary Key)
- NIS (Unique)
- nama_siswa
- jenis_kelamin
- tempat_lahir
- tanggal_lahir
- alamat
- no_hp
- kelas
- status
- created_at
- updated_at
```

### 2. wp_sekolah_jadwal_mengajar
Table untuk menyimpan jadwal mengajar guru
```sql
- id (Primary Key)
- guru_id (Foreign Key to wp_users)
- hari
- tanggal
- jam_mulai
- jam_selesai
- kelas
- mata_pelajaran
- ruang
- keterangan
- status
- created_at
- updated_at
```

### 3. wp_sekolah_nilai_siswa
Table untuk menyimpan nilai siswa
```sql
- id (Primary Key)
- NIS (Foreign Key)
- guru_id (Foreign Key)
- kelas
- mata_pelajaran
- nilai_harian
- nilai_tugas
- nilai_uts
- nilai_uas
- nilai_akhir
- keterangan
- semester
- tahun_ajaran
- created_at
- updated_at
```

### 4. wp_sekolah_absensi_siswa
Table untuk menyimpan absensi siswa
```sql
- id (Primary Key)
- NIS (Foreign Key)
- guru_id (Foreign Key)
- tanggal
- kelas
- status (Hadir, Sakit, Izin, Alfa)
- keterangan
- created_at
```

### 5. wp_sekolah_materi_pembelajaran
Table untuk menyimpan elearning dan materi pembelajaran
```sql
- id (Primary Key)
- guru_id (Foreign Key)
- kelas
- mata_pelajaran
- judul
- deskripsi
- file_path
- file_type
- file_size
- tanggal_upload
- status
- created_at
- updated_at
```

## Cara Kerja

### 1. Setup Awal
Tables akan otomatis dibuat saat theme diaktifkan dengan menjalankan:
- `sekolah_create_tables()` dari `includes/database-setup.php`
- 35 data siswa default akan diinsert secara otomatis

### 2. Simpan Data via AJAX
Semua form submissions akan dikirim ke server via AJAX:

**Tambah Siswa:**
```javascript
POST /wp-admin/admin-ajax.php?action=tambah_siswa
{
  nonce: string,
  NIS: string,
  nama_siswa: string,
  jenis_kelamin: string,
  tempat_lahir: string,
  tanggal_lahir: date,
  alamat: string,
  no_hp: string,
  kelas: string
}
```

**Tambah Jadwal:**
```javascript
POST /wp-admin/admin-ajax.php?action=tambah_jadwal
{
  nonce: string,
  hari: string,
  tanggal: date,
  jam: string (HH:MM - HH:MM),
  kelas: string,
  mata_pelajaran: string,
  ruang: string,
  keterangan: string
}
```

**Simpan Nilai:**
```javascript
POST /wp-admin/admin-ajax.php?action=simpan_nilai
{
  nonce: string,
  nilai_data: JSON (NIS => {harian, tugas, uts, uas}),
  kelas: string,
  mata_pelajaran: string
}
```

**Simpan Absensi:**
```javascript
POST /wp-admin/admin-ajax.php?action=simpan_absensi
{
  nonce: string,
  absensi_data: JSON (NIS => status),
  tanggal: date,
  kelas: string
}
```

### 3. Handler AJAX
Semua handler terletak di `includes/ajax-handlers.php`:
- `sekolah_ajax_tambah_siswa()` - Tambah siswa baru
- `sekolah_ajax_load_siswa_list()` - Load daftar siswa
- `sekolah_ajax_tambah_jadwal()` - Tambah jadwal mengajar
- `sekolah_ajax_load_jadwal()` - Load jadwal guru
- `sekolah_ajax_hapus_jadwal()` - Hapus jadwal
- `sekolah_ajax_simpan_nilai()` - Simpan nilai siswa
- `sekolah_ajax_simpan_absensi()` - Simpan absensi siswa

## Flow Data

### Input Siswa
```
Form Input → validate → prepare FormData → fetch AJAX → sekolah_ajax_tambah_siswa() 
→ wpdb->insert() → Response JSON → refresh UI
```

### Input Jadwal
```
Form Jadwal → validate → prepare FormData → fetch AJAX → sekolah_ajax_tambah_jadwal() 
→ parse jam → wpdb->insert() → Response JSON → display table
```

### Input Nilai
```
Form Nilai (spreadsheet) → collect data → prepare JSON → fetch AJAX → sekolah_ajax_simpan_nilai() 
→ loop & calculate rata-rata → wpdb->insert/update → Response JSON
```

## Security Features

1. **Nonce Verification**
   - Setiap AJAX request harus include nonce token
   - Nonce diverifikasi dengan `wp_verify_nonce()`

2. **User Capabilities**
   - Tambah siswa: Admin atau guru yang authorized
   - Edit jadwal: Hanya guru yang owns jadwal
   - Simpan nilai: Hanya guru yang authorized

3. **Data Sanitization**
   - Input sanitized dengan `sanitize_text_field()`
   - Textarea dengan `sanitize_textarea_field()`
   - Prepared statements untuk mencegah SQL injection

## Migrasi dari localStorage

Jika data sebelumnya ada di localStorage, bisa di-migrate:

```javascript
const siswaData = JSON.parse(localStorage.getItem('siswaData'));
siswaData.forEach(s => {
  // Send ke AJAX handler
  fetch(sekolahAjax.ajaxurl, {
    method: 'POST',
    body: formData // dari data siswa
  });
});
```

## Testing

### Test Tambah Siswa
1. Login sebagai Admin/Guru
2. Buka Portal Guru → Data Siswa
3. Isi form "Tambah Siswa"
4. Klik "Tambah Siswa"
5. Cek database: `SELECT * FROM wp_sekolah_siswa WHERE NIS = 'xxxxx'`

### Test Tambah Jadwal
1. Login sebagai Guru
2. Buka Portal Guru → Jadwal Mengajar
3. Isi form "Tambah Jadwal"
4. Klik "Tambah Jadwal"
5. Cek database: `SELECT * FROM wp_sekolah_jadwal_mengajar WHERE guru_id = xxx`

### Test Simpan Nilai
1. Login sebagai Guru
2. Buka Portal Guru → Data Siswa
3. Pilih kelas
4. Isi form "Input Nilai Siswa"
5. Klik "Simpan Nilai"
6. Cek database: `SELECT * FROM wp_sekolah_nilai_siswa WHERE guru_id = xxx`

## Performance Optimization

- Indexed columns: NIS, guru_id, kelas, tanggal, tahun_ajaran
- Unique constraint pada NIS untuk mencegah duplikat
- Unique constraint pada absensi (NIS + tanggal + guru_id)

## Future Enhancements

1. Backup database otomatis
2. Export to Excel/PDF
3. API REST untuk mobile app
4. Caching dengan WordPress transients
5. Audit trail untuk setiap perubahan data
6. Multi-semester support
7. Rekap nilai otomatis
