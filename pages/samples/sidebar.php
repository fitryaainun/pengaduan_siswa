<?php
$nis = $_SESSION['nis'] ?? '';
$nama = $_SESSION['nama'] ?? '';
$kelas = $_SESSION['kelas'] ?? '';
$username = $_SESSION['username'] ?? '';
$telp = $_SESSION['telp'] ?? '';
$foto = $_SESSION['foto'] ?? '';
$folder_web = "/pengaduan_siswa/assets/images/foto_siswa/";
$folder_server = $_SERVER['DOCUMENT_ROOT'] . $folder_web;
if (!empty($foto) && file_exists($folder_server . $foto)) {
    $foto_path = $folder_web . $foto;
} else {
    $foto_path = $folder_web . 'siswa.jpg';
}
?>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
    <a class="sidebar-brand brand-logo" href="../../index.html"><img src="../../assets/images/logo.svg" alt="logo" /></a>
    <a class="sidebar-brand brand-logo-mini" href="../../index.html"><img src="../../assets/images/logo-mini.svg" alt="logo" /></a>
  </div>
    <ul class="nav">
      <li class="nav-item profile">
        <div class="profile-desc">
          <div class="profile-pic">
            <div class="count-indicator">
              <img class="img-xs rounded-circle" src="<?php echo $foto_path; ?>" alt="Foto Profil" />
              <span class="count bg-success"></span>
            </div>
                <div class="profile-name">
                  <h5 class="mb-0 font-weight-normal"><?php echo $_SESSION['nama'];?></h5>
                  <span>Siswa</span>
                </div>
          </div>

          <a href="#" id="profile-dropdown" data-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></a>
            <div class="dropdown-menu dropdown-menu-right sidebar-dropdown preview-list" aria-labelledby="profile-dropdown">
          <a href="#" class="dropdown-item preview-item" data-toggle="modal" data-target="#profilModal">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-account text-primary"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject ellipsis mb-1 text-small">Profil</p>
            </div>
          </a>
            <div class="dropdown-divider"></div>
              <a href="#" class="dropdown-item preview-item" data-toggle="modal" data-target="#passwordModal">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-lock-reset text-info"></i>
              </div>
            </div>
              <div class="preview-item-content">
                <p class="preview-subject ellipsis mb-1 text-small">Ganti Password</p>
              </div>
              </a>
          </div>
        </div>
      </li>
          <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
          </li>
          <li class="nav-item menu-items">
            <a class="nav-link" href="siswa.php">
              <span class="menu-icon">
                <i class="mdi mdi-speedometer"></i>
              </span>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <span class="menu-icon">
              <i class="mdi mdi-bell-ring-outline"></i>
              </span>
              <span class="menu-title">Pengaduan</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="tambah_pengaduan.php">Tambah Pengaduan</a></li>
                <li class="nav-item"> <a class="nav-link" href="daftar_pengaduan.php">Daftar Pengaduan</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="modal" data-target="#logoutModal" id="logout-link" href="#">
              <span class="menu-icon">
              <i class="mdi mdi-logout text-danger"></i>
              </span>
              <span class="menu-title">Keluar</span>
             </a>
          </li>
      </nav>

<!-- Modal Profil -->
<div class="modal fade" id="profilModal" tabindex="-1" aria-labelledby="profilModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="update_profil.php" method="POST" enctype="multipart/form-data">
         <input type="hidden" name="nis" value="<?php echo htmlspecialchars($nis); ?>">
        <div class="modal-header">
          <h5 class="modal-title" id="profilModalLabel">Profil</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label>NIS</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($nis); ?>" readonly>
          </div>
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($nama); ?>" required>
          </div>
          <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" class="form-control" value="<?php echo htmlspecialchars($kelas); ?>" required>
          </div>
          <div class="form-group">
            <label>Username</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($username); ?>" readonly>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" class="form-control" value="********" readonly>
            <small class="text-muted">Gunakan modal ganti password untuk merubah password</small>
          </div>
          <div class="form-group">
            <label>Telp</label>
            <input type="text" name="telp" class="form-control" value="<?php echo htmlspecialchars($telp); ?>" required>
          </div>
          <div class="form-group">
            <label>Foto Profil</label>
            <input type="file" name="foto" class="form-control-file mb-2">
          <div class="form-check">
            <input type="checkbox" name="hapus_foto" class="form-check-input" id="hapusFoto">
            <label class="form-check-label text-danger" for="hapusFoto">Hapus Foto dan Gunakan Default</label>
          </div>
          <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
    </div>
  </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>

<style>
  /* Mengubah background input menjadi putih dan teks hitam untuk NIS, Username, Password */
.modal-body input[type="text"],
.modal-body input[type="password"] {
  background-color: #ffffff !important; /* Background putih */
  color: #000000 !important; /* Teks hitam */
  border: 1px solid #ccc !important; /* Border abu-abu */
  padding: 10px !important; /* Padding dalam input */
}

/* Mengubah background input saat fokus menjadi lebih terang */
.modal-body input[type="text"]:focus,
.modal-body input[type="password"]:focus {
  background-color: #f8f9fa !important; /* Warna lebih terang saat fokus */
  border-color: #80bdff !important; /* Border biru terang saat fokus */
  color: #000000 !important; /* Teks hitam */
}

 /* Mengatur input yang readonly atau disabled */
input[readonly], input[disabled], select[disabled] {
  background-color: #f0f0f0 !important; /* Background abu-abu muda */
  color: #000000 !important; /* Teks hitam */
  border: 1px solid #ccc !important; /* Border abu-abu */
}

  @media (max-width: 768px) {
    .form-container {
      flex-direction: column;
    }
  }

  /* Mengubah background modal menjadi gelap dan teks menjadi terang */
.modal-content {
  background-color: black !important; /* Warna gelap untuk modal */
  color: #fff !important; /* Warna teks putih */
}

/* Mengatur warna teks pada elemen-elemen dalam modal */
.modal-header, .modal-body, .modal-footer {
  color: #fff !important; /* Pastikan semua teks dalam modal putih */
}

/* Mengubah warna tombol di modal */
.modal-footer .btn {
  color: #fff; /* Teks putih pada tombol */
}

/* Mengubah background tombol dengan warna yang lebih terang */
.modal-footer .btn.btn-danger {
  background-color: #dc3545 !important;
}

.modal-footer .btn.btn-primary {
  background-color: #007bff !important;
}

</style>
</div>

<!-- Modal Ganti Password -->
<div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="ganti_password.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="passwordModalLabel">Ganti Password</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Password Lama</label>
            <input type="password" class="form-control" name="password_lama" required>
          </div>
          <div class="form-group">
            <label>Password Baru</label>
            <input type="password" class="form-control" name="password_baru" required>
          </div>
          <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" class="form-control" name="konfirmasi_password" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

  <!-- logout modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="logoutModalLabel">Keluar</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <p>Apakah Anda yakin ingin keluar?</p>
          </div>
          <div class="modal-footer">
            <a href="logout.php" class="btn btn-inverse-danger">Keluar</a>
            <button type="button" class="btn btn-inverse-info" data-dismiss="modal">Batal</button>
          </div>
        </div>
      </div>
    </div>