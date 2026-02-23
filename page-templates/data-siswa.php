<?php
/**
 * Template Name: Data Siswa
 * Template Post Type: page
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

// Redirect if not logged in or not a teacher
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

$current_user = wp_get_current_user();
if (!in_array('guru', $current_user->roles) && !in_array('administrator', $current_user->roles)) {
    wp_redirect(home_url());
    exit;
}

get_header();
?>

<div class="portal-page">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block portal-sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/portal-guru')); ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/input-nilai')); ?>">
                                <i class="bi bi-journal-text"></i> Input Nilai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/input-absensi')); ?>">
                                <i class="bi bi-calendar-check"></i> Input Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/upload-materi')); ?>">
                                <i class="bi bi-cloud-upload"></i> Upload Elearning
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/jadwal-mengajar')); ?>">
                                <i class="bi bi-calendar-week"></i> Jadwal Mengajar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo esc_url(home_url('/data-siswa')); ?>">
                                <i class="bi bi-people"></i> Data Siswa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo esc_url(home_url('/rapor-siswa')); ?>">
                                <i class="bi bi-file-earmark-text"></i> Cetak Rapor
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 portal-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                    <h1 class="h2">Data Siswa</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
                    </div>
                </div>
                
                <!-- Filter Data Siswa -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Pilih Kelas</label>
                                <select class="form-select" id="filterKelasSiswa">
                                    <option value="">Semua Kelas</option>
                                    <option value="X-IPA-1">X IPA 1</option>
                                    <option value="X-IPA-2">X IPA 2</option>
                                    <option value="X-IPS-1">X IPS 1</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Cari Siswa</label>
                                <input type="text" class="form-control" id="filterNamaSiswa" placeholder="Nama atau NIS...">
                            </div>
                            <div class="col-md-4 d-flex align-items-end gap-2">
                                <button class="btn btn-primary flex-grow-1" id="filterBtnSiswa">
                                    <i class="bi bi-search"></i> Cari
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Tambah Siswa Manual -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-person-plus"></i> Tambah Siswa Manual</h5>
                    </div>
                    <div class="card-body form-tambah-siswa">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">NIS</label>
                                <input type="text" class="form-control" id="nisiInput" placeholder="10001">
                                <div class="form-validation-error" id="nisiError">NIS tidak boleh kosong</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nama Siswa</label>
                                <input type="text" class="form-control" id="namaInput" placeholder="Ahmad Rivandi">
                                <div class="form-validation-error" id="namaError">Nama tidak boleh kosong</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="jenisKelaminInput">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-Laki">Laki-Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <div class="form-validation-error" id="jenisKelaminError">Jenis kelamin harus dipilih</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" id="tempatLahirInput" placeholder="Jakarta">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tglLahirInput">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kelas</label>
                                <select class="form-select" id="kelasInput">
                                    <option value="">Pilih Kelas</option>
                                    <option value="X-IPA-1">X IPA 1</option>
                                    <option value="X-IPA-2">X IPA 2</option>
                                    <option value="X-IPS-1">X IPS 1</option>
                                </select>
                                <div class="form-validation-error" id="kelasError">Kelas harus dipilih</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamatInput" placeholder="Jl. Merdeka No. 10" rows="2"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">No. HP</label>
                                <input type="text" class="form-control" id="noHpInput" placeholder="081234567890">
                            </div>
                        </div>

                        <button type="button" class="btn btn-add" id="tambahSiswaBtn">
                            <i class="bi bi-plus-circle"></i> Tambah Siswa
                        </button>
                    </div>
                </div>

                <!-- Import/Export Tools -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-arrow-left-right"></i> Import/Export Data Siswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success flex-grow-1" id="exportBtn">
                                        <i class="bi bi-cloud-download"></i> Export ke Excel
                                    </button>
                                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#exportModal" title="Pilih format & opsi export">
                                        <i class="bi bi-gear"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-warning flex-grow-1" id="importBtn" data-bs-toggle="modal" data-bs-target="#importModal">
                                        <i class="bi bi-cloud-upload"></i> Import dari Excel
                                    </button>
                                    <button class="btn btn-secondary" id="downloadTemplateBtn">
                                        <i class="bi bi-file-earmark-spreadsheet"></i> Template
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Siswa -->
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-people"></i> Daftar Siswa Kelas X IPA 1</h5>
                        <span class="badge bg-light text-primary">35 Siswa</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Tempat/Tgl Lahir</th>
                                        <th>Alamat</th>
                                        <th>No. HP</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>10001</td>
                                        <td>Ahmad Rivandi</td>
                                        <td>Laki-Laki</td>
                                        <td>Jakarta, 05 Jan 2008</td>
                                        <td>Jl. Merdeka No. 10</td>
                                        <td>081234567890</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>10002</td>
                                        <td>Budi Santoso</td>
                                        <td>Laki-Laki</td>
                                        <td>Bogor, 12 Feb 2008</td>
                                        <td>Jl. Sudirman No. 20</td>
                                        <td>081987654321</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>10003</td>
                                        <td>Citra Dewi</td>
                                        <td>Perempuan</td>
                                        <td>Tangerang, 18 Mar 2008</td>
                                        <td>Jl. Gatot Subroto No. 30</td>
                                        <td>089876543210</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>10004</td>
                                        <td>Diana Kusuma</td>
                                        <td>Perempuan</td>
                                        <td>Depok, 22 Apr 2008</td>
                                        <td>Jl. Ahmad Yani No. 40</td>
                                        <td>085612345678</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>10005</td>
                                        <td>Eka Pratama</td>
                                        <td>Laki-Laki</td>
                                        <td>Jakarta, 30 May 2008</td>
                                        <td>Jl. Imam Bonjol No. 50</td>
                                        <td>082456789012</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td>10006</td>
                                        <td>Farah Habib</td>
                                        <td>Perempuan</td>
                                        <td>Bandung, 14 Jun 2008</td>
                                        <td>Jl. Flores No. 60</td>
                                        <td>087123456789</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td>10007</td>
                                        <td>Ginting Hendra</td>
                                        <td>Laki-Laki</td>
                                        <td>Medan, 09 Jul 2008</td>
                                        <td>Jl. Pattimura No. 70</td>
                                        <td>081345678901</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td>10008</td>
                                        <td>Hana Indriani</td>
                                        <td>Perempuan</td>
                                        <td>Surabaya, 25 Aug 2008</td>
                                        <td>Jl. Hos Cokro No. 80</td>
                                        <td>082234567890</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td>10009</td>
                                        <td>Ilham Jaya</td>
                                        <td>Laki-Laki</td>
                                        <td>Semarang, 11 Sep 2008</td>
                                        <td>Jl. Diponegoro No. 90</td>
                                        <td>086567890123</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td>10010</td>
                                        <td>Jelita Kusuma</td>
                                        <td>Perempuan</td>
                                        <td>Jakarta, 19 Oct 2008</td>
                                        <td>Jl. Kartini No. 100</td>
                                        <td>085678901234</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>11</td>
                                        <td>10011</td>
                                        <td>Karim Luqman</td>
                                        <td>Laki-Laki</td>
                                        <td>Yogyakarta, 03 Nov 2008</td>
                                        <td>Jl. Jenderal Sudirman No. 110</td>
                                        <td>087890123456</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>12</td>
                                        <td>10012</td>
                                        <td>Lina Mardiana</td>
                                        <td>Perempuan</td>
                                        <td>Bandung, 27 Dec 2008</td>
                                        <td>Jl. Gatot Subroto No. 120</td>
                                        <td>082789012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>13</td>
                                        <td>10013</td>
                                        <td>Miftah Nur</td>
                                        <td>Laki-Laki</td>
                                        <td>Bekasi, 15 Jan 2009</td>
                                        <td>Jl. Habibie No. 130</td>
                                        <td>081290345678</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>14</td>
                                        <td>10014</td>
                                        <td>Nur Aini</td>
                                        <td>Perempuan</td>
                                        <td>Cirebon, 22 Feb 2009</td>
                                        <td>Jl. Gunung Sahari No. 140</td>
                                        <td>086890012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>15</td>
                                        <td>10015</td>
                                        <td>Oki Permadi</td>
                                        <td>Laki-Laki</td>
                                        <td>Purwokerto, 08 Mar 2009</td>
                                        <td>Jl. Hayam Wuruk No. 150</td>
                                        <td>085390012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>16</td>
                                        <td>10016</td>
                                        <td>Prima Ratna</td>
                                        <td>Perempuan</td>
                                        <td>Klaten, 16 Apr 2009</td>
                                        <td>Jl. Jenderal Ahmad Yani No. 160</td>
                                        <td>082490012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>17</td>
                                        <td>10017</td>
                                        <td>Qismah Riyanti</td>
                                        <td>Perempuan</td>
                                        <td>Kediri, 24 May 2009</td>
                                        <td>Jl. Imam Bonjol No. 170</td>
                                        <td>087490012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>18</td>
                                        <td>10018</td>
                                        <td>Randi Sugiono</td>
                                        <td>Laki-Laki</td>
                                        <td>Malang, 11 Jun 2009</td>
                                        <td>Jl. Kaliurang No. 180</td>
                                        <td>081590012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>19</td>
                                        <td>10019</td>
                                        <td>Sinta Teguh</td>
                                        <td>Perempuan</td>
                                        <td>Jakarta, 19 Jul 2009</td>
                                        <td>Jl. Lenteng Agung No. 190</td>
                                        <td>086590012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>20</td>
                                        <td>10020</td>
                                        <td>Taufik Udi</td>
                                        <td>Laki-Laki</td>
                                        <td>Bogor, 07 Aug 2009</td>
                                        <td>Jl. Matraman No. 200</td>
                                        <td>085690012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>21</td>
                                        <td>10021</td>
                                        <td>Utari Vika</td>
                                        <td>Perempuan</td>
                                        <td>Tangerang, 13 Sep 2009</td>
                                        <td>Jl. Merbabu No. 210</td>
                                        <td>082690012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>22</td>
                                        <td>10022</td>
                                        <td>Vivian Wicaksono</td>
                                        <td>Perempuan</td>
                                        <td>Depok, 29 Oct 2009</td>
                                        <td>Jl. Nusantara No. 220</td>
                                        <td>087690012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>23</td>
                                        <td>10023</td>
                                        <td>Wahyu Yusmanto</td>
                                        <td>Laki-Laki</td>
                                        <td>Bandung, 20 Nov 2009</td>
                                        <td>Jl. Panjang No. 230</td>
                                        <td>081690012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>24</td>
                                        <td>10024</td>
                                        <td>Xandra Zahra</td>
                                        <td>Perempuan</td>
                                        <td>Jakarta, 05 Dec 2009</td>
                                        <td>Jl. Qadafi No. 240</td>
                                        <td>085790012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>25</td>
                                        <td>10025</td>
                                        <td>Yoga Agus</td>
                                        <td>Laki-Laki</td>
                                        <td>Semarang, 12 Jan 2010</td>
                                        <td>Jl. Raden Saleh No. 250</td>
                                        <td>086790012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>26</td>
                                        <td>10026</td>
                                        <td>Yana Budi</td>
                                        <td>Perempuan</td>
                                        <td>Bekasi, 18 Feb 2010</td>
                                        <td>Jl. Setia Budi No. 260</td>
                                        <td>082790012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>27</td>
                                        <td>10027</td>
                                        <td>Zainul Citra</td>
                                        <td>Laki-Laki</td>
                                        <td>Bandung, 26 Mar 2010</td>
                                        <td>Jl. Tanjungsari No. 270</td>
                                        <td>087790012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>28</td>
                                        <td>10028</td>
                                        <td>Anisa Dinda</td>
                                        <td>Perempuan</td>
                                        <td>Surabaya, 10 Apr 2010</td>
                                        <td>Jl. Urip Sumoharjo No. 280</td>
                                        <td>081790012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>29</td>
                                        <td>10029</td>
                                        <td>Bima Eswara</td>
                                        <td>Laki-Laki</td>
                                        <td>Yogyakarta, 17 May 2010</td>
                                        <td>Jl. Vereenigde Oost No. 290</td>
                                        <td>085890012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>30</td>
                                        <td>10030</td>
                                        <td>Citra Fatimah</td>
                                        <td>Perempuan</td>
                                        <td>Jakarta, 23 Jun 2010</td>
                                        <td>Jl. Wahid Hasyim No. 300</td>
                                        <td>086890012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>31</td>
                                        <td>10031</td>
                                        <td>Dini Gunawan</td>
                                        <td>Perempuan</td>
                                        <td>Bandung, 31 Jul 2010</td>
                                        <td>Jl. Xenia No. 310</td>
                                        <td>082890012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>32</td>
                                        <td>10032</td>
                                        <td>Erik Hendra</td>
                                        <td>Laki-Laki</td>
                                        <td>Bogor, 14 Aug 2010</td>
                                        <td>Jl. Yachya No. 320</td>
                                        <td>087890012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>33</td>
                                        <td>10033</td>
                                        <td>Fina Indri</td>
                                        <td>Perempuan</td>
                                        <td>Tangerang, 21 Sep 2010</td>
                                        <td>Jl. Zainal Abidin No. 330</td>
                                        <td>081890012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>34</td>
                                        <td>10034</td>
                                        <td>Gandi Joko</td>
                                        <td>Laki-Laki</td>
                                        <td>Depok, 09 Oct 2010</td>
                                        <td>Jl. Ahmad Dahlan No. 340</td>
                                        <td>085990012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>35</td>
                                        <td>10035</td>
                                        <td>Hesti Karina</td>
                                        <td>Perempuan</td>
                                        <td>Semarang, 28 Nov 2010</td>
                                        <td>Jl. Barata No. 350</td>
                                        <td>086990012345</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <nav aria-label="Page navigation" class="mt-3">
                            <ul class="pagination justify-content-center">
                                <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">Selanjutnya</a></li>
                            </ul>
                        </nav>

                        <!-- Form Input Nilai Per Siswa -->
                        <div class="mt-4" id="nilaiInputSection" style="display: none;">
                            <h5 class="mb-3"><i class="bi bi-pencil-square"></i> Input Nilai Siswa</h5>
                            <form id="nilaiForm">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No</th>
                                                <th>NIS</th>
                                                <th>Nama Siswa</th>
                                                <th>Nilai Harian</th>
                                                <th>Nilai Tugas</th>
                                                <th>Nilai UTS</th>
                                                <th>Nilai UAS</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="nilaiTableBody">
                                            <!-- Diisi dinamis berdasarkan kelas yang dipilih -->
                                        </tbody>
                                    </table>
                                </div>
                                <button type="submit" class="btn btn-success" id="submitNilaiBtn">
                                    <i class="bi bi-check-circle"></i> Simpan Nilai
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<!-- Modal Export Data Siswa -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-cloud-download"></i> Export Data Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Format File</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exportFormat" id="exportExcel" value="excel" checked>
                        <label class="form-check-label" for="exportExcel">
                            Excel (.xlsx)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exportFormat" id="exportCsv" value="csv">
                        <label class="form-check-label" for="exportCsv">
                            CSV (.csv)
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Data yang Akan Diexport</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="exportAllClasses" checked>
                        <label class="form-check-label" for="exportAllClasses">
                            Semua Kelas
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="exportSelectedClass">
                        <label class="form-check-label" for="exportSelectedClass">
                            Kelas Terpilih
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kolom yang Diexport</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="colNIS" checked>
                        <label class="form-check-label" for="colNIS">NIS</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="colNama" checked>
                        <label class="form-check-label" for="colNama">Nama Siswa</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="colJenisKelamin" checked>
                        <label class="form-check-label" for="colJenisKelamin">Jenis Kelamin</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="colTglLahir" checked>
                        <label class="form-check-label" for="colTglLahir">Tanggal Lahir</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="colAlamat" checked>
                        <label class="form-check-label" for="colAlamat">Alamat</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="colNoHP" checked>
                        <label class="form-check-label" for="colNoHP">No. HP</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="confirmExportBtn">
                    <i class="bi bi-download"></i> Export
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import Data Siswa -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="bi bi-cloud-upload"></i> Import Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Pilih File Excel</label>
                    <input type="file" class="form-control" id="importFile" accept=".xlsx,.xls,.csv" required>
                    <small class="text-muted">Format: Excel (.xlsx, .xls) atau CSV (.csv). Maksimal 5MB</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilihan Import</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="importOption" id="importReplace" value="replace" checked>
                        <label class="form-check-label" for="importReplace">
                            Ganti Data Lama (Replace)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="importOption" id="importMerge" value="merge">
                        <label class="form-check-label" for="importMerge">
                            Gabung dengan Data Lama (Merge)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="importOption" id="importUpdate" value="update">
                        <label class="form-check-label" for="importUpdate">
                            Perbarui Data yang Ada (Update)
                        </label>
                    </div>
                </div>

                <div class="alert alert-info">
                    <small>
                        <strong>Info:</strong> Pastikan kolom di file Excel sesuai dengan template yang telah disediakan.
                        <a href="#" id="downloadTemplateLink">Download template di sini</a>
                    </small>
                </div>

                <!-- Preview Hasil Import -->
                <div id="importPreview" style="display: none;">
                    <label class="form-label">Preview Data (5 Baris Pertama)</label>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered" id="previewTable">
                            <thead class="table-light">
                                <tr id="previewHeaders"></tr>
                            </thead>
                            <tbody id="previewBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" id="previewImportBtn">
                    <i class="bi bi-eye"></i> Preview
                </button>
                <button type="button" class="btn btn-success" id="confirmImportBtn">
                    <i class="bi bi-upload"></i> Import
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Export Button
    document.getElementById('exportBtn').addEventListener('click', function() {
        const format = document.querySelector('input[name="exportFormat"]:checked').value;
        const allClasses = document.getElementById('exportAllClasses').checked;
        
        const selectedColumns = [];
        if (document.getElementById('colNIS').checked) selectedColumns.push('NIS');
        if (document.getElementById('colNama').checked) selectedColumns.push('Nama Siswa');
        if (document.getElementById('colJenisKelamin').checked) selectedColumns.push('Jenis Kelamin');
        if (document.getElementById('colTglLahir').checked) selectedColumns.push('Tanggal Lahir');
        if (document.getElementById('colAlamat').checked) selectedColumns.push('Alamat');
        if (document.getElementById('colNoHP').checked) selectedColumns.push('No. HP');

        console.log('Export:', {format, allClasses, selectedColumns});
        alert('Export Dimulai dalam format ' + format.toUpperCase() + '...');
        // Implementasi export akan ditambahkan di backend
    });

    // Confirm Export Button
    document.getElementById('confirmExportBtn').addEventListener('click', function() {
        document.getElementById('exportBtn').click();
    });

    // File Upload Preview
    document.getElementById('importFile').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            console.log('File dipilih:', file.name);
            // Implementasi preview file akan ditambahkan
        }
    });

    // Preview Import Button
    document.getElementById('previewImportBtn').addEventListener('click', function() {
        const file = document.getElementById('importFile').files[0];
        if (!file) {
            alert('Pilih file terlebih dahulu');
            return;
        }
        
        console.log('Preview file:', file.name);
        document.getElementById('importPreview').style.display = 'block';
        // Implementasi preview akan ditambahkan di backend
    });

    // Confirm Import Button
    document.getElementById('confirmImportBtn').addEventListener('click', function() {
        const file = document.getElementById('importFile').files[0];
        const option = document.querySelector('input[name="importOption"]:checked').value;
        
        if (!file) {
            alert('Pilih file terlebih dahulu');
            return;
        }

        console.log('Import:', {file: file.name, option});
        alert('Data akan diimport dengan opsi: ' + option);
        // Implementasi import akan ditambahkan di backend
    });

    // Download Template Button
    document.getElementById('downloadTemplateBtn').addEventListener('click', function() {
        console.log('Download template dimulai...');
        // Implementasi download template akan ditambahkan di backend
        alert('Template sedang diunduh...');
    });

    // Download Template Link di dalam modal
    document.getElementById('downloadTemplateLink').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('downloadTemplateBtn').click();
    });



    // ===== FILTER PER KELAS =====
    function filterSiswaByKelas() {
        const selectedKelas = document.getElementById('filterKelasSiswa').value;
        const siswaRows = document.querySelectorAll('table tbody tr');
        let visibleCount = 0;
        let filteredStudents = [];

        siswaRows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length < 3) return; // Skip invalid rows
            
            // Get student info from row
            const noCell = cells[0].textContent.trim();
            const nisCell = cells[1].textContent.trim();
            const namaCell = cells[2].textContent.trim();
            
            // Find matching student in siswaData
            let studentKelas = '';
            if (window.siswaData && Array.isArray(window.siswaData)) {
                const student = window.siswaData.find(s => s.NIS === nisCell);
                if (student) {
                    studentKelas = student['Kelas'] || '';
                }
            }

            // Show/hide row based on filter
            if (selectedKelas === '' || studentKelas === selectedKelas) {
                row.style.display = '';
                visibleCount++;
                filteredStudents.push({
                    no: noCell,
                    nis: nisCell,
                    nama: namaCell,
                    kelas: studentKelas
                });
            } else {
                row.style.display = 'none';
            }
        });

        // Update badge
        const badge = document.querySelector('.badge.bg-light.text-primary');
        if (badge) {
            badge.textContent = visibleCount + ' Siswa';
        }

        // Update title if kelas selected
        const header = document.querySelector('.card-header h5');
        if (header && selectedKelas !== '') {
            header.textContent = '👥 Daftar Siswa Kelas ' + selectedKelas.replace('-', ' ');
        } else if (header) {
            header.innerHTML = '<i class="bi bi-people"></i> Daftar Siswa';
        }

        // Show/hide nilai input section
        const nilaiSection = document.getElementById('nilaiInputSection');
        if (selectedKelas !== '' && visibleCount > 0) {
            nilaiSection.style.display = 'block';
            populateNilaiForm(filteredStudents);
        } else {
            nilaiSection.style.display = 'none';
        }
    }

    // ===== POPULATE NILAI FORM =====
    function populateNilaiForm(students) {
        const nilaiTableBody = document.getElementById('nilaiTableBody');
        nilaiTableBody.innerHTML = '';

        students.forEach((student, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${student.no}</td>
                <td>${student.nis}</td>
                <td>${student.nama}</td>
                <td>
                    <input type="number" class="form-control form-control-sm nilai-harian" 
                           name="nilai_harian_${student.nis}" min="0" max="100" placeholder="0-100" value="0">
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm nilai-tugas" 
                           name="nilai_tugas_${student.nis}" min="0" max="100" placeholder="0-100" value="0">
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm nilai-uts" 
                           name="nilai_uts_${student.nis}" min="0" max="100" placeholder="0-100" value="0">
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm nilai-uas" 
                           name="nilai_uas_${student.nis}" min="0" max="100" placeholder="0-100" value="0">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-secondary hapus-nilai" data-nis="${student.nis}">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;
            nilaiTableBody.appendChild(row);
        });

        // Add delete button handlers
        document.querySelectorAll('.hapus-nilai').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('tr').remove();
            });
        });
    }

    // ===== HANDLE NILAI FORM SUBMIT =====
    const nilaiForm = document.getElementById('nilaiForm');
    if (nilaiForm) {
        nilaiForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nilaiInputs = document.querySelectorAll('#nilaiTableBody input');
            let hasData = false;
            const nilaiData = {};

            nilaiInputs.forEach(input => {
                const value = parseInt(input.value) || 0;
                if (value > 0) hasData = true;
                nilaiData[input.name] = value;
            });

            if (!hasData) {
                alert('Silakan isi minimal satu nilai');
                return;
            }

            // Save to localStorage
            const selectedKelas = document.getElementById('filterKelasSiswa').value;
            const existingData = JSON.parse(localStorage.getItem('nilaiData') || '{}');
            existingData[selectedKelas] = nilaiData;
            localStorage.setItem('nilaiData', JSON.stringify(existingData));

            // Show success message
            const btn = document.getElementById('submitNilaiBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check-circle"></i> Tersimpan!';
            btn.disabled = true;

            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                alert('Nilai berhasil disimpan untuk kelas ' + selectedKelas);
            }, 1500);
        });
    }

    // Add filter event listener
    const filterKelasSiswa = document.getElementById('filterKelasSiswa');
    if (filterKelasSiswa) {
        filterKelasSiswa.addEventListener('change', filterSiswaByKelas);
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Wait for siswaData to load from import-export-v2.js
        setTimeout(() => {
            filterSiswaByKelas();
        }, 500);
    });

    // Also call on window load
    window.addEventListener('load', function() {
        filterSiswaByKelas();
    });
});
</script>

<style>
.modal-body .form-check {
    margin-bottom: 0.5rem;
}

.modal-body .table-responsive {
    max-height: 300px;
    overflow-y: auto;
}

#importPreview {
    margin-top: 15px;
}
</style>

<?php get_footer(); ?>
