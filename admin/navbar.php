<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$foto = !empty($_SESSION['foto']) ? $_SESSION['foto'] : 'petugas.jpg';
$fotoPath = "../assets/images/foto_petugas/" . $foto;
if (!file_exists($fotoPath) || empty($foto)) {
    $fotoPath = "../assets/images/foto_petugaspetugas.jpg";
}

?>

<nav class="navbar p-0 fixed-top d-flex flex-row">
          <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
            <a class="navbar-brand brand-logo-mini" href="../index.html"><img src="../assets/images/logo-mini.svg" alt="logo" /></a>
          </div>
          <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
            <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
              <span class="mdi mdi-menu"></span>
            </button>
           
          <div class="navbar">
              <h1>website pelaporan pengaduan siswa</h1>
          </div>
            <ul class="navbar-nav navbar-nav-right">
              <li class="nav-item dropdown d-none d-lg-block">
              <?php include 'halaman_admin.php'; ?>
              <li class="nav-item dropdown">
                <a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
                  <div class="navbar-profile">
                    <img class="img-xs rounded-circle" src="../assets/images/foto_petugas/<?php echo $foto; ?>" alt="foto profil">
                    <p class="mb-0 d-none d-sm-block navbar-profile-name"><?php echo $_SESSION['nama'];?></p>
                  </div>
                </a>
              </li>
            </ul>
            <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
              <span class="mdi mdi-format-line-spacing"></span>
            </button>
          </div>
        </nav>