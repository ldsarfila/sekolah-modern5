<?php
/**
 * Admin Tools Page for SMP Integration Testing
 * 
 * Provides tools for:
 * - Database connection testing
 * - Class format validation
 * - Data migration from SMA to SMP
 * - Debug information
 */

if (!defined('ABSPATH')) {
    exit;
}

// Only accessible to admin
if (!current_user_can('manage_options')) {
    wp_die('Unauthorized');
}

// Handle AJAX requests
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'test_db':
            sekolah_test_database();
            break;
        case 'migrate_classes':
            sekolah_process_migration();
            break;
        case 'check_classes':
            sekolah_check_existing_classes();
            break;
        case 'validate_format':
            sekolah_validate_class_format();
            break;
    }
}

// Test database connection
function sekolah_test_database() {
    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_siswa';
    
    $result = array(
        'connected' => false,
        'table_exists' => false,
        'record_count' => 0,
        'classes' => array()
    );
    
    // Check connection
    if ($wpdb->get_var("SHOW TABLES LIKE '$table'") == $table) {
        $result['connected'] = true;
        $result['table_exists'] = true;
        
        // Count records
        $result['record_count'] = $wpdb->get_var("SELECT COUNT(*) FROM $table");
        
        // Get existing classes
        $result['classes'] = $wpdb->get_col(
            "SELECT DISTINCT kelas FROM $table WHERE kelas IS NOT NULL AND kelas != '' ORDER BY kelas"
        );
    }
    
    return $result;
}

// Check existing classes in database
function sekolah_check_existing_classes() {
    global $wpdb;
    $table = $wpdb->prefix . 'sekolah_siswa';
    
    $classes = $wpdb->get_col(
        "SELECT kelas, COUNT(*) as count FROM $table 
         WHERE kelas IS NOT NULL AND kelas != '' 
         GROUP BY kelas ORDER BY kelas"
    );
    
    $result = array();
    $valid_classes = sekolah_get_valid_classes();
    
    foreach ($classes as $kelas) {
        $is_valid = in_array($kelas, $valid_classes);
        $normalized = sekolah_normalize_class($kelas);
        $count = $wpdb->get_var(
            $wpdb->prepare("SELECT COUNT(*) FROM $table WHERE kelas = %s", $kelas)
        );
        
        $result[] = array(
            'current' => $kelas,
            'valid' => $is_valid,
            'normalized' => $normalized,
            'count' => $count,
            'needs_migration' => (!$is_valid && $kelas !== $normalized)
        );
    }
    
    return $result;
}

// Validate class format
function sekolah_validate_class_format() {
    $test_classes = array(
        'VII-A',
        'X-IPA-1',
        'XI-IPS-2',
        'XII-BAHASA',
        'invalid-format',
        'viii-b'
    );
    
    $result = array();
    foreach ($test_classes as $class) {
        $result[] = array(
            'input' => $class,
            'is_valid' => sekolah_is_valid_class($class),
            'normalized' => sekolah_normalize_class($class),
            'level' => sekolah_get_class_level($class),
            'letter' => sekolah_get_class_letter($class)
        );
    }
    
    return $result;
}

// Process migration
function sekolah_process_migration() {
    return sekolah_migrate_classes_sma_to_smp();
}

?>
<div class="wrap">
    <h1>🔧 SMP Integration Tools & Testing</h1>
    
    <div style="margin: 20px 0; padding: 20px; background: #f8f9fa; border-radius: 5px; border-left: 4px solid #0073aa;">
        <h2>Welcome to Admin Tools</h2>
        <p>Gunakan tools berikut untuk test integrasi database dan melakukan migration data dari format SMA ke SMP.</p>
    </div>

    <!-- Tabs Navigation -->
    <div class="nav-tab-wrapper" style="margin-bottom: 20px;">
        <a href="#" onclick="showTab('database-test')" class="nav-tab nav-tab-active">Database Test</a>
        <a href="#" onclick="showTab('class-check')" class="nav-tab">Check Classes</a>
        <a href="#" onclick="showTab('migration')" class="nav-tab">Migration</a>
        <a href="#" onclick="showTab('format-validation')" class="nav-tab">Format Validation</a>
    </div>

    <!-- Database Test Tab -->
    <div id="database-test" class="tab-content">
        <div class="card" style="max-width: 800px;">
            <h3>📊 Database Connection Test</h3>
            <p>Test koneksi ke database dan verifikasi tabel wp_sekolah_siswa.</p>
            
            <button class="button button-primary" onclick="runDatabaseTest()">
                Run Test
            </button>
            
            <div id="db-test-result" style="margin-top: 20px;"></div>
        </div>
    </div>

    <!-- Check Classes Tab -->
    <div id="class-check" class="tab-content" style="display: none;">
        <div class="card" style="max-width: 1000px;">
            <h3>🔍 Check Existing Classes</h3>
            <p>Lihat daftar kelas yang ada di database dan status migrasi mereka.</p>
            
            <button class="button button-primary" onclick="runClassCheck()">
                Check Classes
            </button>
            
            <div id="class-check-result" style="margin-top: 20px;"></div>
        </div>
    </div>

    <!-- Migration Tab -->
    <div id="migration" class="tab-content" style="display: none;">
        <div class="card" style="max-width: 800px;">
            <h3>📧 Migrate SMA to SMP Format</h3>
            <p>Konversi data kelas dari format SMA (X-IPA-1) ke format SMP (VII-A).</p>
            
            <div style="background: #fff3cd; padding: 15px; margin: 15px 0; border-left: 4px solid #ffc107; border-radius: 3px;">
                <strong>⚠️ Warning:</strong> Operasi ini akan mengubah data di database. Pastikan backup sudah dibuat!
            </div>
            
            <button class="button button-danger" onclick="confirmMigration()">
                Start Migration
            </button>
            
            <div id="migration-result" style="margin-top: 20px;"></div>
        </div>
    </div>

    <!-- Format Validation Tab -->
    <div id="format-validation" class="tab-content" style="display: none;">
        <div class="card" style="max-width: 1000px;">
            <h3>✅ Class Format Validation</h3>
            <p>Test validasi format kelas dan normalisasi dari berbagai input format.</p>
            
            <button class="button button-primary" onclick="runFormatValidation()">
                Test Validation
            </button>
            
            <div id="format-validation-result" style="margin-top: 20px;"></div>
        </div>
    </div>
</div>

<style>
.card {
    background: white;
    padding: 20px;
    margin: 20px 0;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.result-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.result-table th,
.result-table td {
    padding: 10px;
    text-align: left;
    border: 1px solid #ddd;
}

.result-table th {
    background: #f5f5f5;
    font-weight: bold;
}

.result-table tr:hover {
    background: #f9f9f9;
}

.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 3px;
    font-size: 12px;
    font-weight: bold;
}

.badge-success {
    background: #d4edda;
    color: #155724;
}

.badge-warning {
    background: #fff3cd;
    color: #856404;
}

.badge-danger {
    background: #f8d7da;
    color: #721c24;
}

.badge-info {
    background: #d1ecf1;
    color: #0c5460;
}

.success-box {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 15px;
    border-radius: 3px;
    margin: 10px 0;
}

.error-box {
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
    padding: 15px;
    border-radius: 3px;
    margin: 10px 0;
}

.loading {
    display: inline-block;
    color: #0073aa;
    font-weight: bold;
}

.loading::after {
    content: '';
    animation: dots 1s steps(4, end) infinite;
}

@keyframes dots {
    0%, 20% { content: ''; }
    40% { content: '.'; }
    60% { content: '..'; }
    80%, 100% { content: '...'; }
}
</style>

<?php 
// Generate nonce for JavaScript
$nonce = wp_create_nonce('sekolah_admin_nonce');
?>

<script>
// Global nonce variable
const sekolahAdminNonce = '<?php echo esc_js($nonce); ?>';
function showTab(tabName) {
    event.preventDefault();
    
    // Hide all tabs
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => tab.style.display = 'none');
    
    // Show selected tab
    const selectedTab = document.getElementById(tabName);
    if (selectedTab) {
        selectedTab.style.display = 'block';
    }
    
    // Update nav-tab active state
    document.querySelectorAll('.nav-tab').forEach(el => {
        el.classList.remove('nav-tab-active');
    });
    event.target.classList.add('nav-tab-active');
}

function runDatabaseTest() {
    const resultDiv = document.getElementById('db-test-result');
    resultDiv.innerHTML = '<div class="loading">Testing database connection</div>';
    
    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=sekolah_admin_tool&type=test_db&_wpnonce=' + sekolahAdminNonce
    })
    .then(response => response.json())
    .then(data => {
        let html = '';
        
        if (data.data.table_exists) {
            html += '<div class="success-box">';
            html += '<strong>✓ Database Connected</strong>';
            html += '<br>Table: wp_sekolah_siswa exists';
            html += '<br>Total Records: ' + data.data.record_count;
            html += '</div>';
            
            if (data.data.classes.length > 0) {
                html += '<h4>Classes Found:</h4>';
                html += '<table class="result-table">';
                html += '<tr><th>Class</th><th>Student Count</th></tr>';
                
                data.data.classes.forEach(kelas => {
                    html += '<tr><td>' + kelas + '</td><td>-</td></tr>';
                });
                
                html += '</table>';
            }
        } else {
            html += '<div class="error-box">';
            html += '<strong>✗ Database Not Found</strong>';
            html += '<br>Table wp_sekolah_siswa does not exist.';
            html += '</div>';
        }
        
        resultDiv.innerHTML = html;
    })
    .catch(error => {
        resultDiv.innerHTML = '<div class="error-box">Error: ' + error.message + '</div>';
    });
}

function runClassCheck() {
    const resultDiv = document.getElementById('class-check-result');
    resultDiv.innerHTML = '<div class="loading">Checking classes</div>';
    
    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=sekolah_admin_tool&type=check_classes&_wpnonce=' + sekolahAdminNonce
    })
    .then(response => response.json())
    .then(data => {
        if (!data.data || data.data.length === 0) {
            resultDiv.innerHTML = '<div class="error-box">No classes found in database</div>';
            return;
        }
        
        let html = '<table class="result-table">';
        html += '<tr>';
        html += '<th>Current</th>';
        html += '<th>Valid SMP?</th>';
        html += '<th>Normalized</th>';
        html += '<th>Student Count</th>';
        html += '<th>Status</th>';
        html += '</tr>';
        
        data.data.forEach(item => {
            const validBadge = item.valid ? 
                '<span class="badge badge-success">✓ Valid</span>' : 
                '<span class="badge badge-warning">⚠ Invalid</span>';
            
            const status = item.needs_migration ? 
                '<span class="badge badge-danger">Need Migration</span>' : 
                '<span class="badge badge-success">OK</span>';
            
            html += '<tr>';
            html += '<td><strong>' + item.current + '</strong></td>';
            html += '<td>' + validBadge + '</td>';
            html += '<td>' + item.normalized + '</td>';
            html += '<td>' + item.count + '</td>';
            html += '<td>' + status + '</td>';
            html += '</tr>';
        });
        
        html += '</table>';
        resultDiv.innerHTML = html;
    })
    .catch(error => {
        resultDiv.innerHTML = '<div class="error-box">Error: ' + error.message + '</div>';
    });
}

function confirmMigration() {
    if (!confirm('⚠️ This will convert all SMA format classes to SMP format. Continue?')) {
        return;
    }
    
    const resultDiv = document.getElementById('migration-result');
    resultDiv.innerHTML = '<div class="loading">Running migration</div>';
    
    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=sekolah_admin_tool&type=migrate_classes&_wpnonce=' + sekolahAdminNonce
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let html = '<div class="success-box">';
            html += '<strong>✓ Migration Completed Successfully</strong>';
            html += '<br>' + data.data.message;
            html += '</div>';
            resultDiv.innerHTML = html;
        } else {
            resultDiv.innerHTML = '<div class="error-box">Migration failed</div>';
        }
    })
    .catch(error => {
        resultDiv.innerHTML = '<div class="error-box">Error: ' + error.message + '</div>';
    });
}

function runFormatValidation() {
    const resultDiv = document.getElementById('format-validation-result');
    resultDiv.innerHTML = '<div class="loading">Testing format validation</div>';
    
    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=sekolah_admin_tool&type=validate_format&_wpnonce=' + sekolahAdminNonce
    })
    .then(response => response.json())
    .then(data => {
        let html = '<table class="result-table">';
        html += '<tr>';
        html += '<th>Input</th>';
        html += '<th>Valid?</th>';
        html += '<th>Normalized</th>';
        html += '<th>Level</th>';
        html += '<th>Letter</th>';
        html += '</tr>';
        
        data.data.forEach(item => {
            const validBadge = item.is_valid ? 
                '<span class="badge badge-success">✓</span>' : 
                '<span class="badge badge-info">→</span>';
            
            html += '<tr>';
            html += '<td><strong>' + item.input + '</strong></td>';
            html += '<td>' + validBadge + '</td>';
            html += '<td>' + item.normalized + '</td>';
            html += '<td>' + item.level + '</td>';
            html += '<td>' + (item.letter || '-') + '</td>';
            html += '</tr>';
        });
        
        html += '</table>';
        resultDiv.innerHTML = html;
    })
    .catch(error => {
        resultDiv.innerHTML = '<div class="error-box">Error: ' + error.message + '</div>';
    });
}
</script>
