# 🚀 Admin Quick Reference - SMP School System

**Panduan cepat untuk administrator SMP system**

---

## 📍 Access Integration Tools

### How to Access

1. **Login** ke WordPress Admin
2. Go to **Dashboard > Sekolah > Integration Tools**
3. Choose tab sesuai kebutuhan

### Direct URL
```
/wp-admin/admin.php?page=sekolah-integration-tools
```

---

## 🔧 Four Integration Tools

### 1. 📊 Database Test

**Gunakan untuk:** Verifikasi koneksi database

**Apa yang dilakukan:**
- ✅ Test koneksi ke database
- ✅ Verifikasi tabel wp_sekolah_siswa ada
- ✅ Hitung total student records
- ✅ List semua kelas yang ada

**Kapan gunakan:**
- Setelah install/update theme
- Sebelum jalankan migration
- Troubleshooting issues

**Expected Result:**
```
✓ Database Connected
  Table: wp_sekolah_siswa exists
  Total Records: [number]
  Classes Found: VII-A, VII-B, ...
```

---

### 2. 🔍 Check Classes

**Gunakan untuk:** Lihat status kelas yang ada

**Apa yang dilakukan:**
- ✅ List semua kelas di database
- ✅ Status valid/tidak valid
- ✅ Normalized format
- ✅ Jumlah student per kelas
- ✅ Flag untuk migration needed

**Kapan gunakan:**
- Sebelum migration
- Verifikasi data sudah benar
- Check class distribution

**Contoh Hasil:**
```
Current    Valid?       Normalized   Count  Status
--------   ----------   ----------   -----  ------
VII-A      ✓ Valid      VII-A        32     OK
X-IPA-1    ⚠ Invalid    VII-A        28     Need Migration
XI-IPS-2   ⚠ Invalid    VIII-A       25     Need Migration
```

**Interpretasi:**
- **✓ Valid** = Sudah format SMP, tidak perlu action
- **⚠ Invalid** = Format lama (SMA), perlu migration
- **Need Migration** = Ada data yang harus di-convert

---

### 3. 📧 Migrate SMA to SMP

**Gunakan untuk:** Convert data dari format SMA ke SMP

**Apa yang dilakukan:**
- ✅ Convert semua class references
- ✅ X-IPA-1 → VII-A
- ✅ XI-IPS-2 → VIII-A
- ✅ XII-BAHASA → IX-C, dll
- ✅ Report hasil conversion

**Kapan gunakan:**
- Setelah install theme dengan data lama
- One-time operation per database
- Sebelum go-live dengan SMP system

**⚠️ PENTING:**
- **BACKUP DATABASE DULU!**
- Konfirmasi sebelum start
- Lihat result dan jumlah records updated

**Contoh Hasil:**
```
✓ Migration Completed Successfully
  Migration completed: 150 records updated, 0 errors
  
Updated records: 150
Errors: 0
```

---

### 4. ✅ Format Validation

**Gunakan untuk:** Test validasi format kelas

**Apa yang dilakukan:**
- ✅ Test berbagai format input
- ✅ Verifikasi validation logic
- ✅ Check normalization mapping
- ✅ Confirm level & letter extraction

**Kapan gunakan:**
- Debug format issues
- Training/demo
- Verifikasi helper functions

**Contoh Hasil:**
```
Input          Valid?  Normalized  Level       Letter
------         ------  ----------  --------    ------
VII-A          ✓       VII-A       Kelas VII   A
X-IPA-1        →       VII-A       Kelas VII   A
XI-IPS-2       →       VIII-A      Kelas VIII  A
invalid-fmt    →       invalid-fmt Unknown     -
viii-b         →       VIII-B      Kelas VIII  B
```

**Legend:**
- ✓ = Already valid SMP format
- → = Can be normalized to SMP format

---

## 📋 SMP Class Reference

### Valid Class List

```
KELAS VII:  VII-A, VII-B, VII-C
KELAS VIII: VIII-A, VIII-B, VIII-C
KELAS IX:   IX-A, IX-B, IX-C
```

**TOTAL: 9 classes** (no majors like before)

### Old SMA Format (for reference)

```
X-IPA-1, X-IPA-2        [Major: IPA - Sains]
X-IPS-1, X-IPS-2        [Major: IPS - Sosial]
X-BAHASA                [Major: Bahasa]
X-AGAMA                 [Major: Agama]
XI-IPA-1, XI-IPA-2
XI-IPS-1, XI-IPS-2
XI-BAHASA, XI-AGAMA
XII-IPA-1, XII-IPA-2
XII-IPS-1, XII-IPS-2
XII-BAHASA, XII-AGAMA
```

---

## 📝 Common Administration Tasks

### Task 1: Verify Database After Install

**Steps:**
1. Open Integration Tools > Database Test
2. Click "Run Test"
3. **Result:** Should show ✓ Database Connected

### Task 2: Check If You Need Migration

**Steps:**
1. Open Integration Tools > Check Classes
2. Click "Check Classes"
3. **Look for:** "Need Migration" label
4. **If found:** Run migration (Task 3)

### Task 3: Run Data Migration

**Steps:**
1. **IMPORTANT:** Backup database first!
2. Open Integration Tools > Migration
3. Click "Start Migration"
4. Confirm warning message
5. **Wait** for "Migration completed..." message
6. **Check result:** X records updated, X errors

**If Errors Occur:**
- Note the error count
- Check error log
- Contact support with screenshot

### Task 4: Verify Class Format Behavior

**Steps:**
1. Open Integration Tools > Format Validation
2. Click "Test Validation"
3. Review results table
4. **Confirm:** All SMP formats show ✓ Valid

---

## 🐛 Troubleshooting

### Problem: "Table not found" in Database Test

**Cause:** Database tables not created

**Fix:**
1. Reinstall/reactivate theme
2. Run Database Test again
3. If still fails, check WordPress logs

### Problem: Migration shows "0 records updated"

**Cause:** All data already in SMP format OR no data in database

**Solution:**
- Check "Check Classes" to see current data
- If empty, add test students first

### Problem: Some classes show "Need Migration"

**Cause:** Data still in old SMA format

**Fix:**
1. Go to Migration tab
2. Run migration (backup first!)
3. After complete, run Check Classes again

### Problem: "Table wp_sekolah_siswa" not showing in Database Test

**Cause:** Theme not properly activated

**Fix:**
```
1. Go to Appearance > Themes
2. Activate sekolah-modern5
3. Try Database Test again
```

---

## 💡 Tips & Tricks

### Tip 1: Quick Verification After Update
```
1. Go Integration Tools > Database Test
2. Should complete in < 1 second
3. Green checkmark = All good!
```

### Tip 2: Before Major Changes
```
Always run:
1. Database Test (verify connection)
2. Check Classes (see current state)
3. Then run any migration/update
```

### Tip 3: Understanding Migration Mapping
```
Remember the mapping pattern:
- X → VII (Grade 10 → Grade 7)
- XI → VIII (Grade 11 → Grade 8)  
- XII → IX (Grade 12 → Grade 9)
```

### Tip 4: When to Run Validation Test
```
Run Format Validation when:
- Testing system for first time
- After update/migration
- Debugging class-related issues
```

---

## 🎓 Understanding the System

### What Changed?

**Before (SMA System):**
- Grades: X, XI, XII (10, 11, 12)
- Majors: IPA, IPS, Bahasa, Agama
- Classes: X-IPA-1, X-IPA-2, etc.
- PPDB: Ask student to choose major

**Now (SMP System):**
- Grades: VII, VIII, IX (7, 8, 9)
- NO Majors
- Classes: VII-A, VII-B, VII-C, etc.
- PPDB: No major selection

### Why This Matters?

SMP (Junior High) is different from SMA (Senior High):
- **SMP:** Grade 7-9 (usia 12-15 tahun)
- **SMA:** Grade 10-12 (usia 15-18 tahun)
- **Major:** Only at SMA level, not SMP

---

## 📞 Reference

### Admin Menu Location
```
WordPress Admin > Dashboard > Sekolah > Integration Tools
```

### Database Table
```
wp_sekolah_siswa
```

### Valid Class Formats
```
VII-A through IX-C (9 classes total)
```

### Helper Functions (for developers)
```php
sekolah_get_valid_classes()
sekolah_normalize_class($kelas)
sekolah_is_valid_class($kelas)
sekolah_get_class_level($kelas)
sekolah_get_class_letter($kelas)
sekolah_migrate_classes_sma_to_smp()
```

---

## ✅ Pre-Launch Checklist

Before going live with SMP system:

- [ ] Run Database Test → ✓ Connected
- [ ] Run Check Classes → Review classes
- [ ] Run Migration (if needed) → ✓ Success
- [ ] Run Format Validation → All ✓
- [ ] Test PPDB form → Works without major field
- [ ] Test class schedule page → Shows 9 classes
- [ ] Test export (CSV/XLSX) → No major column
- [ ] Check admin dashboard → No errors
- [ ] Verify student records → All have valid class
- [ ] Test with real users → No issues

---

## 🎯 Quick Decision Tree

```
Start Here:
├─ Is this first time?
│  ├─ YES → Run "Database Test" first
│  └─ NO → Go to "Check Classes"
│
├─ Does Check Classes show "Need Migration"?
│  ├─ YES → BACKUP then Run Migration
│  └─ NO → You're ready to go!
│
└─ Want to test system behavior?
   └─ Run "Format Validation"
```

---

## 📧 Support

**For issues:**
1. Check "Troubleshooting" section above
2. Run relevant Integration Tool
3. Note the results
4. Contact theme support with:
   - Screenshots of results
   - What action you were trying
   - Steps to reproduce

---

**Last Updated:** February 2026  
**System Version:** 1.0.0 - SMP Format  
**Status:** ✅ Ready for Use
