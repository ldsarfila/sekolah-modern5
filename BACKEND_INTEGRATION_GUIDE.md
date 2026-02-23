# Backend Integration Guide - SMP System

Dokumentasi lengkap untuk integrasi frontend dengan backend database pada sistem SMP.

## 📋 Overview

Sistem telah diintegrasikan penuh dari format SMA (X-XII dengan jurusan) ke format SMP (VII-IX tanpa jurusan). Semua template frontend terhubung dengan database backend melalui WordPress query functions.

## 🎯 Class Format Validation

### Valid SMP Classes
```
VII-A, VII-B, VII-C
VIII-A, VIII-B, VIII-C
IX-A, IX-B, IX-C
```

### Helper Functions

#### `sekolah_get_valid_classes()`
Mengembalikan array semua kelas SMP yang valid.

```php
$classes = sekolah_get_valid_classes();
// Returns: ['VII-A', 'VII-B', 'VII-C', ..., 'IX-C']
```

#### `sekolah_normalize_class($kelas)`
Mengkonversi dan menormalkan format kelas dari berbagai format ke SMP format.

```php
// Konversi otomatis dari format lama
sekolah_normalize_class('X-IPA-1');  // → 'VII-A'
sekolah_normalize_class('XI-IPS-2'); // → 'VIII-A'
sekolah_normalize_class('XII-AGAMA'); // → 'IX-C'

// Sudah valid format
sekolah_normalize_class('VII-A');    // → 'VII-A'
```

#### `sekolah_is_valid_class($kelas)`
Memvalidasi apakah kelas sudah dalam format SMP yang benar.

```php
if (sekolah_is_valid_class($student_class)) {
    // Kelas valid, lanjutkan proses
}
```

#### `sekolah_get_class_level($kelas)`
Mendapatkan tingkat kelas (Kelas VII, VIII, atau IX).

```php
echo sekolah_get_class_level('VII-A');   // → 'Kelas VII'
echo sekolah_get_class_level('IX-C');    // → 'Kelas IX'
```

#### `sekolah_get_class_letter($kelas)`
Mendapatkan huruf kelas (A, B, atau C).

```php
echo sekolah_get_class_letter('VII-A');   // → 'A'
echo sekolah_get_class_letter('VIII-C');  // → 'C'
```

---

## 🔄 Data Migration

### Migrate Old SMA Data to SMP

Jika ada data lama dalam format SMA, gunakan function ini untuk melakukan migrasi:

```php
$result = sekolah_migrate_classes_sma_to_smp();
// Returns:
// [
//   'status' => 'success',
//   'message' => 'Migration completed: X records updated, Y errors',
//   'updated' => numeric,
//   'errors' => numeric
// ]
```

### AJAX Migration Endpoint

Untuk migrasi via admin interface:

```javascript
jQuery.ajax({
    url: ajaxurl,
    type: 'POST',
    data: {
        action: 'sekolah_migrate_classes',
        _ajax_nonce: sekolah_nonce
    },
    success: function(response) {
        if (response.success) {
            console.log('Migration: ' + response.data.message);
        }
    }
});
```

### Migration Mapping (SMA → SMP)

| SMA Format | SMP Format |
|-----------|-----------|
| X-IPA-1, X-IPA-2 | VII-A, VII-B |
| X-IPS-1 | VII-C |
| XI-IPA-1, XI-IPA-2 | VIII-A, VIII-B |
| XI-IPS-1 | VIII-C |
| XII-IPA-1, XII-IPA-2 | IX-A, IX-B |
| XII-IPS-1 | IX-C |

---

## 📊 Database Structure

### `wp_sekolah_siswa` Table

```sql
CREATE TABLE wp_sekolah_siswa (
    id INT PRIMARY KEY,
    NIS VARCHAR(20) UNIQUE,
    nama_siswa VARCHAR(100),
    jenis_kelamin VARCHAR(20),
    kelas VARCHAR(10),           -- Format: VII-A, VIII-B, IX-C
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    alamat TEXT,
    no_hp VARCHAR(20),
    status VARCHAR(20)
);
```

---

## 🔗 Frontend Integration Points

### Kelas (Classes List)

**File:** `page-templates/kelas.php`

Query database untuk daftar kelas:

```php
global $wpdb;
$table_siswa = $wpdb->prefix . 'sekolah_siswa';

// Get all classes
$kelas_list = $wpdb->get_results(
    "SELECT DISTINCT kelas FROM $table_siswa 
     WHERE kelas IS NOT NULL AND kelas != '' 
     ORDER BY kelas"
);

// Count students per class
foreach ($kelas_list as $kelas) {
    $count = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table_siswa WHERE kelas = %s",
            $kelas->kelas
        )
    );
}
```

**Features:**
- ✅ Dynamic class listing dari database
- ✅ Student count per class
- ✅ Teacher assignment (wali kelas) mapping
- ✅ Grouped by grade level (VII, VIII, IX)
- ✅ Fallback ke hardcoded data jika DB kosong

### Jadwal Pelajaran (Schedule)

**File:** `page-templates/jadwal-pelajaran.php`

- ✅ Filter dropdown dengan 9 kelas SMP
- ✅ Dual-mode: Public + Student Portal
- ✅ Ready untuk dynamic schedule data dari `wp_sekolah_jadwal_mengajar`

### PPDB (Registration Form)

**File:** `page-templates/ppdb.php`

- ✅ Field `pilihan_jurusan` sudah dihapus
- ✅ Form 3-step: Data Pribadi, Data Orang Tua, Data Asal Sekolah
- ✅ Backend: `sekolah_ppdb_register_ajax` handler
- ✅ Export: CSV dan XLSX tanpa jurusan field

### Upload Materi (Teacher Portal)

**File:** `page-templates/upload-materi.php`

- ✅ Class dropdown: VII-A hingga IX-C
- ✅ Siap integrasi dengan `wp_sekolah_materi_pembelajaran` table

### Rapor Siswa (Report Card)

**File:** `page-templates/rapor-siswa.php`

- ✅ Class filter: SMP format
- ✅ Siap integrasi dengan `wp_sekolah_nilai_siswa` table

---

## 🛠️ Backend Handler Functions

### PPDB Registration

**Function:** `sekolah_ppdb_register_ajax()`

Handler untuk submit form PPDB:

```php
// sanitized inputs
$nama_siswa = sanitize_text_field($_POST['nama_siswa']);
$kelas = sanitize_text_field($_POST['kelas']); // Future: untuk SMP masuki otomatis

// Validate class format
if (!sekolah_is_valid_class($kelas)) {
    $kelas = sekolah_normalize_class($kelas);
}
```

### Export Functions

**Functions:** 
- `sekolah_handle_export_ppdb()` - CSV export
- Export XLSX - XLSX export

Kedua functions sudah dihapus field `pilihan_jurusan`.

---

## 📝 Using Class Helpers in Templates

### Example 1: Display class with level

```php
<?php
$kelas = 'VII-A';
$level = sekolah_get_class_level($kelas);
$letter = sekolah_get_class_letter($kelas);

echo "Class: {$level} {$letter}"; // Output: Class: Kelas VII A
?>
```

### Example 2: Validate & normalize user input

```php
<?php
if (isset($_POST['kelas_input'])) {
    $kelas = sekolah_normalize_class($_POST['kelas_input']);
    
    if (sekolah_is_valid_class($kelas)) {
        // Save to database
        $wpdb->update($table, ['kelas' => $kelas], ['id' => $id]);
    }
}
?>
```

### Example 3: Query by class

```php
<?php
global $wpdb;
$table = $wpdb->prefix . 'sekolah_siswa';

$students = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM $table WHERE kelas = %s ORDER BY nama_siswa",
        'VII-A'
    )
);
?>
```

---

## ✅ Integration Checklist

Pastikan semua point ini sudah dikerjakan:

- [x] Define valid SMP class formats (VII-A hingga IX-C)
- [x] Helper functions untuk validasi & konversi kelas
- [x] Hapus semua referensi format SMA (X, XI, XII, jurusan)
- [x] Update dropdown/select di semua templates
- [x] Update PPDB form (hapus jurusan field)
- [x] Update export functions (hapus jurusan column)
- [x] Database integration di kelas.php
- [x] Migration helper untuk data lama
- [ ] Test dengan actual student data
- [ ] Update dokumentasi README
- [ ] Deploy ke production

---

## 🧪 Testing

### Test Class Validation

```php
// Test di PHP console atau dalam template
echo sekolah_is_valid_class('VII-A');    // true
echo sekolah_is_valid_class('X-IPA-1');  // false (but can be normalized)

$normalized = sekolah_normalize_class('X-IPA-1');
echo $normalized; // VII-A
```

### Test Database Query

```php
global $wpdb;
$table = $wpdb->prefix . 'sekolah_siswa';

// Check classes in database
$classes = $wpdb->get_col("SELECT DISTINCT kelas FROM $table ORDER BY kelas");
print_r($classes);

// Should show: VII-A, VII-B, VII-C, VIII-A, VIII-B, VIII-C, IX-A, IX-B, IX-C
```

---

## 📞 Support Functions Called

All helper functions are defined in **functions.php** starting at the "SMP CLASS FORMAT VALIDATION & CONVERSION" section.

Available globally in all templates and handlers.

---

## 📌 Important Notes

1. **Class Format Consistency:** Selalu gunakan uppercase (VII-A, bukan vii-a)
2. **Database Queries:** Gunakan `$wpdb->prepare()` untuk security
3. **Validation:** Selalu validate class format sebelum save ke database
4. **Fallback Data:** Template fallback ke hardcoded data jika DB kosong
5. **Migration:** Jalankan migration function jika ada data legacy SMA

---

**Last Updated:** February 2026  
**Version:** 1.0.0 - SMP Integration Complete  
**Status:** Ready for Testing & Deployment
