# Fitur Import/Export Data Siswa - README Teknis

## 📋 Ringkasan Fitur

Fitur Import/Export Data Siswa adalah modul terintegrasi yang memungkinkan guru untuk:
- **Export** data siswa dalam format Excel (.xlsx) atau CSV (.csv)
- **Import** data siswa dari file Excel atau CSV
- **Preview** data sebelum proses import
- **Download** template standar untuk referensi data

## 🗂️ Struktur File

```
sekolah-modern5/
├── includes/
│   └── import-export-data.php          # Backend handler (AJAX)
├── assets/
│   ├── css/
│   │   └── import-export.css           # Stylesheet khusus
│   └── js/
│       └── import-export.js            # Frontend handler (JavaScript)
├── page-templates/
│   └── data-siswa.php                  # Template halaman (UI & Modal)
├── functions.php                        # Enqueue scripts & styles
└── IMPORT_EXPORT_DOCS.md               # Dokumentasi user
```

## 🔧 Komponen Teknis

### 1. Backend - `includes/import-export-data.php`

**Class**: `Student_Import_Export`

**Methods**:

#### `__construct()`
Menginisialisasi semua AJAX actions

#### `export_siswa()`
- **AJAX Action**: `wp_ajax_export_siswa`
- **Method**: POST
- **Parameters**:
  - `format` (string): 'excel' atau 'csv'
  - `kelas` (string): Kode kelas (opsional)
  - `columns` (array): Kolom yang diexport
  - `nonce` (string): Security token
- **Returns**: File download

#### `import_siswa()`
- **AJAX Action**: `wp_ajax_import_siswa`
- **Method**: POST (multipart/form-data)
- **Parameters**:
  - `file` (File): File yang diupload
  - `option` (string): 'replace' | 'merge' | 'update'
  - `nonce` (string): Security token
- **Returns**: JSON dengan status import

#### `download_template()`
- **AJAX Action**: `wp_ajax_download_template`
- **Method**: POST
- **Parameters**:
  - `nonce` (string): Security token
- **Returns**: CSV file download

#### `preview_import()`
- **AJAX Action**: `wp_ajax_preview_import`
- **Method**: POST (multipart/form-data)
- **Parameters**:
  - `file` (File): File untuk preview
  - `nonce` (string): Security token
- **Returns**: JSON dengan data preview (5 baris pertama)

### 2. Frontend - `assets/js/import-export.js`

**Functions**:

#### `initExportFeature()`
Setup event listeners untuk export

#### `initImportFeature()`
Setup event listeners untuk import

#### `initTemplateDownload()`
Setup event listeners untuk download template

#### `performExport(params)`
- Eksekusi export dengan parameter yang diberikan
- Parameters:
  ```javascript
  {
    format: 'excel' | 'csv',
    allClasses: boolean,
    columns: string[]
  }
  ```

#### `performImport(file, option)`
- Eksekusi import file
- Parameters:
  - `file` (File): File object
  - `option` (string): 'replace' | 'merge' | 'update'

#### `performPreview(file)`
- Preview file sebelum import
- Membaca file (client-side) dan menampilkan preview

#### `downloadTemplate()`
- Generate dan download template CSV
- Client-side generation, tidak perlu server

### 3. Template - `page-templates/data-siswa.php`

**Elements**:

1. **Export Tools Section**
   - Button: Export ke Excel (call performExport)
   - Button: Settings (open #exportModal)
   - Button: Download Template (call downloadTemplate)
   - Modal: #exportModal (pengaturan export)

2. **Import Tools Section**
   - Button: Import dari Excel (open #importModal)
   - Button: Download Template
   - Modal: #importModal (form upload & preview)

3. **Student Data Table**
   - Display daftar siswa
   - Pagination
   - Filter & Search

## 🔐 Keamanan

### CSRF Protection (AJAX Nonce)
```php
check_ajax_referer('siswa_nonce', 'nonce');
```

### User Authorization
```php
if (!current_user_can('edit_posts')) {
    wp_send_json_error('Unauthorized');
}
```

### File Validation
- Tipe file: .csv, .xlsx, .xls saja
- Ukuran max: 5 MB
- Charset: UTF-8

### Input Sanitization
```php
$format = sanitize_text_field($_POST['format']);
$columns = array_map('sanitize_text_field', $_POST['columns']);
```

## 📤 Data Format

### CSV Format
```
NIS;Nama Siswa;Jenis Kelamin;Tempat Lahir;Tanggal Lahir;Alamat;No. HP;Email;Kelas
10001;Ahmad Rivandi;Laki-Laki;Jakarta;2008-01-05;Jl. Merdeka No. 10;081234567890;ahmad@email.com;X IPA 1
```

**Pemisah**: Semicolon (;)
**Charset**: UTF-8 with BOM

### XLSX Format
Struktur kolom sama dengan CSV
Kompatibel dengan:
- Microsoft Excel
- Google Sheets
- LibreOffice Calc

## 🔄 Import Options

### Replace
- Hapus semua data lama
- Insert semua data baru
- Risiko: Kehilangan data existing

### Merge
- Tambahkan data baru
- Jangan overwrite data existing
- Default option

### Update
- Update baris yang sudah ada (match by NIS)
- Insert baris baru
- Paling aman

## 📊 API Endpoints

### Export
```
POST /wp-admin/admin-ajax.php
?action=export_siswa
```

**Request Body** (JSON atau form-data):
```json
{
  "format": "excel",
  "kelas": "X-IPA-1",
  "columns": ["NIS", "Nama Siswa", "Jenis Kelamin"],
  "nonce": "<nonce_value>"
}
```

**Response**: File Binary (attachment/download)

### Import
```
POST /wp-admin/admin-ajax.php
?action=import_siswa
```

**Request Body** (multipart/form-data):
```
file: <FormData file>
option: merge
nonce: <nonce_value>
```

**Response** (JSON):
```json
{
  "success": true,
  "data": {
    "message": "Data berhasil diimport",
    "imported": 15,
    "updated": 3,
    "failed": 0
  }
}
```

### Preview Import
```
POST /wp-admin/admin-ajax.php
?action=preview_import
```

**Request Body** (multipart/form-data):
```
file: <FormData file>
nonce: <nonce_value>
```

**Response** (JSON):
```json
{
  "success": true,
  "data": {
    "headers": ["NIS", "Nama Siswa", ...],
    "rows": [
      ["10001", "Ahmad Rivandi", ...],
      ["10002", "Budi Santoso", ...],
      ...
    ]
  }
}
```

### Download Template
```
POST /wp-admin/admin-ajax.php
?action=download_template
```

**Request Body** (JSON):
```json
{
  "nonce": "<nonce_value>"
}
```

**Response**: CSV File Binary (attachment/download)

## 🎨 UI Components

### Modals

#### Export Modal (#exportModal)
- Format selection (radio)
- Data range (checkbox)
- Column selection (checkbox)
- Buttons: Cancel, Export

#### Import Modal (#importModal)
- File upload (file input)
- Import option (radio: replace/merge/update)
- Preview section (hidden, shown on preview)
- Buttons: Cancel, Preview, Import

### Alerts
- Success: Green with left border
- Warning: Yellow with left border
- Danger: Red with left border
- Info: Blue with left border

## 🚀 Cara Extend

### Menambah Custom Export Columns

Edit `assets/js/import-export.js`:

```javascript
const columnMapping = {
    'colNIS': 'NIS',
    'colNama': 'Nama Siswa',
    'colNewColumn': 'Kolom Baru'  // Add here
};
```

Atau edit `page-templates/data-siswa.php`:

```html
<div class="form-check">
    <input class="form-check-input" type="checkbox" id="colNewColumn" checked>
    <label class="form-check-label" for="colNewColumn">Kolom Baru</label>
</div>
```

### Menambah Custom Import Option

Edit `includes/import-export-data.php`:

```php
switch ($option) {
    case 'custom_option':
        // Your custom logic
        break;
}
```

### Integrasi dengan Database

Untuk production, update method `process_import()` di class `Student_Import_Export`:

```php
private function process_import($file, $option) {
    // ... existing code ...
    
    foreach ($data as $row) {
        $row_data = array_combine($headers, $row);
        
        // Save to database
        global $wpdb;
        $wpdb->insert('wp_student_table', $row_data);
    }
}
```

## 🐛 Debugging

### Enable Debug Logging

Edit `includes/import-export-data.php`:

```php
error_log('Import data: ' . print_r($row_data, true));
```

### Browser Console Logs

Check browser console untuk JavaScript logs:
```
console.log('Export params:', params);
console.log('File content:', content);
```

### Laravel Debugbar (jika tersedia)

Query AJAX requests dengan toolbar

## ⚡ Performance Tips

1. **Large Files**: Batasi 5MB untuk menghindari timeout
2. **Bulk Import**: Process dalam batch (100 rows per chunk)
3. **Client-side Preview**: Jangan load file entir sekaligus
4. **Caching**: Cache template file di browser

## 📱 Responsive Design

- **Desktop (768px+)**: Full layout dengan side panel
- **Tablet (576px-767px)**: Collapsed sidebar
- **Mobile (<576px)**: Stack layout, single column

## 🌐 Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

Requires:
- JavaScript ES6+
- FileReader API
- FormData API
- Fetch/AJAX

## 📦 Dependencies

### PHP
- WordPress 5.0+
- PHP 7.4+

### JavaScript
- Bootstrap 5+
- No additional libraries (vanilla JS)

### Optional Libraries
- PhpSpreadsheet (untuk native XLSX support)
- XLSX.js (untuk client-side XLSX parsing)

## 📝 Changelog

### v1.0.0 (Initial Release)
- ✅ Export ke Excel & CSV
- ✅ Import dari Excel & CSV
- ✅ Preview before import
- ✅ Download template
- ✅ Modal UI
- ✅ AJAX handling
- ✅ Security (nonce & capability)
- ✅ Responsive design

### v1.1 (Planned)
- Multi-sheet support
- Advanced validation
- Batch processing
- Progress indicator

## 📞 Support

Untuk masalah atau pertanyaan, hubungi developer Sekolah Pro.

---

**Version**: 1.0.0
**Last Updated**: 2024
**License**: Proprietary
**Author**: Sekolah Pro Development Team
