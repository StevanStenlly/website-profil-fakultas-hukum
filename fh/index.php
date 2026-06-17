<?php
require 'function.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <?php
  include 'link.php';
  ?>

</head>

<body>

  <!-- ======= Header ======= -->
  <?php
  include 'header.php';
  ?>

  <!-- ======= Hero Section ======= -->
  <section id="hero">
    <div class="hero-container">
      <div id="heroCarousel" data-bs-ride="carousel">

        <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>

        <div class="carousel-inner" role="listbox">

          <!-- Slide 1 -->
          <?php
          $tampilkanabout = mysqli_query($conn, "SELECT * FROM about");
          ($about = mysqli_fetch_array($tampilkanabout))
          ?>

          <div class="carousel-item active" style="background-image: url('assets/img/<?php echo $about['foto_about']; ?>');">

            <?php

            ?>
            <div class="carousel-container">
              <div class="carousel-content container">
                <h2 class="animate__animated animate__fadeInDown" style="text-align:center">Selamat datang di Website Fakultas Hukum</h2>
              </div>
            </div>
          </div>

        </div>


      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Sejarah ======= -->
    <section id="sejarah" class="sejarah">
      <?php
      $tampilkanabout = mysqli_query($conn, "SELECT * FROM about");
      ($about = mysqli_fetch_array($tampilkanabout))
      ?>
      <div class="container" data-aos="fade-up">

        <div class="row no-gutters">

          <div class=" justify-content-center sejarah-content">

            <div class=" d-flex flex-column justify-content-center section-title">
              <h2>Sejarah Fakultas Hukum UPR</h2>
              <p style="text-align:justify"><?php echo $about['sejarah']; ?> </p>
            </div>


          </div>
        </div>

      </div>
      <?php

      ?>
    </section><!-- End Sejarah Section -->

    <!-- ======= Profil FH Section ======= -->
    <section id="profil" class="profil">
      <?php
      $tampilkanabout = mysqli_query($conn, "SELECT * FROM about");
      ($about = mysqli_fetch_array($tampilkanabout))
      ?>
      <div class="container" data-aos="fade-up">

        <div class="row no-gutters">

          <div class="d-flex flex-column justify-content-center section-title">
            <h2 class="fw-bold" style="text-align:center">Profil Fakultas Hukum UPR</h2>
          </div>
          <iframe width="1300" height="600" <?php echo $about['yt_about']; ?>></iframe>
        </div>

      </div>
      <?php

      ?>
    </section><!-- Profil FH Section -->

    <!-- ======= Hymne Section ======= -->
    <section id="hymne" class="hymne">
      <?php
      $tampilkanabout = mysqli_query($conn, "SELECT * FROM about");
      ($about = mysqli_fetch_array($tampilkanabout))
      ?>
      <div class="container" data-aos="fade-up">

        <div class="row no-gutters">

          <div class="d-flex flex-column justify-content-center section-title">
            <h2 class="fw-bold" style="text-align:center">Hymne Fakultas Hukum UPR</h2>
          </div>
          <iframe width="1300" height="600" <?php echo $about['yt_hymne']; ?>></iframe>
        </div>

      </div>
      <?php

      ?>
    </section><!-- End Hymne Section -->

    <!-- ======= Visi Misi Section ======= -->
    <section id="visi-misi" class="visi-misi">
      <?php
      $tampilkanabout = mysqli_query($conn, "SELECT * FROM about");
      ($about = mysqli_fetch_array($tampilkanabout))
      ?>
      <div class="container" data-aos="fade-up">

        <div class="row no-gutters">

          <div class="d-flex flex-column ">
            <h2 class="fw-bold" style="text-align:center">VISI & MISI</h2>
            <p><?php echo $about['visi']; ?></p>
          </div>
        </div>

      </div>
      <?php

      ?>
    </section><!-- End Visi Misi Section -->

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <?php
  include 'footer.php';
  ?>


  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>