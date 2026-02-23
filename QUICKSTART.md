# Quick Start Guide - Import/Export Feature

## 🚀 5 Menit Setup

### 1. File Verification
Pastikan semua file sudah tersedia:

```bash
✅ includes/import-export-data.php
✅ includes/import-export-config.php
✅ assets/js/import-export.js
✅ assets/css/import-export.css
✅ page-templates/data-siswa.php (updated)
✅ functions.php (updated)
```

### 2. Verify Installation
```php
// File sudah secara otomatis di-load
// Cek di functions.php untuk:
// - require_once(...import-export-data.php)
// - wp_enqueue_script(...import-export-js)
// - wp_enqueue_style(...import-export.css)
```

### 3. Test Access
- URL: `http://yoursite.local/data-siswa/`
- Role: Administrator atau Teacher (guru)
- Browser: Chrome/Firefox/Safari/Edge (modern)

---

## 📍 Lokasi Fitur

### Frontend
- **Page**: Data Siswa
- **URL**: `/data-siswa/`
- **Location**: Portal Guru → Data Siswa

### UI Elements
```
┌─ Export Tools Section
│  ├─ Button: Export ke Excel
│  ├─ Button: Settings (gear)
│  └─ Button: Template
│
├─ Import Tools Section
│  ├─ Button: Import dari Excel
│  └─ Button: Template
│
└─ Modals
   ├─ Modal: Export Settings (#exportModal)
   └─ Modal: Import File (#importModal)
```

---

## 🎯 Use Cases

### Use Case 1: Export Data
```
Admin Opens Data Siswa
  ↓
Clicks "Export ke Excel"
  ↓
Modal opens with export options
  ↓
Selects columns & kelas
  ↓
Clicks "Export"
  ↓
File "data-siswa-2024-01-15-10-30-45.xlsx" downloaded
```

### Use Case 2: Import Data
```
Admin Opens Data Siswa
  ↓
Clicks "Import dari Excel"
  ↓
Selects file from computer
  ↓
Clicks "Preview"
  ↓
Reviews preview table
  ↓
Selects import mode (Merge)
  ↓
Clicks "Import"
  ↓
Success alert shown
```

### Use Case 3: Download Template
```
Admin Clicks "Template" Button
  ↓
"template-siswa-2024-01-15.csv" downloaded
  ↓
Opens in Excel
  ↓
Uses as reference for data structure
```

---

## 🔧 API Quick Reference

### Export AJAX
```javascript
// Client-side
const params = {
    nonce: sekolahImportExport.nonce,
    format: 'excel',
    columns: ['NIS', 'Nama Siswa', 'Jenis Kelamin']
};

// Server endpoint
POST /wp-admin/admin-ajax.php?action=export_siswa
```

### Import AJAX
```javascript
// Client-side
const formData = new FormData();
formData.append('file', fileInput.files[0]);
formData.append('option', 'merge');
formData.append('nonce', sekolahImportExport.nonce);

// Server endpoint
POST /wp-admin/admin-ajax.php?action=import_siswa
```

### Preview AJAX
```javascript
// Client-side
const formData = new FormData();
formData.append('file', fileInput.files[0]);
formData.append('nonce', sekolahImportExport.nonce);

// Server endpoint
POST /wp-admin/admin-ajax.php?action=preview_import
```

---

## 📋 Configuration

### Edit Settings
File: `includes/import-export-config.php`

```php
// Change CSV separator
'csv' => array(
    'separator' => ',', // Change from ';'
    'encoding' => 'UTF-8',
    'bom' => true,
),

// Change max file size
'import' => array(
    'max_file_size' => 10 * 1024 * 1024, // 10 MB
),

// Add/remove columns
'columns' => array(
    'NIS' => ['enabled' => true],
    'Username' => ['enabled' => false], // Add new
),
```

### Custom Hooks
```php
// In your theme/plugin files

// Customize export columns
add_filter('sekolah_import_export_config', function($config) {
    $config['export']['columns']['Custom'] = [
        'enabled' => true,
        'default' => false
    ];
    return $config;
});

// Customize import validation
add_filter('sekolah_import_export_validate_row', function($row, $headers) {
    // Custom validation here
    return $row;
}, 10, 2);
```

---

## 🎨 Customization

### Change Button Colors
File: `assets/css/import-export.css`

```css
/* Export button (green) */
.btn-export {
    background-color: #28a745;
}

/* Import button (yellow) */
.btn-import {
    background-color: #ffc107;
}
```

### Modify Modal Header
File: `page-templates/data-siswa.php`

```html
<!-- Change modal header color -->
<div class="modal-header bg-success text-white">
    <!-- Change bg-success to bg-primary, bg-danger, etc -->
</div>
```

### Add Custom Form Fields
```html
<!-- In #exportModal or #importModal -->
<div class="mb-3">
    <label class="form-label">Custom Field</label>
    <input type="text" class="form-control" id="customField">
</div>
```

---

## 🧪 Testing

### Quick Test
```bash
# Access data-siswa page
http://localhost/data-siswa/

# Check console for errors
browser dev tools → Console tab

# Check network requests
browser dev tools → Network → XHR
```

### Unit Test
```bash
# Run test suite
wp eval-file tests/import-export-test.php

# Output will show:
# ✅ All tests passed
# ❌ Failed tests with details
```

### Manual Test Steps
1. **Export Test**
   - [ ] Click Export button
   - [ ] Modal opens
   - [ ] Select settings
   - [ ] Click Export
   - [ ] File downloads

2. **Import Test**
   - [ ] Click Import button
   - [ ] Modal opens
   - [ ] Upload CSV file
   - [ ] Click Preview
   - [ ] Preview shows data
   - [ ] Select import mode
   - [ ] Click Import
   - [ ] Success alert shown

3. **Template Test**
   - [ ] Click Template button
   - [ ] CSV file downloads
   - [ ] Open in Excel
   - [ ] Verify headers & sample data

---

## 🔍 Debugging

### Debug Mode
```php
// Add to functions.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

// Check logs at: wp-content/debug.log
```

### Console Logs
```javascript
// Open browser console (F12)
// Look for console.log messages:
console.log('Export params:', params);
console.log('File content:', content);
```

### Network Inspection
```javascript
// In browser DevTools → Network tab
// Filter by XHR requests
// Check:
// - Request URL & parameters
// - Response status (200, 400, 500)
// - Response body (JSON)
```

### Error Checking
```javascript
// In page source (Ctrl+U)
// Look for inline scripts:
// <script>sekolahImportExport = {...}</script>
// Verify nonce & ajax_url are present
```

---

## ⚡ Performance

### Optimization Tips
1. **For Large Files**
   - Use batch processing
   - Increase server timeout
   - Use compression

2. **For Slow Servers**
   - Limit preview rows (5 is default)
   - Reduce batch size (change in config)
   - Cache CSV parsing

3. **For Mobile Users**
   - Reduce file size
   - Use CSV instead of Excel
   - Optimize network requests

---

## 🆘 Common Issues

### Issue: Modal tidak muncul
**Solution**:
```javascript
// Check Bootstrap AJAX modal init
new bootstrap.Modal(document.getElementById('exportModal'));
```

### Issue: File tidak terunduh
**Solution**:
```php
// Check headers tidak ada yang di-send sebelum
// Add error handling di PHP
error_log($error);
```

### Issue: AJAX request failed
**Solution**:
```javascript
// Check nonce validity
wp_verify_nonce(nonce, 'siswa_nonce');
// Check user capabilities
current_user_can('edit_posts');
```

---

## 📚 Related Files

### Backend
- `includes/import-export-data.php` - Main handler
- `includes/import-export-config.php` - Configuration
- `functions.php` - Enqueue scripts

### Frontend
- `page-templates/data-siswa.php` - Template & modal
- `assets/js/import-export.js` - JavaScript handler
- `assets/css/import-export.css` - Styling

### Documentation
- `IMPORT_EXPORT_DOCS.md` - User guide
- `IMPORT_EXPORT_README.md` - Technical ref
- `IMPLEMENTATION_SUMMARY.md` - Overview
- `QUICKSTART.md` - This file

---

## 🎓 Learning Path

1. **Start Here** (5 min)
   - Read this QUICKSTART.md
   - Check file locations
   - Test basic functionality

2. **User Guide** (10 min)
   - Read IMPORT_EXPORT_DOCS.md
   - Learn use cases
   - Understand features

3. **Technical Deep Dive** (30 min)
   - Read IMPORT_EXPORT_README.md
   - Review source code
   - Understand architecture

4. **Advanced Customization** (1+ hour)
   - Modify configuration
   - Create custom hooks
   - Extend functionality

---

## ✅ Before Going Live

- [ ] Test all features locally
- [ ] Run test suite (tests/import-export-test.php)
- [ ] Check security (nonce, auth, validation)
- [ ] Test with real data
- [ ] Backup database
- [ ] Clear cache
- [ ] Test on production
- [ ] Monitor error logs
- [ ] Verify backup can be restored

---

## 📞 Support Resources

| Resource | Link |
|----------|------|
| User Guide | IMPORT_EXPORT_DOCS.md |
| Technical Docs | IMPORT_EXPORT_README.md |
| API Reference | IMPORT_EXPORT_README.md#API |
| Configuration | includes/import-export-config.php |
| Test Suite | tests/import-export-test.php |

---

## 🎉 Next Steps

1. ✅ Review this quickstart
2. ✅ Test feature locally
3. ✅ Customize as needed
4. ✅ Read full documentation
5. ✅ Deploy to production
6. ✅ Monitor & support

---

**Happy coding! 🚀**

Questions? Check the docs or contact Sekolah Pro Dev Team.

---
*Last Updated: 2024*
*Version: 1.0.0*
*Status: Production Ready*
