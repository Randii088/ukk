<?php
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rand Laundry</title>
  <link rel="icon" href="Rand.png">

  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <!-- //navbar -->
  <nav class="navbar justify-content-end navbar-expand-lg bg-white navbar-light shadow-sm fixed-top">
    <div class="container-fluid d-flex justify-content-between">
      <a class="navbar-brand" href="#"></a>
      <img src="img/SIPAS.png" alt="Logo" width="100" height="60" class="rounded-circle me-2">
      SIPAS (Sistem Pengaduan Sarana Sekolah)
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse d-flex justify-content-end" id="navbarSupportedContent">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Beranda</a>
          </li>

          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#kategori">Kategori</a>
            </li>
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Tentang</a>
              </li>
              <ul class="navbar-nav">
                <li class="nav-item">
                  <a class="nav-link active" aria-current="page" href="#">Kontak</a>
                </li>
              </ul>
      </div>
    </div>
  </nav>
  <!-- akhir navbar -->
  <!-- awal hero -->
  <div class="hero">
    <h1>Sarana Terpantau Pembelajaran Bermutu</h1>
    <p>Pengaduan Cepat Sarana Tepat</p>
    <div class="hitam">  </div>
    <a href="cabang_login.php">
      <button type="button" class="button-hero btn btn-primary">
        Klik Untuk Login
      </button>
    </a>
  </div>
  <!-- akhir hero -->


  <!-- awal card -->
  <div class="container " id="kategori">
    <h3 class="text-center mb-4" > Kategori</h3>
    <div class="row justify-content-end">
      <div class="col-md-4">
        <div class="card" style="width: 18rem;">
          <img src="img/laboratorium.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Laboratorium</h5>
            <p class="card-text"></p>
            <a href="#" class="btn-card btn btn-primary">Go somewhere</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card" style="width: 18rem;">
          <img src="img/kelas.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Kelas</h5>
            <p class="card-text">Another quick example text for the second card.</p>
            <a href="#" class="btn-card btn btn-primary">Go somewhere</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card" style="width: 18rem;">
          <img src="laundry.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Lapangan</h5>
            <p class="card-text">Third card with some example text.</p>
            <a href="#" class="btn-card btn btn-primary">Go somewhere</a>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-end mt-4">
      <div class="col-md-4">
        <div class="card" style="width: 18rem;">
          <img src="img/mushola.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Mushola</h5>
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s
              content.</p>
            <a href="#" class="btn-card btn btn-primary">Go somewhere</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card" style="width: 18rem;">
          <img src="laundry1.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Aula</h5>
            <p class="card-text">Another quick example text for the second card.</p>
            <a href="#" class="btn-card btn btn-primary">Go somewhere</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card" style="width: 18rem;">
          <img src="laundry.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Alat Olahraga</h5>
            <p class="card-text">Third card with some example text.</p>
            <a href="#" class="btn-card btn btn-primary">Go somewhere</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- akhir card -->

  <!-- awal tentang -->
  <div class="tentang">
    <h3 class="text-center mb-4"> Tentang SIPAS</h3>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <p>SIPAS (Sistem Pengaduan Sarana Sekolah) adalah sebuah platform inovatif yang dirancang untuk memudahkan
            siswa dalam melaporkan masalah terkait sarana dan fasilitas di lingkungan sekolah.
            Dengan SIPAS, pengguna dapat dengan cepat mengajukan pengaduan mengenai kerusakan, kekurangan, atau kebutuhan
            perbaikan sarana sekolah seperti ruang kelas, laboratorium, perpustakaan, dan fasilitas olahraga.</p>
          <p>Platform ini bertujuan untuk meningkatkan kualitas sarana sekolah melalui sistem pelaporan yang efisien dan
            transparan. Setiap pengaduan yang diajukan akan ditindaklanjuti oleh tim manajemen sekolah, memastikan bahwa
            masalah yang dilaporkan mendapatkan perhatian yang tepat waktu. SIPAS juga menyediakan fitur pelacakan status
            pengaduan, sehingga pengguna dapat memantau perkembangan penanganan masalah yang mereka laporkan.</p>
          <p>Dengan menggunakan SIPAS, diharapkan tercipta lingkungan sekolah yang lebih baik dan nyaman bagi seluruh
            komunitas sekolah, mendukung proses pembelajaran yang optimal.</p>
        </div>
      </div>
    </div>

   <!-- akhir tentang -->

  

  <script src="bootstrap/js/bootstrap.min.js"></script>
  <script src="https://kit.fontawesome.com/c5b61e09e6.js" crossorigin="anonymous"></script>
</body>

</html>