# 🎓 Student Data Management - Admin Guide

**Data Siswa Management System for SMP**  
**Version:** 1.0.0  
**Last Updated:** February 22, 2026

---

## 📍 Access

### Via Admin Dashboard
1. Login ke WordPress Admin
2. Click **Dashboard → Data Siswa**
3. You'll see the Student Manager page

### Direct URL
```
/wp-admin/admin.php?page=sekolah-student-manager
```

---

## 📋 Features

### 1. ➕ Add New Student

**How to Add:**
1. Fill in the form on the LEFT side of the page
2. Fields marked with * are required:
   - **NIS** (Nomor Induk Siswa) - Student ID number
   - **Nama Siswa** - Student name
   - **Kelas** - Class (VII-A through IX-C)

3. Optional fields:
   - Jenis Kelamin (Gender)
   - Tempat Lahir (Birth place)
   - Tanggal Lahir (Birth date)
   - Alamat (Address)
   - No HP (Phone number)
   - Status

4. Click **➕ Tambah Data** button

### 2. ✏️ Edit Student

**How to Edit:**
1. Find student in the table (RIGHT side)
2. Click **✏️ Edit** button
3. Form will auto-populate with student data
4. Modify fields as needed
5. Click **💾 Perbarui Data** to save

### 3. 🗑️ Delete Student

**How to Delete:**
1. Find student in the table
2. Click **🗑️ Hapus** button
3. Confirm deletion (warning: cannot be undone)

---

## 🔍 Filter & Search

### Search by Name or NIS
```
1. Type in "Cari nama atau NIS..." field
2. Click 🔍 Cari button
3. Results will filter automatically
```

### Filter by Class
```
1. Select class from dropdown
2. Click 🔍 Cari button
3. See only students in that class
```

### Quick Status Filters
Right side panel shows quick filters:
- ✓ Aktif (Active)
- ✓ Lulus (Graduated)
- 📋 Semua Siswa (All Students)

---

## 📊 Dashboard Info

### Statistics Panel
Shows:
- **Total Siswa Terdaftar** - Total count of registered students

### Class Distribution
Shows how many students in each class:
```
VII-A: 32 siswa
VII-B: 28 siswa
VII-C: 30 siswa
VIII-A: 31 siswa
... dan seterusnya
```

---

## 📝 Form Fields Explained

| Field | Type | Required | Notes |
|-------|------|----------|-------|
| **NIS** | Text | ✓ | Must be unique, 9 digits |
| **Nama Siswa** | Text | ✓ | Full name of student |
| **Jenis Kelamin** | Select | ✗ | Laki-laki (M) or Perempuan (F) |
| **Kelas** | Select | ✓ | One of 9 SMP classes |
| **Tempat Lahir** | Text | ✗ | Birth location |
| **Tanggal Lahir** | Date | ✗ | YYYY-MM-DD format |
| **Alamat** | Text Area | ✗ | Full address |
| **No HP** | Text | ✗ | Phone number |
| **Status** | Select | - | aktif, lulus, pindah, keluar |

---

## ✅ Valid Classes (SMP Format)

```
Grade VII:
  VII-A, VII-B, VII-C

Grade VIII:
  VIII-A, VIII-B, VIII-C

Grade IX:
  IX-A, IX-B, IX-C
```

---

## 🎯 Status Options

| Status | Meaning | Usage |
|--------|---------|-------|
| **Aktif** | ✓ Active | Currently enrolled students |
| **Lulus** | ✓ Graduated | Completed the school |
| **Pindah** | ↗ Transferred | Moved to different school |
| **Keluar** | ✕ Left | Dropped out |

---

## 🧮 SMP Kelas to Grade Conversion

| Kelas | Grade | Age |
|-------|-------|-----|
| VII | 7 | ~12-13 years |
| VIII | 8 | ~13-14 years |
| IX | 9 | ~14-15 years |

---

## 💾 Data Storage

Student data is stored in the database table:
```
wp_sekolah_siswa
```

Fields stored:
- NIS (Student ID)
- nama_siswa (Student name)
- jenis_kelamin (Gender)
- kelas (Class)
- tempat_lahir (Birth place)
- tanggal_lahir (Birth date)
- alamat (Address)
- no_hp (Phone number)
- status (Student status)

---

## 🔒 Security & Permissions

### Who Can Access?
- Only WordPress administrators can:
  - Add students
  - Edit students
  - Delete students
  - See student list

### Data Protection
- All inputs are sanitized
- SQL injection prevention (prepared statements)
- Nonce validation on all operations

---

## ⚙️ AJAX Endpoints (For Developers)

### Save Student
```javascript
POST /wp-admin/admin-ajax.php
action: sekolah_save_student
Fields: nis, nama_siswa, jenis_kelamin, kelas, tempat_lahir, tanggal_lahir, alamat, no_hp, status
```

### Get Students List
```javascript
POST /wp-admin/admin-ajax.php
action: sekolah_get_students
Returns: Array of all students
```

### Get Single Student
```javascript
POST /wp-admin/admin-ajax.php
action: sekolah_get_student
Params: student_id
Returns: Student object
```

### Delete Student
```javascript
POST /wp-admin/admin-ajax.php
action: sekolah_delete_student
Params: student_id
```

---

## ⚠️ Common Issues

### Issue: "NIS sudah terdaftar" (NIS already registered)
**Cause:** Two students cannot have the same NIS  
**Solution:** Use a unique NIS for each student

### Issue: Form won't submit
**Cause:** Missing required fields (NIS, Name, Class)  
**Solution:** Fill in all required fields (marked with *)

### Issue: Can't see students in table
**Cause:** Database not initialized or no students added  
**Solution:** 
1. Run Database Test from Integration Tools
2. Add some sample students first

### Issue: Delete button not working
**Cause:** Permission issue or JavaScript error  
**Solution:**
1. Ensure logged in as admin
2. Check browser console for errors (F12)

---

## 📚 Integration with Other Features

### Affects
- **kelas.php** - Class list page gets student count from this data
- **PPDB** - New PPDB registrations can update this database
- **jadwal-pelajaran.php** - Can filter schedules by class
- **rapor-siswa.php** - Can display student grades

### Related Pages
- **Dashboard: Integration Tools** - Database testing & validation
- **Customizer: Data Siswa** - Alternative way to add students (if enabled)

---

## 🔄 Bulk Operations

### Bulk Import (via PPDB)
If you have students from PPDB registrations:
1. Go to Dashboard → Import/Export
2. Export PPDB data
3. Can use to initialize student database

### Bulk Add (via Customizer)
An alternative interface is available in:
**Appearance → Customize → 🎓 Data Siswa**

---

## 📊 Statistics & Reporting

### Sample Data Distribution
```
┌─────────┬───────────┐
│ Class   │ Students  │
├─────────┼───────────┤
│ VII-A   │ 32        │
│ VII-B   │ 28        │
│ VII-C   │ 30        │
│ VIII-A  │ 31        │
│ VIII-B  │ 29        │
│ VIII-C  │ 27        │
│ IX-A    │ 33        │
│ IX-B    │ 31        │
│ IX-C    │ 29        │
├─────────┼───────────┤
│ TOTAL   │ 270       │
└─────────┴───────────┘
```

---

## 🎯 Best Practices

### ✅ Do:
- Use unique, sequential NIS numbers
- Keep class names in proper format (VII-A, not vii-a)
- Update student status when they graduate/leave
- Regularly backup student database
- Keep phone numbers updated

### ❌ Don't:
- Use duplicate NIS numbers
- Mix old SMA format with SMP format
- Delete students without confirmation
- Store sensitive data beyond what's needed
- Modify database directly without using this interface

---

## 📞 Support

### For Help:
1. Check this guide for common issues
2. Check Integration Tools for database validation
3. Review screen elements - many have hover tooltips

### For Technical Issues:
1. Check WordPress error logs
2. Verify database connection (Integration Tools)
3. Clear browser cache (Ctrl+Shift+Delete)
4. Try in a different browser

---

## 🔗 Related Documentation

- **BACKEND_INTEGRATION_GUIDE.md** - Technical details
- **ADMIN_QUICK_REFERENCE.md** - Quick reference
- **TEMPLATE_STATUS.md** - Templates using this data

---

**Status:** ✅ **READY FOR USE**  
**Support Level:** ⭐⭐⭐⭐⭐ (5/5)  
**Last Update:** February 22, 2026
