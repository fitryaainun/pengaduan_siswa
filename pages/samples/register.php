<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Registrasi Akun</title>
    <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="shortcut icon" href="../../assets/images/favicon.png" />

       <style>
      /* Untuk container utama login */
.login-box,
.card,
.login-card-body {
  background-color: #d9d9d9 !important;
  color: #000 !important;
}

/* Untuk label form, heading, link, dan paragraf */
.login-box label,
.login-box h1,
.login-box h2,
.login-box h3,
.login-box p,
.login-box a,
.login-box .text-center,
.login-box .form-control {
  color: #000 !important;
}

/* Untuk placeholder pada input, jika perlu */
.login-box input::placeholder {
  color: #777 !important;
}

/* Input background tetap putih dan teks hitam saat focus dan aktif */
.login-box input.form-control,
.login-box input.form-control:focus,
.login-box input.form-control:active {
  background-color: #d9d9d9 !important;
  color: #000 !important;
  border: 1px solid #ccc !important;
  box-shadow: none !important;
}
/* Warna biru untuk semua link dalam login box */
.login-box a {
  color: #007bff !important; /* Bootstrap blue */
  text-decoration: none;
}

.login-box a:hover {
  text-decoration: underline; /* Efek saat hover */
}

/* Untuk dropdown/select input di form */
select.form-control,
select.form-control:focus,
select.form-control:active {
  background-color: #fff !important;
  color: #000 !important;
  border: 1px solid #ccc !important;
  box-shadow: none !important;
}


    </style>
  </head>
  <body>
    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="row w-100 m-0">
          <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
            <div class="card col-lg-4 mx-auto">
              <div class="card-body px-5 py-5 login-box">
                <h2 class="card-title text-center mb-3">Registrasi Akun</h2>
                <h3 class="card-title text-center mb-3">Website Pengaduan Siswa SMK Mandiri 1 Panongan</h3>
                <img src="../../assets/images/logo-1.png" alt="logo" class="img-fluid mb-3" style="display: block; margin: 0 auto; width: 90px; height: 120px;">
                 <form class="user" method="post" action="simpan_siswa.php">
  <div class="form-group">
    <label>NIS *</label>
    <input type="text" name="nis" class="form-control" placeholder="Masukkan Nis" required>
  </div>
  <div class="form-group">
    <label>Nama *</label>
    <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama" required>
  </div>
  <div class="form-group">
    <label>Kelas *</label>
    <select class="form-control" name="kelas" required>
      <option value="">-- Pilih Kelas --</option>
      <option value="X.A TKR">X.A TKR</option>
      <option value="X.B TKR">X.B TKR</option>
      <option value="XI.A TKR">XI.A TKR</option>
      <option value="XI.B TKR">XI.B TKR</option>
      <option value="XII.A TKR">XII.A TKR</option>
      <option value="XII.B TKR">XII.B TKR</option>
      <option value="X OTKP">X OTKP</option>
      <option value="XI OTKP">XI OTKP</option>
      <option value="XII OTKP">XII OTKP</option>
    </select>
  </div>
  <div class="form-group">
    <label>Username *</label>
    <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
  </div>
  <div class="form-group">
    <label>Password *</label>
    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
  </div>
  <div class="form-group">
    <label>Telp *</label>
    <input type="text" name="telp" class="form-control" placeholder="Masukkan No Telepon" required>
  </div>
   <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-block enter-btn">Daftar</button>
                  </div>
                  <div class="text-center">
                  <p class="sign-up">Sudah Punya Akun? <br>
                  <a href="index.php"> Login</a></p>
                  </div>
</form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="../../assets/js/off-canvas.js"></script>
    <script src="../../assets/js/hoverable-collapse.js"></script>
    <script src="../../assets/js/misc.js"></script>
    <script src="../../assets/js/settings.js"></script>
    <script src="../../assets/js/todolist.js"></script>
  </body>
</html>