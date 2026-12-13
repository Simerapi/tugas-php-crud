<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Daily Journal | Muhammad Rafi</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&display=swap" rel="stylesheet">

<!-- Bootstrap 5.3.8 + Bootstrap Icons via CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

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


html { scroll-behavior: smooth; scroll-padding-top: 4.5rem; }

body { background-color: var(--kopi-oat); color: var(--kopi-espresso); }

h1, h2, h3, h4, h5, .navbar-brand {
  font-family: "Bricolage Grotesque", system-ui, -apple-system, "Segoe UI", sans-serif;
  letter-spacing: -0.01em;
}

.bg-espresso { background-color: var(--kopi-espresso) !important; }
.bg-latte { background-color: var(--kopi-latte) !important; }

.navbar .nav-link:hover,
.navbar .nav-link:focus { color: #fff; }

.hero-img { border-radius: 1rem; box-shadow: 0 0.5rem 1.25rem rgba(0,0,0,.35); }

.section-title::after {
  content: "";
  display: block;
  width: 3.5rem;
  height: 0.25rem;
  margin: 0.75rem auto 0;
  background-color: var(--kopi-cherry);
  border-radius: 1rem;
}

.card-img-top { height: 220px; object-fit: cover; }
.carousel-item img { aspect-ratio: 3 / 2; object-fit: cover; }

.card-journal {
  border: 0;
  border-radius: 0.75rem;
  overflow: hidden;
  box-shadow: 0 0.25rem 0.75rem rgba(42, 27, 21, 0.1);
  transition: transform .2s ease, box-shadow .2s ease;
}
.card-journal:hover {
  transform: translateY(-4px);
  box-shadow: 0 0.75rem 1.5rem rgba(42, 27, 21, 0.15);
}
.card-journal .card-footer { background: transparent; border: 0; padding-bottom: 1rem; }

/* Galeri */
#gallery .carousel-inner {
  border-radius: 1rem;
  box-shadow: 0 0.5rem 1.25rem rgba(42, 27, 21, 0.2);
}

.jadwal-card {
  border-radius: 0.75rem;
  overflow: hidden;
  background-color: #fff;
  border: 2px solid var(--hari);
  transition: transform .25s, box-shadow .25s;
}
.jadwal-card:hover { transform: translateY(-6px); box-shadow: 0 1rem 2rem rgba(42,27,21,.18) !important; }
.jadwal-card .card-header { background-color: var(--hari); color: #fff; border-bottom: 0; }
.jadwal-card .list-group-item { background-color: transparent; color: var(--kopi-espresso); }
.hari-senin  { --hari: var(--kopi-espresso); }
.hari-selasa { --hari: var(--kopi-leaf); }
.hari-rabu   { --hari: var(--kopi-cherry); }
.hari-kamis  { --hari: var(--kopi-caramel); }
.hari-jumat  { --hari: var(--kopi-mocha); }
.hari-sabtu  { --hari: var(--kopi-stone); }
.hari-minggu { --hari: #4a3228; }

.foto-ring { padding: 6px; width: fit-content; background: linear-gradient(135deg, var(--kopi-espresso), var(--kopi-cherry), var(--kopi-caramel)); }
.foto-profil { width: 220px; height: 220px; object-fit: cover; border: 6px solid var(--kopi-oat); }
.profile-card { background: linear-gradient(135deg, var(--kopi-espresso), #4a2a24 55%, var(--kopi-cherry)); color: #fff; border-radius: 0.75rem; }
.profile-card .table { --bs-table-bg: transparent; --bs-table-color: #fff; }

.footer-icons a { color: rgba(255,255,255,.6); transition: color .2s ease; }
.footer-icons a:hover { color: #fff; }

@media (prefers-reduced-motion: reduce) {
  html { scroll-behavior: auto; }
  .jadwal-card, .card-journal { transition: none; }
  .jadwal-card:hover, .card-journal:hover { transform: none; }
}
</style>
</head>

<body>
<a class="visually-hidden-focusable position-absolute p-2 bg-white" href="#article">Lewati ke konten</a>

<header class="sticky-top">
<nav class="navbar navbar-expand-md bg-espresso" data-bs-theme="dark" aria-label="Navigasi utama">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="#home">My Daily Journal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Buka menu navigasi"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
        <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php" target="_blank">Login</a></li>
      </ul>
    </div>
  </div>
</nav>
</header>

<main>
<section id="home" class="bg-espresso text-white">
  <div class="container py-5">
    <div class="row align-items-center g-4">
      <div class="col-12 col-md-8">
        <h1 class="display-5 fw-bold">Create Memories, Save Memories, Everyday</h1>
        <p class="fs-2 fw-light mb-0">Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali</p>
      </div>
      <div class="col-12 col-md-4 text-center text-md-end">
        <img src="20260817_002329.jpg" alt="Foto kenangan polaroid" class="img-fluid hero-img" style="max-width:240px">
      </div>
    </div>
  </div>
</section>

<section id="article" class="py-5">
  <div class="container">
    <h2 class="display-5 fw-bold text-center mb-4 section-title">Article</h2>
    <div class="row g-3 justify-content-center">
      <?php
      $sql = "SELECT * FROM article ORDER BY tanggal DESC";
      $hasil = $conn->query($sql);

      while ($row = $hasil->fetch_assoc()) {
      ?>
      <!-- col begin -->
      <div class="col-12 col-md-4">
        <div class="card card-journal h-100 text-center">
          <img src="img/<?= $row['gambar'] ?>" class="card-img-top" alt="<?= $row['judul'] ?>">
          <div class="card-body">
            <h3 class="card-title h5"><?= $row['judul'] ?></h3>
            <p class="card-text small"><?= $row['isi'] ?></p>
          </div>
          <div class="card-footer small text-body-secondary">
            <?= $row['tanggal'] ?>
          </div>
        </div>
      </div>
      <!-- col end -->
      <?php
      }
      ?>
    </div>
  </div>
</section>

<section id="gallery" class="bg-latte py-5">
  <div class="container">
    <h2 class="display-5 fw-bold text-center mb-4 section-title">gallery</h2>
    <div id="carouselGallery" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active"><img src="664aeaa0373ef.jpg" class="d-block w-100" alt="Perpustakaan"></div>
        <div class="carousel-item"><img src="Sumbing_Mount_Indonesia.jpg" class="d-block w-100" alt="Gunung" loading="lazy"></div>
        <div class="carousel-item"><img src="Magnolia_grandiflora_-_flower_1.jpg" class="d-block w-100" alt="Bunga" loading="lazy"></div>
        <div class="carousel-item"><img src="beach.webp" class="d-block w-100" alt="Pantai" loading="lazy"></div>
        <div class="carousel-item"><img src="20241218-093948_kota-terindah-di-duniawebp.webp" class="d-block w-100" alt="Kota" loading="lazy"></div>
        <div class="carousel-item"><img src="1693476739453-1080x675.jpg" class="d-block w-100" alt="Teknologi" loading="lazy"></div>
        <div class="carousel-item"><img src="Full_cycle_of_a_Sunset_on_the_high_plains_of_the_Mojave_Desert.jpg" class="d-block w-100" alt="Sunset" loading="lazy"></div>
        <div class="carousel-item"><img src="Hutan-Musim-5.webp" class="d-block w-100" alt="Hutan" loading="lazy"></div>
        <div class="carousel-item"><img src="Kucing-1.jpg" class="d-block w-100" alt="Kucing" loading="lazy"></div>
        <div class="carousel-item"><img src="image-1363b4d30925fc40b95f47c31f6cedb5.avif" class="d-block w-100" alt="Bunga Ungu" loading="lazy"></div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselGallery" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Sebelumnya</span></button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselGallery" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Berikutnya</span></button>
    </div>
  </div>
</section>

<section id="schedule" class="py-5">
  <div class="container">
    <h2 class="display-5 fw-bold text-center mb-4 section-title">Jadwal Kuliah &amp; Kegiatan Mahasiswa</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-12 col-md-3"><div class="card jadwal-card hari-senin h-100 shadow-sm text-center">
        <h3 class="card-header h5 mb-0">Senin</h3>
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><div class="fw-semibold">Logika Informatika</div><small class="text-body-secondary">07.00 - 09.30<br>Ruang H.3.8</small></li>
          <li class="list-group-item"><div class="fw-semibold">Probabilitas dan Statistik</div><small class="text-body-secondary">09.30 - 12.00<br>Ruang H.4.1</small></li>
          <li class="list-group-item"><div class="fw-semibold">Basis Data</div><small class="text-body-secondary">16.20 - 18.00<br>Ruang H.4.9</small></li>
        </ul></div></div>
      <div class="col-12 col-md-3"><div class="card jadwal-card hari-selasa h-100 shadow-sm text-center">
        <h3 class="card-header h5 mb-0">Selasa</h3>
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><div class="fw-semibold">Pemrograman Berbasis Web</div><small class="text-body-secondary">14.10 - 15.50<br>Ruang H.7.1</small></li>
        </ul></div></div>
      <div class="col-12 col-md-3"><div class="card jadwal-card hari-rabu h-100 shadow-sm text-center">
        <h3 class="card-header h5 mb-0">Rabu</h3>
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><div class="fw-semibold">Rekayasa Perangkat Lunak</div><small class="text-body-secondary">09.30 - 12.00<br>Ruang H.5.10</small></li>
          <li class="list-group-item"><div class="fw-semibold">Kriptografi</div><small class="text-body-secondary">12.30 - 15.00<br>Online (Kulino)</small></li>
        </ul></div></div>
      <div class="col-12 col-md-3"><div class="card jadwal-card hari-kamis h-100 shadow-sm text-center">
        <h3 class="card-header h5 mb-0">Kamis</h3>
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><div class="fw-semibold">Basis Data</div><small class="text-body-secondary">08.40 - 10.20<br>Ruang H.7.1</small></li>
          <li class="list-group-item"><div class="fw-semibold">Sistem Operasi</div><small class="text-body-secondary">12.30 - 15.00<br>Ruang H.3.1</small></li>
        </ul></div></div>
      <div class="col-12 col-md-3"><div class="card jadwal-card hari-jumat h-100 shadow-sm text-center">
        <h3 class="card-header h5 mb-0">Jumat</h3>
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><div class="fw-semibold">Penambangan Data</div><small class="text-body-secondary">09.30 - 12.00<br>Online (Kulino)</small></li>
        </ul></div></div>
      <div class="col-12 col-md-3"><div class="card jadwal-card hari-sabtu h-100 shadow-sm text-center">
        <h3 class="card-header h5 mb-0">Sabtu</h3>
        <ul class="list-group list-group-flush"><li class="list-group-item fst-italic text-body-secondary">Tidak ada jadwal</li></ul></div></div>
      <div class="col-12 col-md-3"><div class="card jadwal-card hari-minggu h-100 shadow-sm text-center">
        <h3 class="card-header h5 mb-0">Minggu</h3>
        <ul class="list-group list-group-flush"><li class="list-group-item fst-italic text-body-secondary">Tidak ada jadwal</li></ul></div></div>
    </div>
  </div>
</section>

<section id="profile" class="py-5 bg-latte">
  <div class="container">
    <h2 class="display-5 fw-bold text-center mb-4 section-title">Profil Mahasiswa</h2>
    <div class="row g-4 align-items-center">
      <div class="col-12 col-md-4 text-center">
        <div class="foto-ring rounded-circle mx-auto shadow">
          <img src="20260817_002329.jpg" alt="Foto Muhammad Rafi" class="foto-profil rounded-circle"
               onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 220 220%22%3E%3Crect width=%22220%22 height=%22220%22 fill=%22%23dee2e6%22/%3E%3Ccircle cx=%22110%22 cy=%2285%22 r=%2242%22 fill=%22%23adb5bd%22/%3E%3Cpath d=%22M30 220c0-44 36-78 80-78s80 34 80 78z%22 fill=%22%23adb5bd%22/%3E%3C/svg%3E'">
        </div>
      </div>
      <div class="col-12 col-md-8">
        <div class="card profile-card border-0 shadow-lg text-center"><div class="card-body p-4">
          <h3 class="card-title h4 fw-bold mb-1">Muhammad Rafi</h3>
          <p class="mb-3">Mahasiswa Teknik Informatika</p>
          <div class="table-responsive">
            <table class="table table-borderless text-center align-middle mb-0"><tbody>
              <tr><th scope="row">NIM</th><td>A11.2025.16158</td></tr>
              <tr><th scope="row">Program Studi</th><td>Teknik Informatika</td></tr>
              <tr><th scope="row">Universitas</th><td>Universitas Dian Nuswantoro</td></tr>
              <tr><th scope="row">Email</th><td class="text-break">111202516158@mhs.dinus.ac.id</td></tr>
              <tr><th scope="row">Telepon</th><td>085174309385</td></tr>
              <tr><th scope="row">Alamat</th><td>Menoreh, Sampangan, Gajahmungkur</td></tr>
            </tbody></table>
          </div>
        </div></div>
      </div>
    </div>
  </div>
</section>
</main>

<footer class="text-center py-4 bg-espresso text-white-50" data-bs-theme="dark">
  <div class="container">
    <div class="fs-3 mb-1 footer-icons">
      <a class="mx-1" href="https://www.instagram.com/remorapi/" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
      <a class="mx-1" href="#" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
      <a class="mx-1" href="https://wa.me/6285174309385" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
    </div>
    <small>Muhammad Rafi &copy; 2026</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script>
  const menu = document.getElementById("navMenu");
  document.querySelectorAll("#navMenu .nav-link").forEach((link) => {
    link.addEventListener("click", () => {
      const collapse = bootstrap.Collapse.getInstance(menu);
      if (collapse) collapse.hide();
    });
  });

  const carouselEl = document.getElementById("carouselGallery");
  if (matchMedia("(prefers-reduced-motion: reduce)").matches) {
    bootstrap.Carousel.getOrCreateInstance(carouselEl).pause();
    carouselEl.removeAttribute("data-bs-ride");
  }
</script>

<script>
  var hasilWaktu = document.getElementById("tanggal-jam");
  if (!hasilWaktu) {
    var teksHero = document.querySelector("#home .fs-2");
    hasilWaktu = document.createElement("p");
    hasilWaktu.id = "tanggal-jam";
    hasilWaktu.className = "small mt-3 mb-0";
    teksHero.insertAdjacentElement("afterend", hasilWaktu);
  }

  // Tambah angka 0 di depan supaya selalu 2 digit (mis. 5 -> 05)
  function duaDigit(angka) {
    return angka < 10 ? "0" + angka : angka;
  }

  function tampilkanWaktu() {
    var waktu = new Date(); // instance dari class Date
    hasilWaktu.innerHTML =
      duaDigit(waktu.getDate()) + "/" +
      duaDigit(waktu.getMonth() + 1) + "/" + // getMonth() mulai dari 0
      waktu.getFullYear() + " " +
      duaDigit(waktu.getHours()) + ":" +
      duaDigit(waktu.getMinutes()) + ":" +
      duaDigit(waktu.getSeconds());
  }

  tampilkanWaktu();
  setInterval(tampilkanWaktu, 1000);
</script>

<script>
  var cssDark = document.createElement("style");
  cssDark.textContent =
    'html[data-tema="dark"] body { background-color: #17110e; color: #f3ece2; }' +
    'html[data-tema="dark"] .bg-latte { background-color: #211813 !important; }' +
    'html[data-tema="dark"] .card-journal { background-color: #261b16; color: #f3ece2; box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,.5); }' +
    'html[data-tema="dark"] .jadwal-card { background-color: #261b16; }' +
    'html[data-tema="dark"] .jadwal-card .list-group-item { color: #f3ece2; }' +
    'html[data-tema="dark"] .hari-senin { --hari: #6b4a3a; }' +
    'html[data-tema="dark"] .hari-minggu { --hari: #6e4a3c; }' +
    'html[data-tema="dark"] .foto-profil { border-color: #211813; }' +
    'html[data-tema="dark"] #gallery .carousel-inner { box-shadow: 0 0.5rem 1.25rem rgba(0,0,0,.6); }';
  document.head.appendChild(cssDark);

  var daftarMenu = document.querySelector("#navMenu .navbar-nav");
  var itemTema = document.createElement("li");
  itemTema.className = "nav-item d-flex align-items-center gap-2 ms-md-3 mt-2 mt-md-0";
  itemTema.innerHTML =
    '<button type="button" id="btnDark" class="btn btn-sm btn-dark border border-secondary" aria-label="Mode gelap (Dark)" title="Dark">' +
    '<i class="bi bi-moon-stars-fill"></i></button>' +
    '<button type="button" id="btnLight" class="btn btn-sm btn-danger" aria-label="Mode terang (Light)" title="Light">' +
    '<i class="bi bi-brightness-high-fill"></i></button>';
  daftarMenu.appendChild(itemTema);

  var btnDark = document.getElementById("btnDark");
  var btnLight = document.getElementById("btnLight");

  function setTema(tema) {
    var html = document.documentElement;
    html.setAttribute("data-tema", tema);
    html.setAttribute("data-bs-theme", tema);
    btnDark.classList.toggle("active", tema === "dark");
    btnLight.classList.toggle("active", tema === "light");
    btnDark.setAttribute("aria-pressed", tema === "dark");
    btnLight.setAttribute("aria-pressed", tema === "light");
    try { localStorage.setItem("tema-journal", tema); } catch (e) {}
  }

  btnDark.addEventListener("click", function () { setTema("dark"); });
  btnLight.addEventListener("click", function () { setTema("light"); });

  var temaTersimpan = "light";
  try { temaTersimpan = localStorage.getItem("tema-journal") === "dark" ? "dark" : "light"; } catch (e) {}
  setTema(temaTersimpan);
</script>
</body>
</html>
