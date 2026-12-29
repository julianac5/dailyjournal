<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Porsche Daily Journal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

  <style>
    /* Theme Switcher */
    body.dark-theme {
      background-color: #212529;
      color: #f8f9fa;
    }
    body.dark-theme .navbar,
    body.dark-theme footer {
      background-color: #343a40 !important;
      border-color: #495057 !important;
    }
    body.dark-theme .navbar-brand,
    body.dark-theme .nav-link,
    body.dark-theme footer a,
    body.dark-theme footer p {
      color: #f8f9fa !important;
    }
    body.dark-theme .navbar-toggler {
      border-color: #adb5bd;
    }
    body.dark-theme .navbar-toggler-icon {
      filter: invert(1);
    }
    body.dark-theme .bg-danger-subtle {
      background-color: #343a40 !important;
    }
    body.dark-theme .bg-white,
    body.dark-theme .bg-light {
      background-color: #343a40 !important;
    }
    body.dark-theme .card {
      background-color: #343a40;
      color: #f8f9fa;
      border-color: #495057;
    }
    body.dark-theme .card-footer {
      background-color: #495057 !important;
      color: #f8f9fa !important;
    }
    body.dark-theme .text-secondary,
    body.dark-theme .text-dark {
      color: #ced4da !important;
    }
    .theme-btn {
      margin-left: 6px;
      white-space: nowrap;
    }
  </style>

</head>
<body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#home">Porsche Daily Journal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Buka navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
          <li class="nav-item"><a class="nav-link" href="#about-me">About Me</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php" target="_blank">Login</a></li>

        </ul>
        <div class="d-flex align-items-center ms-lg-3 mt-3 mt-lg-0">
          <button type="button" class="btn btn-dark btn-sm theme-btn" id="darkBtn" onclick="setTheme('dark')">
            <i class="bi bi-moon-fill"></i> Dark
          </button>
          <button type="button" class="btn btn-light btn-sm border theme-btn" id="lightBtn" onclick="setTheme('light')">
            <i class="bi bi-sun-fill"></i> Light
          </button>
        </div>
      </div>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="bg-danger-subtle py-5" id="home">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-md-8">
          <h1 class="display-5 fw-bold">Discover Porsche, Experience Excellence</h1>
          <p class="lead text-secondary mb-0">Mengenal dunia Porsche melalui desain, teknologi, kecepatan, dan keindahan mobil sport legendaris.</p>
        </div>
        <div class="col-md-4 text-center">
          <img src="porsche 911 gt3rs.jpg" alt="Porsche 911 GT3 RS" class="img-fluid rounded shadow">
        </div>
      </div>
    </div>
  </section>

<!-- ARTICLE SECTION: data diambil otomatis dari database -->
<section class="container py-5" id="article">
  <h2 class="text-center text-lowercase mb-4">article</h2>
  <div class="row g-4 justify-content-center">
    <?php
    require_once "koneksi.php";
    $articleResult = $conn->query("SELECT id, judul, isi, gambar, tanggal, username FROM article ORDER BY id DESC");
    if ($articleResult && $articleResult->num_rows > 0):
      while ($article = $articleResult->fetch_assoc()):
        $judulAman = htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8");
        $isiAman = htmlspecialchars($article["isi"], ENT_QUOTES, "UTF-8");
        $gambarNama = basename($article["gambar"] ?? "");
        $gambarPath = __DIR__ . "/img/" . $gambarNama;
        $tanggalAman = htmlspecialchars($article["tanggal"] ?? "", ENT_QUOTES, "UTF-8");
    ?>
      <div class="col-12 col-sm-6 col-lg-4">
        <article class="card h-100 shadow-sm">
          <?php if ($gambarNama !== "" && is_file($gambarPath)): ?>
            <img src="img/<?= rawurlencode($gambarNama) ?>" alt="<?= $judulAman ?>" class="card-img-top" style="height:220px; object-fit:cover;">
          <?php else: ?>
            <div class="bg-light text-secondary d-flex align-items-center justify-content-center" style="height:220px;">Gambar tidak tersedia</div>
          <?php endif; ?>
          <div class="card-body">
            <h3 class="card-title h5"><?= $judulAman ?></h3>
            <p class="card-text text-secondary"><?= nl2br($isiAman) ?></p>
          </div>
          <div class="card-footer bg-light text-secondary small"><?= $tanggalAman ?></div>
        </article>
      </div>
    <?php endwhile; else: ?>
      <div class="col-12"><div class="alert alert-info text-center">Belum ada artikel. Silakan tambahkan artikel melalui halaman Login &gt; Article.</div></div>
    <?php endif; ?>
  </div>
</section>

<!-- GALLERY SECTION -->
  <section class="bg-danger-subtle py-5" id="gallery">
    <div class="container text-center">
      <h2 class="text-lowercase mb-4">gallery</h2>
      <div class="position-relative mx-auto">
        <img src="porsche 911 gt3rs.jpg" alt="Porsche 911 GT3 RS" class="img-fluid rounded shadow" id="mainGallery">
        <button class="btn btn-dark position-absolute top-50 start-0 translate-middle-y ms-2" onclick="changeImage(-1)" aria-label="Foto sebelumnya">
          <i class="bi bi-chevron-left"></i>
        </button>
        <button class="btn btn-dark position-absolute top-50 end-0 translate-middle-y me-2" onclick="changeImage(1)" aria-label="Foto berikutnya">
          <i class="bi bi-chevron-right"></i>
        </button>
      </div>
      <h3 class="h5 mt-3 fw-bold" id="galleryCaption">Porsche 911 GT3 RS</h3>
      <p class="text-secondary mb-0" id="galleryDescription">Perpaduan performa, aerodinamika, dan desain sport.</p>
    </div>
  </section>

  <!-- SCHEDULE SECTION: SOAL 1 -->
  
<!-- SCHEDULE SECTION -->
<section class="container py-5" id="schedule">
  <h2 class="text-center mb-4">My Schedule</h2>

  <div class="row g-4">

    <!-- Monday -->
    <div class="col-6 col-sm-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title text-center"
              style="color: #ff69a6;">
            Monday
          </h5>
          <p class="card-text">Belajar Pemrograman Web</p>
        </div>
      </div>
    </div>

    <!-- Tuesday -->
    <div class="col-6 col-sm-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title text-center"
              style="color: #ff69a6;">
            Tuesday
          </h5>
          <p class="card-text">Belajar Basis Data</p>
        </div>
      </div>
    </div>

    <!-- Wednesday -->
    <div class="col-6 col-sm-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title text-center"
              style="color: #ff69a6;">
            Wednesday
          </h5>
          <p class="card-text">Mengerjakan Tugas Kuliah</p>
        </div>
      </div>
    </div>

    <!-- Thursday - Friday -->
    <div class="col-6 col-sm-8">
      <div class="card h-100 shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title text-center"
              style="color: #ff69a6;">
            Thursday - Friday
          </h5>
          <p class="card-text">
            Menyelesaikan tugas dan project.
          </p>
        </div>
      </div>
    </div>

    <!-- Saturday -->
    <div class="col-6 col-sm-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title text-center"
              style="color: #ff69a6;">
            Saturday
          </h5>
          <p class="card-text">
            Istirahat dan kegiatan pribadi
          </p>
        </div>
      </div>
    </div>

  </div>
</section>

  <!-- ABOUT ME SECTION: SOAL 2 -->
  <section class="bg-danger-subtle py-5" id="about-me">
    <div class="container">
      <h2 class="text-center fw-bold mb-4">About Me</h2>
      <div class="d-flex flex-column flex-sm-row align-items-center gap-4 gap-md-5">
        <div class="flex-shrink-0 text-center">
          <img
            src="lucuu.jpeg"
            alt="Foto profil Juliana"
            class="rounded-circle img-fluid shadow"
            style="width: 200px; height: 200px; object-fit: cover; object-position: center;"
          >
        </div>
        <div>
          <h3 class="fw-bold text-center text-sm-start">Halo, saya Juliana Chakim!</h3>
          <p class="text-secondary">
            Saya adalah mahasiswa Teknik Informatika yang tertarik mempelajari teknologi,
            pemrograman web, dan desain antarmuka website.
          </p>
          <p class="text-secondary mb-0">
            Saya senang mempelajari hal baru, mengembangkan keterampilan, dan mencoba
            membuat website yang menarik serta mudah digunakan. Melalui website ini,
            saya berbagi informasi dan hal-hal yang saya sukai.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="text-center py-4 bg-white border-top">
    <div class="mb-3">
      <a href="https://www.instagram.com/jlianaac_?mdxt=MTN4Zm1saDUzbnpkMg==" target="_blank" class="text-danger fs-3 mx-2" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
      <a href="#" class="text-dark fs-3 mx-2" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
      <a href="#" class="text-dark fs-3 mx-2" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
    </div>
    <p class="mb-0 text-secondary">Juliana Chakim &copy; 2026</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const galleryImages = [
      { src: "porsche 911 gt3rs.jpg", title: "Porsche 911 GT3 RS", description: "Perpaduan performa, aerodinamika, dan desain sport." },
      { src: "TURBO S.webp", title: "Porsche 911 Turbo S", description: "Mobil sport dengan performa tinggi dan desain elegan." },
      { src: "rs.webp", title: "Porsche 718 Spyder RS", description: "Sensasi berkendara sporty dengan atap terbuka." },
      { src: "porsche taycan.jpg", title: "Porsche Taycan", description: "Mobil sport listrik dengan teknologi modern." },
      { src: "porsche panamera.avif", title: "Porsche Panamera", description: "Kenyamanan sedan mewah dengan karakter sport." },
      { src: "porsche spyder.avif", title: "Porsche 918 Spyder", description: "Supercar hybrid dengan desain ikonik." },
      { src: "porsche box.jpg", title: "Porsche 718 Boxster", description: "Roadster dengan desain dinamis dan sporty." },
      { src: "RWB.jpg", title: "RWB Porsche 911", description: "Porsche dengan modifikasi wide-body yang khas." },
      { src: "suki.jpg", title: "Honda S2000", description: "Mobil sport ikonik yang tampil dalam 2 Fast 2 Furious." }
    ];
    let currentImage = 0;
    function changeImage(direction) {
      currentImage = (currentImage + direction + galleryImages.length) % galleryImages.length;
      const image = galleryImages[currentImage];
      document.getElementById("mainGallery").src = image.src;
      document.getElementById("mainGallery").alt = image.title;
      document.getElementById("galleryCaption").textContent = image.title;
      document.getElementById("galleryDescription").textContent = image.description;
    }

    // THEME SWITCHER
    function setTheme(theme) {
      document.body.classList.toggle("dark-theme", theme === "dark");
      document.getElementById("darkBtn").classList.toggle("active", theme === "dark");
      document.getElementById("lightBtn").classList.toggle("active", theme === "light");
      localStorage.setItem("selectedTheme", theme);
    }

    // Gunakan tema tersimpan; default Light
    document.addEventListener("DOMContentLoaded", function () {
      const savedTheme = localStorage.getItem("selectedTheme") || "light";
      setTheme(savedTheme);
    });
  </script>
</body>
</html>
 