# Integrasi Portal Siswa & Portal Guru
**Status: ✅ FULLY INTEGRATED**

Dokumentasi lengkap tentang bagaimana Portal Siswa dan Portal Guru terhubung melalui database.

---

## 📊 Arsitektur Integrasi

```
┌─────────────────────┐          ┌──────────────────┐
│   PORTAL GURU       │          │   PORTAL SISWA   │
│   (Teacher)         │          │   (Student)      │
├─────────────────────┤          ├──────────────────┤
│ Input Nilai        │ ─────→    │ Nilai Siswa      │
│ Input Absensi      │ ─────→    │ Absensi Siswa    │
│ Upload Materi      │ ─────→    │ Materi Pelajaran │
│ Jadwal Mengajar    │ ─────→    │ Jadwal Pelajaran │
└─────────────────────┘          └──────────────────┘
          │                               ▲
          └───────── DATABASE ────────────┘
       (wp_sekolah_* tables)
```

---

## 🔗 Data Flow Integrasi

### 1. **Data Siswa**

**Guru Input → Database → Siswa View**

- Guru menambah siswa di Portal Guru → Nilai Siswa → Form Tambah Siswa
  - Data disimpan ke table: `wp_sekolah_siswa`
  - Kolom: NIS, nama_siswa, jenis_kelamin, kelas, dll

- Siswa login ke Portal Siswa
  - user_id link otomatis dengan NIS di table siswa
  - Sistem menampilkan nama siswa, kelas, dan rekapan data

### 2. **Nilai Siswa**

**Guru Input Nilai → Database → Siswa View Nilai**

**Guru Side (input-nilai.php):**
1. Guru memilih kelas → Load daftar siswa dari DB (AJAX: `load_siswa_list`)
2. Input nilai untuk setiap siswa (Tugas, UH, UTS, UAS)
3. Submit form → AJAX: `simpan_nilai`
   - Data masuk ke table: `wp_sekolah_nilai_siswa`
   - CRUD: INSERT (jika baru) / UPDATE (jika sudah ada)

**Student Side (nilai-siswa.php):**
1. Student login → Sistem ambil user_id
2. Query DB: Cari NIS berdasarkan user_id
3. Load nilai dari `wp_sekolah_nilai_siswa` WHERE NIS = student's NIS
4. Display:
   - Tabel nilai per mata pelajaran
   - Grade otomatis (A/B/C/D)
   - Rata-rata nilai otomatis dihitung
   - Nilai tertinggi & terendah dari semua mata pelajaran

**AJAX Handler:** `/wp-admin/admin-ajax.php?action=load_nilai_student`

### 3. **Absensi Siswa**

**Guru Input Absensi → Database → Siswa View Absensi**

**Guru Side (input-absensi.php):**
1. Guru pilih kelas → Load daftar siswa (AJAX: `load_siswa_list`)
2. Input status kehadiran per siswa (Hadir/Sakit/Izin/Alfa)
3. Submit → AJAX: `simpan_absensi`
   - Data masuk ke table: `wp_sekolah_absensi_siswa`
   - Unique constraint: (NIS, tanggal, guru_id) - cegah duplikat

**Student Side (absensi-siswa.php):**
1. Student login
2. Pilih bulan → Load absensi dari DB
3. Display:
   - Riwayat absensi per tanggal
   - Count otomatis: Hadir, Sakit, Izin, Alfa
   - Persentase kehadiran

**AJAX Handler:** `/wp-admin/admin-ajax.php?action=load_absensi_student`

### 4. **Elearning**

**Guru Upload Materi → Database → Siswa Download Materi**

**Guru Side (upload-materi.php):**
- Guru upload file materi
- Data disimpan ke table: `wp_sekolah_materi_pembelajaran`
- Kolom: judul, deskripsi, file_path, kelas, mata_pelajaran, tanggal_upload

**Student Side (materi-pembelajaran.php):**
1. Student login
2. Sistem ambil kelas dari siswa table
3. Load materi dari DB WHERE kelas = student's class
4. Display:
   - Card per materi dengan icon tipe file
   - Filter by mata pelajaran
   - Download link

**AJAX Handler:** `/wp-admin/admin-ajax.php?action=load_materi_student`

### 5. **Jadwal Pelajaran**

**Guru Input Jadwal → Database → Siswa View Jadwal**

**Guru Side (jadwal-mengajar.php):**
1. Guru input jadwal (hari, jam, kelas, mata pelajaran)
2. Submit → AJAX: `tambah_jadwal`
   - Data masuk ke table: `wp_sekolah_jadwal_mengajar`
   - guru_id otomatis dari current_user_id()

**Student Side (jadwal-pelajaran.php):**
1. Student login
2. Load student data (user_id → siswa table → kelas)
3. Load jadwal dari DB WHERE kelas = student's class
4. Display:
   - Tabel jadwal per jam (07:00-08:30, 08:30-10:00, dll)
   - Kolom: Senin-Jumat
   - Mata pelajaran & ruang per jam

**AJAX Handler:** `/wp-admin/admin-ajax.php?action=load_jadwal_siswa`

---

## 📋 Tabel Database & Relasi

### 1. **wp_sekolah_siswa** (Student Master Data)
```sql
- id (PK)
- NIS (Unique) ← Identitas unik siswa
- user_id (FK) ← Link ke WordPress user
- nama_siswa
- jenis_kelamin
- kelas ← Relasi ke nilai, absensi, jadwal, materi
- created_at, updated_at
```

### 2. **wp_sekolah_nilai_siswa** (Grades)
```sql
- id (PK)
- NIS (FK) → wp_sekolah_siswa
- guru_id (FK) → wp_users (teacher yang input)
- mata_pelajaran
- nilai_tugas, nilai_harian, nilai_uts, nilai_uas (floats)
- nilai_akhir (dihitung otomatis)
- semester, tahun_ajaran
```

### 3. **wp_sekolah_absensi_siswa** (Attendance)
```sql
- id (PK)
- NIS (FK) → wp_sekolah_siswa
- guru_id (FK) → wp_users
- tanggal (date)
- kelas
- status (Hadir/Sakit/Izin/Alfa)
- keterangan
- UNIQUE (NIS, tanggal, guru_id) ← Cegah duplikat
```

### 4. **wp_sekolah_jadwal_mengajar** (Schedule)
```sql
- id (PK)
- guru_id (FK) → wp_users
- hari (Senin-Jumat)
- tanggal (date)
- jam_mulai, jam_selesai (time)
- kelas ← Student lihat jadwal by kelas mereka
- mata_pelajaran
- ruang
```

### 5. **wp_sekolah_materi_pembelajaran** (Learning Materials)
```sql
- id (PK)
- guru_id (FK) → wp_users
- kelas ← Student lihat materi by kelas mereka
- mata_pelajaran
- judul, deskripsi
- file_path (absolute/relative path to file)
- tanggal_upload
```

---

## 🔐 Security & Authorization

### Role-Based Access Control:

**Portal Guru:**
- Hanya role `guru` atau `administrator` yang bisa akses
- Guru hanya bisa edit/delete data mereka sendiri (via guru_id check)

**Portal Siswa:**
- Hanya role `siswa` atau `administrator` yang bisa akses
- Student hanya lihat data mereka sendiri (user_id = logged in user)

### AJAX Security:

Semua AJAX handler (load, save, delete):
1. Check `is_user_logged_in()`
2. Verify nonce dengan `wp_verify_nonce()`
3. Check user capabilities
4. Sanitize input: `sanitize_text_field()`, `sanitize_textarea_field()`

---

## 📡 AJAX Endpoints

### Student-Side Endpoints:

| Action | File | Params | Response |
|--------|------|--------|----------|
| `load_nilai_student` | nilai-siswa.php | semester | { nilai[], siswa } |
| `load_absensi_student` | absensi-siswa.php | bulan | { absensi[], stats } |
| `load_materi_student` | materi-pembelajaran.php | mapel | { materi[] } |
| `load_siswa_student` | jadwal-pelajaran.php | - | { siswa } |
| `load_jadwal_siswa` | jadwal-pelajaran.php | kelas | { jadwal[] } |

### Teacher-Side Endpoints:

| Action | File | Params | Response |
|--------|------|--------|----------|
| `load_siswa_list` | input-nilai.php | kelas | { siswa[] } |
| `simpan_nilai` | input-nilai.php | nilai_data | { message } |
| `simpan_absensi` | input-absensi.php | absensi_data | { message } |
| `tambah_jadwal` | jadwal-mengajar.php | jam, kelas, mapel | { id, message } |
| `hapus_jadwal` | jadwal-mengajar.php | jadwal_id | { message } |

---

## 🎯 Use Case Scenarios

### Scenario 1: Teacher Inputs Grade → Student Sees Grade

**Step by Step:**

1. **Teacher (Guru)** login ke Portal Guru
2. Buka "Input Nilai" page
3. Pilih Kelas: "X IPA 1" → AJAX load siswa di kelas itu
4. Isi nilai untuk setiap siswa (Math: 85, 90, 92, 95)
5. Click "Simpan Nilai" → AJAX send to `simpan_nilai` endpoint
6. Database: INSERT ke `wp_sekolah_nilai_siswa`
   ```
   NIS: 10001, guru_id: 5, mata_pelajaran: Matematika, 
   nilai_tugas: 85, nilai_harian: 90, nilai_uts: 92, nilai_uas: 95
   ```

7. **Student (Siswa)** login ke Portal Siswa
8. Buka "Nilai" page
9. Sistem auto-load:
   - Query: SELECT * FROM wp_sekolah_nilai_siswa WHERE NIS = '10001' AND semester = 1
   - Result: Matematika | Tugas: 85 | UH: 90 | UTS: 92 | UAS: 95 | Akhir: 89.5 | Grade: A
10. Student bisa lihat nilai mereka real-time

### Scenario 2: Teacher Takes Attendance → Student Sees Attendance

1. Teacher open "Input Absensi"
2. Pilih kelas, tanggal
3. Centang status untuk setiap siswa (Hadir/Sakit/Alfa)
4. Submit → AJAX to `simpan_absensi`
5. Database: INSERT/UPDATE `wp_sekolah_absensi_siswa`
6. Student login "Absensi" page
7. Pilih bulan → AJAX load absensi
8. Result: Table dengan date, status, stats (28 Hadir, 1 Sakit, 1 Alfa)

### Scenario 3: Teacher Uploads Material → Student Downloads

1. Teacher upload file materi (PDF/PPTX)
2. Fill: judul, kelas, mata_pelajaran
3. Submit → file saved to storage, DB insert to `wp_sekolah_materi_pembelajaran`
4. Student in materi page → auto-load semua materi for their class
5. Student bisa download atau lihat preview

---

## 🚀 Feature Completeness

### ✅ COMPLETED:
- [x] Database schema dengan foreign keys & indexes
- [x] User-to-Student linking (user_id ← NIS)
- [x] Value input form (Guru) dengan AJAX save
- [x] Attendance input form (Guru) dengan AJAX save
- [x] Nilai display (Student) dari database
- [x] Absensi display (Student) dari database
- [x] Materi display (Student) dari database
- [x] Jadwal display (Student) per class
- [x] Security: Role-based, nonce, sanitization
- [x] Filters: By semester, by month, by subject

### 📋 FUTURE ENHANCEMENTS:
- [ ] Edit & delete nilai by teacher
- [ ] Export rapor to PDF
- [ ] Parent access to student-portal (parent role)
- [ ] Real-time notifications (nilai uploaded)
- [ ] Mobile app API
- [ ] Analytics & dashboard for admin
- [ ] SMS reminder untuk absensi

---

## 🔧 Testing Checklist

### Guru Side Testing:

- [ ] Login as guru → Portal Guru loads OK
- [ ] Add 5 siswa via form → Check database
- [ ] Input nilai untuk kelas X-IPA-1 → Check DB insert
- [ ] Change nilai → Check DB update
- [ ] Input absensi → Check DB insert
- [ ] Upload materi → File saves & DB records

### Siswa Side Testing:

- [ ] Login as siswa → Portal Siswa loads OK
- [ ] Click "Nilai" → Load nilai automatically
- [ ] Change semester filter → Nilai berubah
- [ ] Click "Absensi" → Load absensi automatically
- [ ] Click "Materi" → Load materi for my class
- [ ] Click "Jadwal" → Show jadwal for my class

---

## 📞 Support & Troubleshooting

**Issue: Student doesn't see any nilai**
- Check: Is user_id linked to NIS in siswa table?
- Solution: Manually update: `UPDATE wp_sekolah_siswa SET user_id = X WHERE NIS = 'YYYY'`

**Issue: AJAX load_nilai_student returns 404**
- Check: Is action registered in ajax-handlers.php?
- Check: Is nonce passed correctly?
- Check: Is sekolahAjax.ajaxurl available in script?

**Issue: Nilai not saving**
- Check: Is form data correct?
- Check: Is nonce valid?
- Check: Database permissions OK?
- Check: Browser console for JS errors

**Issue: Student sees other student's data**
- Check: AJAX endpoints verify user_id ownership
- Solution: Add WHERE user_id = %d checks

---

## 📊 Database Status

- **Tables Created:** 5 (siswa, jadwal_mengajar, nilai_siswa, absensi_siswa, materi_pembelajaran)
- **Initial Data:** 35 siswa seeded on theme activation
- **Relationships:** NIS (PK), user_id (FK), guru_id (FK), kelas (GROUP)
- **Indexes:** kelas, tanggal, guru_id, user_id
- **Constraints:** UNIQUE(NIS), UNIQUE(NIS, tanggal, guru_id) for absensi

---

**Last Updated:** February 21, 2026  
**Integration Status:** ✅ FULLY OPERATIONAL
