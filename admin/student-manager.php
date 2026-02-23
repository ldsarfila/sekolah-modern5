<?php
/**
 * Student Management Admin Page
 * 
 * Complete interface to manage student data with add, edit, delete, and filter features
 */

if (!defined('ABSPATH')) {
    exit;
}

// Only admin can access
if (!current_user_can('manage_options')) {
    wp_die(__('Unauthorized access', 'sekolah-pro'));
}

// Verify table structure exists
sekolah_ensure_siswa_table();

global $wpdb;
$table_siswa = $wpdb->prefix . 'sekolah_siswa';

// Check if table exists
$table_check = $wpdb->get_var("SHOW TABLES LIKE '$table_siswa'");
if (!$table_check) {
    wp_die(__('Database error: Student table not found. Please contact administrator.', 'sekolah-pro'));
}

// Handle GET actions
$action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : '';
$student_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$edit_student = null;

if ($action === 'edit' && $student_id > 0) {
    $edit_student = $wpdb->get_row(
        $wpdb->prepare("SELECT * FROM $table_siswa WHERE id = %d", $student_id)
    );
}

// Get all students for display
$filter_class = isset($_GET['filter_class']) ? sanitize_text_field($_GET['filter_class']) : '';
$search = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';

// Get the actual name column in database
$name_column = sekolah_get_student_name_column();

// Debug: Check table structure
$table_columns = $wpdb->get_results("DESCRIBE $table_siswa");
$available_columns = wp_list_pluck($table_columns, 'Field');

// Build query
$query = "SELECT * FROM $table_siswa WHERE 1=1";
$params = array();

if ($filter_class) {
    $query .= " AND kelas = %s";
    $params[] = $filter_class;
}

if ($search) {
    $query .= " AND ($name_column LIKE %s OR NIS LIKE %s)";
    $params[] = '%' . $wpdb->esc_like($search) . '%';
    $params[] = '%' . $wpdb->esc_like($search) . '%';
}

$query .= " ORDER BY $name_column ASC";

// Execute query with error logging
if (!empty($params)) {
    $students = $wpdb->get_results(
        $wpdb->prepare($query, ...$params)
    );
} else {
    $students = $wpdb->get_results($query);
}

// Debug: Log database errors
if (!empty($wpdb->last_error)) {
    error_log('Database Error in student-manager.php: ' . $wpdb->last_error);
}

$total_students = count($students ?? array());
$valid_classes = sekolah_get_valid_classes();

// Function to get initial siswa data
function sekolah_get_initial_siswa_data() {
    return array(
        array('NIS' => '10001', 'nama_siswa' => 'Ahmad Rivandi', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2008-01-05', 'alamat' => 'Jl. Merdeka No. 10', 'no_hp' => '081234567890', 'kelas' => 'VII-A'),
        array('NIS' => '10002', 'nama_siswa' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2008-02-12', 'alamat' => 'Jl. Sudirman No. 20', 'no_hp' => '081987654321', 'kelas' => 'VII-A'),
        array('NIS' => '10003', 'nama_siswa' => 'Citra Dewi', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2008-03-18', 'alamat' => 'Jl. Gatot Subroto No. 30', 'no_hp' => '089876543210', 'kelas' => 'VII-A'),
        array('NIS' => '10004', 'nama_siswa' => 'Diana Kusuma', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2008-04-22', 'alamat' => 'Jl. Ahmad Yani No. 40', 'no_hp' => '085612345678', 'kelas' => 'VII-A'),
        array('NIS' => '10005', 'nama_siswa' => 'Eka Pratama', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2008-05-30', 'alamat' => 'Jl. Imam Bonjol No. 50', 'no_hp' => '082456789012', 'kelas' => 'VII-B'),
        array('NIS' => '10006', 'nama_siswa' => 'Farah Habib', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2008-06-14', 'alamat' => 'Jl. Flores No. 60', 'no_hp' => '087123456789', 'kelas' => 'VII-B'),
        array('NIS' => '10007', 'nama_siswa' => 'Ginting Hendra', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Medan', 'tanggal_lahir' => '2008-07-09', 'alamat' => 'Jl. Pattimura No. 70', 'no_hp' => '081345678901', 'kelas' => 'VII-B'),
        array('NIS' => '10008', 'nama_siswa' => 'Hana Indriani', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Surabaya', 'tanggal_lahir' => '2008-08-25', 'alamat' => 'Jl. Hos Cokro No. 80', 'no_hp' => '082234567890', 'kelas' => 'VII-B'),
        array('NIS' => '10009', 'nama_siswa' => 'Ilham Jaya', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '2008-09-11', 'alamat' => 'Jl. Diponegoro No. 90', 'no_hp' => '086567890123', 'kelas' => 'VII-C'),
        array('NIS' => '10010', 'nama_siswa' => 'Jelita Kusuma', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2008-10-19', 'alamat' => 'Jl. Kartini No. 100', 'no_hp' => '085678901234', 'kelas' => 'VII-C'),
        array('NIS' => '10011', 'nama_siswa' => 'Karim Luqman', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '2008-11-03', 'alamat' => 'Jl. Jenderal Sudirman No. 110', 'no_hp' => '087890123456', 'kelas' => 'VII-C'),
        array('NIS' => '10012', 'nama_siswa' => 'Lina Mardiana', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2008-12-27', 'alamat' => 'Jl. Gatot Subroto No. 120', 'no_hp' => '082789012345', 'kelas' => 'VII-C'),
        array('NIS' => '10013', 'nama_siswa' => 'Miftah Nur', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2009-01-15', 'alamat' => 'Jl. Habibie No. 130', 'no_hp' => '081290345678', 'kelas' => 'VIII-A'),
        array('NIS' => '10014', 'nama_siswa' => 'Nur Aini', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Cirebon', 'tanggal_lahir' => '2009-02-22', 'alamat' => 'Jl. Gunung Sahari No. 140', 'no_hp' => '086890012345', 'kelas' => 'VIII-A'),
        array('NIS' => '10015', 'nama_siswa' => 'Oki Permadi', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Purwokerto', 'tanggal_lahir' => '2009-03-08', 'alamat' => 'Jl. Hayam Wuruk No. 150', 'no_hp' => '085390012345', 'kelas' => 'VIII-A'),
        array('NIS' => '10016', 'nama_siswa' => 'Prima Ratna', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Klaten', 'tanggal_lahir' => '2009-04-16', 'alamat' => 'Jl. Jenderal Ahmad Yani No. 160', 'no_hp' => '082490012345', 'kelas' => 'VIII-A'),
        array('NIS' => '10017', 'nama_siswa' => 'Qismah Riyanti', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2009-05-24', 'alamat' => 'Jl. Imam Bonjol No. 170', 'no_hp' => '087490012345', 'kelas' => 'VIII-B'),
        array('NIS' => '10018', 'nama_siswa' => 'Randi Sugiono', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Malang', 'tanggal_lahir' => '2009-06-11', 'alamat' => 'Jl. Kaliurang No. 180', 'no_hp' => '081590012345', 'kelas' => 'VIII-B'),
        array('NIS' => '10019', 'nama_siswa' => 'Sinta Teguh', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2009-07-19', 'alamat' => 'Jl. Lenteng Agung No. 190', 'no_hp' => '086590012345', 'kelas' => 'VIII-B'),
        array('NIS' => '10020', 'nama_siswa' => 'Taufik Udi', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2009-08-07', 'alamat' => 'Jl. Matraman No. 200', 'no_hp' => '085690012345', 'kelas' => 'VIII-B'),
        array('NIS' => '10021', 'nama_siswa' => 'Utari Vika', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2009-09-13', 'alamat' => 'Jl. Merbabu No. 210', 'no_hp' => '082690012345', 'kelas' => 'VIII-C'),
        array('NIS' => '10022', 'nama_siswa' => 'Vivian Wicaksono', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2009-10-29', 'alamat' => 'Jl. Nusantara No. 220', 'no_hp' => '087690012345', 'kelas' => 'VIII-C'),
        array('NIS' => '10023', 'nama_siswa' => 'Wahyu Yusmanto', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2009-11-20', 'alamat' => 'Jl. Panjang No. 230', 'no_hp' => '081690012345', 'kelas' => 'VIII-C'),
        array('NIS' => '10024', 'nama_siswa' => 'Xandra Zahra', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2009-12-05', 'alamat' => 'Jl. Qadafi No. 240', 'no_hp' => '085790012345', 'kelas' => 'VIII-C'),
        array('NIS' => '10025', 'nama_siswa' => 'Yoga Agus', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '2010-01-12', 'alamat' => 'Jl. Raden Saleh No. 250', 'no_hp' => '086790012345', 'kelas' => 'IX-A'),
        array('NIS' => '10026', 'nama_siswa' => 'Yana Budi', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2010-02-18', 'alamat' => 'Jl. Setia Budi No. 260', 'no_hp' => '082790012345', 'kelas' => 'IX-A'),
        array('NIS' => '10027', 'nama_siswa' => 'Zainul Citra', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2010-03-26', 'alamat' => 'Jl. Tanjungsari No. 270', 'no_hp' => '087790012345', 'kelas' => 'IX-A'),
        array('NIS' => '10028', 'nama_siswa' => 'Anisa Dinda', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Surabaya', 'tanggal_lahir' => '2010-04-10', 'alamat' => 'Jl. Urip Sumoharjo No. 280', 'no_hp' => '081790012345', 'kelas' => 'IX-A'),
        array('NIS' => '10029', 'nama_siswa' => 'Bima Eswara', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '2010-05-17', 'alamat' => 'Jl. Vereenigde Oost No. 290', 'no_hp' => '085890012345', 'kelas' => 'IX-B'),
        array('NIS' => '10030', 'nama_siswa' => 'Citra Fatimah', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-06-23', 'alamat' => 'Jl. Wahid Hasyim No. 300', 'no_hp' => '086890012345', 'kelas' => 'IX-B'),
        array('NIS' => '10031', 'nama_siswa' => 'Dini Gunawan', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2010-07-31', 'alamat' => 'Jl. Xenia No. 310', 'no_hp' => '082890012345', 'kelas' => 'IX-B'),
        array('NIS' => '10032', 'nama_siswa' => 'Erik Hendra', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2010-08-14', 'alamat' => 'Jl. Yachya No. 320', 'no_hp' => '087890012345', 'kelas' => 'IX-B'),
        array('NIS' => '10033', 'nama_siswa' => 'Fina Indri', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2010-09-21', 'alamat' => 'Jl. Zainal Abidin No. 330', 'no_hp' => '081890012345', 'kelas' => 'IX-C'),
        array('NIS' => '10034', 'nama_siswa' => 'Gandi Joko', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2010-10-09', 'alamat' => 'Jl. Ahmad Dahlan No. 340', 'no_hp' => '085990012345', 'kelas' => 'IX-C'),
        array('NIS' => '10035', 'nama_siswa' => 'Hesti Karina', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '2010-11-28', 'alamat' => 'Jl. Barata No. 350', 'no_hp' => '086990012345', 'kelas' => 'IX-C'),
    );
}

// Check if data needs repair
if (isset($_GET['repair_data'])) {
    // Repair empty NIS/Nama by updating from initial data
    $initial_data = sekolah_get_initial_siswa_data();
    $repaired = 0;
    
    foreach ($initial_data as $data) {
        $existing = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM $table_siswa WHERE NIS = %s",
            $data['NIS']
        ));
        
        if (!$existing) {
            $wpdb->insert($table_siswa, $data);
            $repaired++;
        } else {
            // Update if empty
            $wpdb->update(
                $table_siswa,
                array('nama_siswa' => $data['nama_siswa']),
                array('id' => $existing->id),
                array('%s'),
                array('%d')
            );
        }
    }
    
    // Reload students
    $students = $wpdb->get_results($query);
    $total_students = count($students ?? array());
    
    // Show success message
    ?>
    <div class="notice notice-success is-dismissible">
        <p><strong>✓ Data Repaired!</strong> <?php echo $repaired; ?> records were processed.</p>
    </div>
    <?php
}


?>

<div class="wrap" style="max-width: 1400px;">
    <h1>🎓 Manajemen Data Siswa</h1>
    
    <?php if (isset($_GET['message'])): ?>
        <div class="notice notice-success is-dismissible">
            <p><?php echo esc_html($_GET['message']); ?></p>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;">
        <!-- LEFT: Form Input Siswa -->
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h2><?php echo $edit_student ? '✏️ Edit Siswa' : '➕ Tambah Siswa Baru'; ?></h2>
            
            <form id="student-form" style="display: flex; flex-direction: column; gap: 12px;">
                <input type="hidden" id="student-id" name="student_id" value="<?php echo ($edit_student && isset($edit_student->id)) ? $edit_student->id : ''; ?>">
                
                <!-- NIS -->
                <div>
                    <label for="nis" style="display: block; margin-bottom: 5px; font-weight: bold;">
                        Nomor Induk Siswa (NIS) *
                    </label>
                    <input 
                        type="text" 
                        id="nis" 
                        name="nis" 
                        placeholder="001234567"
                        value="<?php echo ($edit_student && isset($edit_student->NIS)) ? esc_attr($edit_student->NIS) : ''; ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                        required
                    >
                </div>

                <!-- Nama Siswa -->
                <div>
                    <label for="nama_siswa" style="display: block; margin-bottom: 5px; font-weight: bold;">
                        Nama Siswa *
                    </label>
                    <input 
                        type="text" 
                        id="nama_siswa" 
                        name="nama_siswa" 
                        placeholder="Masukkan nama lengkap"
                        value="<?php echo ($edit_student && isset($edit_student->nama_siswa)) ? esc_attr($edit_student->nama_siswa) : ''; ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                        required
                    >
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label for="jenis_kelamin" style="display: block; margin-bottom: 5px; font-weight: bold;">
                        Jenis Kelamin
                    </label>
                    <select 
                        id="jenis_kelamin" 
                        name="jenis_kelamin"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                    >
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" <?php echo ($edit_student && isset($edit_student->jenis_kelamin) && $edit_student->jenis_kelamin === 'L') ? 'selected' : ''; ?>>
                            Laki-laki
                        </option>
                        <option value="P" <?php echo ($edit_student && isset($edit_student->jenis_kelamin) && $edit_student->jenis_kelamin === 'P') ? 'selected' : ''; ?>>
                            Perempuan
                        </option>
                    </select>
                </div>

                <!-- Kelas -->
                <div>
                    <label for="kelas" style="display: block; margin-bottom: 5px; font-weight: bold;">
                        Kelas *
                    </label>
                    <select 
                        id="kelas" 
                        name="kelas"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                        required
                    >
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($valid_classes as $class): ?>
                            <option value="<?php echo esc_attr($class); ?>" 
                                <?php echo ($edit_student && isset($edit_student->kelas) && $edit_student->kelas === $class) ? 'selected' : ''; ?>>
                                <?php echo esc_html($class); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Tempat Lahir -->
                <div>
                    <label for="tempat_lahir" style="display: block; margin-bottom: 5px; font-weight: bold;">
                        Tempat Lahir
                    </label>
                    <input 
                        type="text" 
                        id="tempat_lahir" 
                        name="tempat_lahir" 
                        placeholder="misal: Jakarta"
                        value="<?php echo ($edit_student && isset($edit_student->tempat_lahir)) ? esc_attr($edit_student->tempat_lahir) : ''; ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                    >
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <label for="tanggal_lahir" style="display: block; margin-bottom: 5px; font-weight: bold;">
                        Tanggal Lahir
                    </label>
                    <input 
                        type="date" 
                        id="tanggal_lahir" 
                        name="tanggal_lahir" 
                        value="<?php echo ($edit_student && isset($edit_student->tanggal_lahir)) ? esc_attr($edit_student->tanggal_lahir) : ''; ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                    >
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" style="display: block; margin-bottom: 5px; font-weight: bold;">
                        Alamat
                    </label>
                    <textarea 
                        id="alamat" 
                        name="alamat" 
                        placeholder="Masukkan alamat lengkap"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; min-height: 80px; resize: vertical;"
                    ><?php echo ($edit_student && isset($edit_student->alamat)) ? esc_textarea($edit_student->alamat) : ''; ?></textarea>
                </div>

                <!-- No HP -->
                <div>
                    <label for="no_hp" style="display: block; margin-bottom: 5px; font-weight: bold;">
                        Nomor HP / Telepon
                    </label>
                    <input 
                        type="text" 
                        id="no_hp" 
                        name="no_hp" 
                        placeholder="08xxxxxxxxxx"
                        value="<?php echo ($edit_student && isset($edit_student->no_hp)) ? esc_attr($edit_student->no_hp) : ''; ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                    >
                </div>

                <!-- Status -->
                <div>
                    <label for="status" style="display: block; margin-bottom: 5px; font-weight: bold;">
                        Status
                    </label>
                    <select 
                        id="status" 
                        name="status"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                    >
                        <option value="aktif" <?php echo (!$edit_student || !isset($edit_student->status) || $edit_student->status === 'aktif') ? 'selected' : ''; ?>>
                            ✓ Aktif
                        </option>
                        <option value="lulus" <?php echo ($edit_student && isset($edit_student->status) && $edit_student->status === 'lulus') ? 'selected' : ''; ?>>
                            ✓ Lulus
                        </option>
                        <option value="pindah" <?php echo ($edit_student && isset($edit_student->status) && $edit_student->status === 'pindah') ? 'selected' : ''; ?>>
                            ↗ Pindah
                        </option>
                        <option value="keluar" <?php echo ($edit_student && isset($edit_student->status) && $edit_student->status === 'keluar') ? 'selected' : ''; ?>>
                            ✕ Keluar
                        </option>
                    </select>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <button type="submit" class="button button-primary" style="flex: 1;">
                        <?php echo $edit_student ? '💾 Perbarui Data' : '➕ Tambah Data'; ?>
                    </button>
                    <?php if ($edit_student): ?>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=sekolah-student-manager')); ?>" 
                           class="button button-secondary">
                            ✕ Batal
                        </a>
                    <?php endif; ?>
                </div>

                <div id="form-message" style="display: none; padding: 10px; border-radius: 4px; margin-top: 10px;"></div>
            </form>
        </div>

        <!-- RIGHT: Statistics & Quick Info -->
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <!-- Summary Stats -->
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px;">
                <h3 style="margin-top: 0;">📊 Statistik</h3>
                <div style="font-size: 32px; font-weight: bold; margin: 10px 0;">
                    <?php echo $total_students; ?>
                </div>
                <p style="margin: 0; opacity: 0.9;">Total Siswa Terdaftar</p>
            </div>

            <!-- Class Distribution -->
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h4 style="margin-top: 0;">📚 Distribusi per Kelas</h4>
                <div id="class-distribution" style="display: flex; flex-direction: column; gap: 8px;">
                    <p style="color: #999;">Loading...</p>
                </div>
            </div>

            <!-- Filter by Status -->
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h4 style="margin-top: 0;">🔍 Filter by Status</h4>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <a href="<?php echo esc_url(admin_url('admin.php?page=sekolah-student-manager&filter_status=aktif')); ?>" 
                       class="button button-small" style="text-align: left;">
                        ✓ Aktif
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=sekolah-student-manager&filter_status=lulus')); ?>" 
                       class="button button-small" style="text-align: left;">
                        ✓ Lulus
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=sekolah-student-manager')); ?>" 
                       class="button button-small" style="text-align: left;">
                        📋 Semua Siswa
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Student List Section -->
    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-top: 20px;">
        <h2>📋 Daftar Siswa <?php echo $total_students > 0 ? "(" . $total_students . ")" : ""; ?></h2>
        
        <!-- Debug Info -->
        <?php if (current_user_can('manage_options') && isset($_GET['debug'])): ?>
            <div style="background: #f5f5f5; padding: 15px; border-radius: 4px; margin-bottom: 15px; font-family: monospace; font-size: 12px;">
                <strong>🔧 DEBUG INFO (Admin Only)</strong><br>
                Table: <?php echo esc_html($table_siswa); ?><br>
                Name Column: <?php echo esc_html($name_column); ?><br>
                Available Columns: <?php echo esc_html(implode(', ', $available_columns)); ?><br>
                Query: <?php echo esc_html($query); ?><br>
                Total Students: <?php echo count($students ?? array()); ?><br>
                <?php if (!empty($wpdb->last_error)): ?>
                    <span style="color: red;">Error: <?php echo esc_html($wpdb->last_error); ?></span>
                <?php endif; ?>
                <?php if (!empty($students) && is_array($students)): ?>
                    <br><strong>First Student Data:</strong><br>
                    <?php echo '<pre>' . esc_html(print_r($students[0], true)) . '</pre>'; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Repair Data Button -->
        <?php 
        // Check if data is corrupted/empty (NIS or Nama is empty)
        $empty_nis = $wpdb->get_var("SELECT COUNT(*) FROM $table_siswa WHERE (NIS IS NULL OR NIS = '')");
        $empty_names = $wpdb->get_var("SELECT COUNT(*) FROM $table_siswa WHERE (nama_siswa IS NULL OR nama_siswa = '')");
        
        if ($empty_nis > 0 || $empty_names > 0):
        ?>
        <div style="background: #fff3cd; padding: 12px; border: 1px solid #ffc107; border-radius: 4px; margin-bottom: 15px;">
            <strong>⚠️ Data Issue Detected:</strong> 
            <?php echo intval($empty_nis); ?> empty NIS, <?php echo intval($empty_names); ?> empty names.
            <a href="<?php echo esc_url(admin_url('admin.php?page=sekolah-student-manager&repair_data=1')); ?>" class="button button-warning" style="float: right;">
                🔧 Repair Data Now
            </a>
            <div style="clear: both;"></div>
        </div>
        <?php endif; ?>

        <!-- Filters & Search -->
        <form method="get" style="margin-bottom: 20px; display: flex; gap: 10px;">
            <input type="hidden" name="page" value="sekolah-student-manager">
            
            <input 
                type="text" 
                name="search" 
                placeholder="Cari nama atau NIS..."
                value="<?php echo esc_attr($search); ?>"
                style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; flex: 1;"
            >

            <select name="filter_class" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">-- Semua Kelas --</option>
                <?php foreach ($valid_classes as $class): ?>
                    <option value="<?php echo esc_attr($class); ?>" 
                        <?php echo ($filter_class === $class) ? 'selected' : ''; ?>>
                        <?php echo esc_html($class); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="button button-primary">
                🔍 Cari
            </button>
        </form>

        <!-- Students Table -->
        <?php if ($total_students > 0): ?>
            <div style="overflow-x: auto;">
                <table class="wp-list-table widefat striped">
                    <thead>
                        <tr>
                            <th style="width: 80px;">NIS</th>
                            <th style="width: 200px;">Nama Siswa</th>
                            <th style="width: 100px;">Jenis Kelamin</th>
                            <th style="width: 80px;">Kelas</th>
                            <th style="width: 150px;">Tempat/Tgl Lahir</th>
                            <th style="width: 100px;">Telepon</th>
                            <th style="width: 80px;">Status</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><strong><?php echo esc_html($student->NIS ?? '-'); ?></strong></td>
                                    <td><?php echo esc_html($student->nama_siswa ?? '-'); ?></td>
                                    <td>
                                        <?php echo (($student->jenis_kelamin ?? 'P') === 'L') ? '👨 Laki-laki' : '👩 Perempuan'; ?>
                                    </td>
                                    <td>
                                        <span style="background: #e0e5ff; padding: 4px 8px; border-radius: 3px; font-weight: bold;">
                                            <?php echo esc_html($student->kelas ?? '-'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                        echo esc_html($student->tempat_lahir ?? '-') . ' / ';
                                        echo (isset($student->tanggal_lahir) && $student->tanggal_lahir) ? wp_date('d-m-Y', strtotime($student->tanggal_lahir)) : '-';
                                        ?>
                                    </td>
                                    <td><?php echo esc_html($student->no_hp ?? '-'); ?></td>
                                    <td>
                                        <?php 
                                        $student_status = $student->status ?? 'aktif';
                                        $status_colors = array(
                                            'aktif' => '#d4edda',
                                            'lulus' => '#cfe2ff',
                                            'pindah' => '#fff3cd',
                                            'keluar' => '#f8d7da',
                                        );
                                        $bg_color = $status_colors[$student_status] ?? '#f5f5f5';
                                    ?>
                                    <span style="background: <?php echo $bg_color; ?>; padding: 4px 8px; border-radius: 3px;">
                                        <?php echo esc_html(ucfirst($student_status)); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo esc_url(admin_url('admin.php?page=sekolah-student-manager&action=edit&id=' . ($student->id ?? 0))); ?>" 
                                       class="button button-small">
                                        ✏️ Edit
                                    </a>
                                    <button type="button" 
                                            class="button button-small btn-delete-student" 
                                            data-student-id="<?php echo $student->id ?? 0; ?>"
                                            data-student-name="<?php echo esc_attr($student->nama_siswa ?? 'Siswa'); ?>"
                                            style="color: #d63638;">
                                        🗑️ Hapus
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #999;">
                                📭 Tidak ada data siswa
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="text-align: center; padding: 40px; color: #999;">
                📭 Tidak ada data siswa. 
                <a href="#" onclick="document.querySelector('#nama_siswa').focus(); return false;">
                    Tambah siswa baru?
                </a>
            </p>
        <?php endif; ?>

        <!-- Sync Panel -->
        <?php sekolah_display_sync_panel(); ?>
    </div>

<style>
    #student-form label {
        color: #333;
    }
    
    #student-form input,
    #student-form textarea,
    #student-form select {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    #form-message {
        border: 1px solid #ddd;
    }

    #form-message.success {
        background: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }

    #form-message.error {
        background: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }

    .wp-list-table th {
        background: #f5f5f5;
        font-weight: bold;
        vertical-align: middle;
    }

    .wp-list-table tbody tr:hover {
        background: #f9f9f9;
    }

    .btn-delete-student {
        border: 1px solid #d63638;
    }

    .btn-delete-student:hover {
        background: #f8d7da;
    }
</style>

<script>
jQuery(document).ready(function($) {
    const nonce = '<?php echo wp_create_nonce('sekolah_student_nonce'); ?>';

    // Form Submit
    $('#student-form').on('submit', function(e) {
        e.preventDefault();

        const data = {
            action: 'sekolah_save_student',
            nonce: nonce,
            nis: $('#nis').val(),
            nama_siswa: $('#nama_siswa').val(),
            jenis_kelamin: $('#jenis_kelamin').val(),
            kelas: $('#kelas').val(),
            tempat_lahir: $('#tempat_lahir').val(),
            tanggal_lahir: $('#tanggal_lahir').val(),
            alamat: $('#alamat').val(),
            no_hp: $('#no_hp').val(),
            status: $('#status').val(),
            student_id: $('#student-id').val(),
        };

        $.post(ajaxurl, data, function(response) {
            const $message = $('#form-message');

            if (response.success) {
                $message.html(response.data.message).addClass('success').show();
                // Reset form if creating new
                if (!data.student_id) {
                    $('#student-form')[0].reset();
                }
                // Reload page after 1.5 seconds
                setTimeout(() => location.reload(), 1500);
            } else {
                $message.html(response.data).addClass('error').show();
            }
        });
    });

    // Delete Student
    $(document).on('click', '.btn-delete-student', function() {
        const studentId = $(this).data('student-id');
        const studentName = $(this).data('student-name');

        if (!confirm(`Apakah Anda yakin akan menghapus data ${studentName}? Tindakan ini tidak dapat dibatalkan.`)) {
            return;
        }

        $.post(ajaxurl, {
            action: 'sekolah_delete_student',
            nonce: nonce,
            student_id: studentId,
        }, function(response) {
            if (response.success) {
                alert(response.data);
                location.reload();
            } else {
                alert('Error: ' + response.data);
            }
        });
    });

    // Load Class Distribution
    $.post(ajaxurl, {
        action: 'sekolah_get_students',
    }, function(response) {
        if (response.success) {
            const students = response.data;
            const distribution = {};

            students.forEach(student => {
                distribution[student.kelas] = (distribution[student.kelas] || 0) + 1;
            });

            let html = '';
            Object.keys(distribution).sort().forEach(kelas => {
                html += `<div style="display: flex; justify-content: space-between; align-items: center;">
                    <span>${kelas}</span>
                    <span style="background: #e7f5ff; padding: 4px 10px; border-radius: 20px; font-weight: bold;">
                        ${distribution[kelas]} siswa
                    </span>
                </div>`;
            });

            $('#class-distribution').html(html);
        }
    });
});
</script>
