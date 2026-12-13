<?php
ob_start();

//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//jika sudah ada user yang login, arahkan ke halaman admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login | My Daily Journal</title>
<link rel="icon" href="20260817_002329.jpg" />

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&display=swap" rel="stylesheet" />

<!-- Bootstrap 5.3.8 + Bootstrap Icons via CDN (sama seperti index.html) -->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
/>
<link
  href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
  rel="stylesheet"
  integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
  crossorigin="anonymous"
/>

<style>
  /* Palet warna sama dengan tema index.html */
  :root {
    --kopi-espresso: #2a1b15;
    --kopi-cherry: #a8283a;
    --kopi-leaf: #3d5b3a;
    --kopi-oat: #faf8f3;
    --kopi-latte: #efe6d8;
    --kopi-caramel: #b7791f;
    --kopi-mocha: #6b4a3a;
    --kopi-stone: #8a7968;
  }

  body {
    background-color: var(--kopi-latte);
    color: var(--kopi-espresso);
    min-height: 100vh;
  }

  h1, h2, h3, h4, h5, .brand-title {
    font-family: "Bricolage Grotesque", system-ui, -apple-system, "Segoe UI", sans-serif;
    letter-spacing: -0.01em;
  }

  .login-icon { color: var(--kopi-cherry); }

  .brand-title {
    font-weight: 800;
    font-size: 1.35rem;
    margin-bottom: 0;
  }

  /* Garis aksen cherry di bawah judul, sama seperti .section-title di index */
  .brand-title::after {
    content: "";
    display: block;
    width: 3.5rem;
    height: 0.25rem;
    margin: 0.6rem auto 0;
    background-color: var(--kopi-cherry);
    border-radius: 1rem;
  }

  .form-control:focus {
    border-color: var(--kopi-cherry);
    box-shadow: 0 0 0 0.25rem rgba(168, 40, 58, 0.2);
  }

  /* Tombol login memakai warna cherry dari tema */
  .btn-journal {
    --bs-btn-color: #fff;
    --bs-btn-bg: var(--kopi-cherry);
    --bs-btn-border-color: var(--kopi-cherry);
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #8c1f2f;
    --bs-btn-hover-border-color: #8c1f2f;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #7a1b29;
    --bs-btn-active-border-color: #7a1b29;
    --bs-btn-focus-shadow-rgb: 168, 40, 58;
  }

  .link-kembali { color: var(--kopi-mocha); }
  .link-kembali:hover { color: var(--kopi-cherry); }

  /* Mode gelap, mengikuti pilihan tema di index.html (localStorage "tema-journal") */
  html[data-tema="dark"] body { background-color: #17110e; color: #f3ece2; }
  html[data-tema="dark"] .card { background-color: #261b16; color: #f3ece2; box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.5) !important; }
  html[data-tema="dark"] .login-icon { color: #e0687a; }
  html[data-tema="dark"] .link-kembali { color: #cdbfae; }
  html[data-tema="dark"] .link-kembali:hover { color: #fff; }
</style>

<script>
  // Terapkan tema (terang/gelap) sebelum halaman tampil supaya tidak berkedip
  (function () {
    var tema = "light";
    try { tema = localStorage.getItem("tema-journal") === "dark" ? "dark" : "light"; } catch (e) {}
    document.documentElement.setAttribute("data-tema", tema);
    document.documentElement.setAttribute("data-bs-theme", tema);
  })();
</script>
</head>

<body>

<div class="container mt-5 pt-5">
  <div class="row">
    <div class="col-12 col-sm-8 col-md-6 col-lg-5 m-auto">
      <div class="card border-0 shadow rounded-5">
        <div class="card-body p-4">

          <div class="text-center mb-3">
            <i class="bi bi-person-circle h1 display-4 login-icon"></i>
            <p class="brand-title">My Daily Journal</p>
            <hr />
          </div>

          <form action="" method="post" id="loginForm">
            <input
              type="text"
              name="user"
              id="user"
              class="form-control my-4 py-2 rounded-4"
              placeholder="Username"
            />

            <input
              type="password"
              name="pass"
              id="pass"
              class="form-control my-4 py-2 rounded-4"
              placeholder="Password"
            />

            <div class="text-center my-3 d-grid">
              <button class="btn btn-journal rounded-4">Login</button>
            </div>
          </form>

<?php

//check apakah ada request dengan method POST yang dilakukan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ambil nilai input
    $userInput = isset($_POST['user']) ? trim($_POST['user']) : "";
    $passInput = isset($_POST['pass']) ? trim($_POST['pass']) : "";

    echo '<div class="small mt-3">';

    // Validasi server: cek username kosong
    if ($userInput == "") {
        echo '<div class="alert alert-warning py-2 mb-0">Username tidak boleh kosong!</div>';
    }
    // Validasi server: cek password kosong
    elseif ($passInput == "") {
        echo '<div class="alert alert-warning py-2 mb-0">Password tidak boleh kosong!</div>';
    }
    // jika lolos semua validasi
    else {
        $username = $userInput;
        $password = md5($passInput); //di-hash supaya sama dengan yang di database

        //prepared statement
        $stmt = $conn->prepare("SELECT * 
                                FROM user 
                                WHERE username=? AND password=?");

        //parameter binding
        $stmt->bind_param("ss", $username, $password);

        //eksekusi
        $stmt->execute();

        //tampung hasil
        $hasil = $stmt->get_result();

        //ambil baris hasil sebagai array asosiatif
        $row = $hasil->fetch_array(MYSQLI_ASSOC);

        if (!empty($row)) {
            //simpan username ke session
            $_SESSION['username'] = $username;
            //berhasil, alihkan ke halaman admin
            header("location:admin.php");
            exit;
        } else {
            echo '<div class="alert alert-danger py-2 mt-2 mb-0">Username dan Password Salah</div>';
        }
    }

    echo '</div>';
}
?>

        </div>
      </div>

      <p class="text-center mt-3 mb-5">
        <a href="index.html" class="link-kembali text-decoration-none small">
          <i class="bi bi-arrow-left"></i> Kembali ke beranda
        </a>
      </p>
    </div>
  </div>
</div>

<!-- Validasi sisi client (JavaScript) -->
<script>
  document.getElementById("loginForm").addEventListener("submit", function (event) {
    const user = document.getElementById("user").value.trim();
    const pass = document.getElementById("pass").value.trim();

    // Cek username kosong
    if (user === "") {
      alert("Username tidak boleh kosong!");
      event.preventDefault(); // stop submit (stop kirim data dari form ke server)
      return;
    }

    // Cek password kosong
    if (pass === "") {
      alert("Password tidak boleh kosong!");
      event.preventDefault(); // stop submit (stop kirim data dari form ke server)
      return;
    }

    // Jika lolos semua validasi, form akan submit (kirim data dari form ke server)
  });
</script>

<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
  crossorigin="anonymous"
></script>
</body>
</html>
