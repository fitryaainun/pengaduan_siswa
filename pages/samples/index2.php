<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login Admin/Guru BK/Kepsek</title>
    <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../../assets/css/style.css">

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


    </style>
  </head>
  <body>
    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="row w-100 m-0">
          <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
            <div class="card col-lg-4 mx-auto">
              <div class="card-body px-5 py-5 login-box">
                <h2 class="card-title text-center mb-3">Login Admin/Guru BK/Kepsek</h2>
                <img src="../../assets/images/logo-1.png" alt="logo" class="img-fluid mb-3" style="display: block; margin: 0 auto; width: 90px; height: 120px;">
                <form class="user" method="post" action="cek_login2.php">
                  <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" class="form-control p_input" placeholder="Masukkan Username" required>
                  </div>
                  <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" class="form-control p_input" placeholder="Masukkan Password" required>
                  </div>
                  <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-block enter-btn">Login</button>
                  </div>
                  <div class="text-center">
                    <a class="small" href="index.php" >Kembali ke Siswa</a>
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
  </body>
</html>
