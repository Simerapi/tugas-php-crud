<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Daily Journal | Admin</title>
  <link rel="icon" href="img/logo.png" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&display=swap" rel="stylesheet">

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
  />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <style>
    :root {
      --kopi-espresso: #2a1b15;
      --kopi-cherry: #a8283a;
      --kopi-oat: #faf8f3;
      --kopi-latte: #efe6d8;
      --kopi-mocha: #6b4a3a;
    }

    body {
      background-color: var(--kopi-oat);
      color: var(--kopi-espresso);
    }

    h1, h2, h3, h4, h5, .navbar-brand {
      font-family: "Bricolage Grotesque", system-ui, -apple-system, "Segoe UI", sans-serif;
      letter-spacing: -0.01em;
    }

    .bg-espresso { background-color: var(--kopi-espresso) !important; }
    .bg-latte { background-color: var(--kopi-latte) !important; }
    .bg-cherry { background-color: var(--kopi-cherry) !important; }
    .border-espresso { border-color: var(--kopi-espresso) !important; }
    .border-espresso-subtle { border-color: rgba(42, 27, 21, 0.25) !important; }

    .table-espresso {
      --bs-table-bg: var(--kopi-espresso);
      --bs-table-color: #fff;
      --bs-table-border-color: var(--kopi-mocha);
    }

    .footer-icons a { color: rgba(255, 255, 255, .6); transition: color .2s ease; }
    .footer-icons a:hover { color: #fff; }
  </style>
</head>
<body class="min-vh-100 d-flex flex-column">
  <!-- nav begin -->
  <nav class="navbar navbar-expand-sm bg-espresso sticky-top" data-bs-theme="dark">
    <div class="container">
      <a class="navbar-brand fw-bold fs-4" target="_blank" href=".">My Daily Journal</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="admin.php?page=article">Article</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?= $_SESSION['username'] ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- nav end -->

  <!-- content begin -->
  <section id="content" class="p-5 flex-grow-1">
    <div class="container">
      <?php
      if (isset($_GET['page'])) {
          $page = $_GET['page'];
      } else {
          $page = "dashboard";
      }

      echo '<h4 class="lead display-6 pb-2 border-bottom border-espresso-subtle text-capitalize">' . $page . '</h4>';
      include($page . ".php");
      ?>
    </div>
  </section>
  <!-- content end -->

  <!-- footer begin -->
  <footer class="text-center py-4 bg-espresso text-white-50" data-bs-theme="dark">
    <div class="container">
      <div class="fs-3 mb-1 footer-icons">
        <a class="mx-1" href="https://www.instagram.com/udinusofficial"><i class="bi bi-instagram"></i></a>
        <a class="mx-1" href="https://twitter.com/udinusofficial"><i class="bi bi-twitter"></i></a>
        <a class="mx-1" href="https://wa.me/6285174309385"><i class="bi bi-whatsapp"></i></a>
      </div>
      <small>Muhammad Rafi &copy; 2026</small>
    </div>
  </footer>
  <!-- footer end -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>