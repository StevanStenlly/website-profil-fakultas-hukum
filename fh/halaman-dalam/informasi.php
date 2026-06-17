<?php
require '../function.php';
$isi = $_GET["kategori_informasi"];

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

  <main id="main">
    <br>
    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">

          <?php
          $tampilkaninformasi = mysqli_query($conn, "SELECT * FROM informasi WHERE kategori_informasi = '$isi' GROUP BY kategori_informasi");
          ($data = mysqli_fetch_array($tampilkaninformasi))
          ?>

          <h2>Informasi <?php echo $data["kategori_informasi"]; ?></h2>

          <ol>
            <li><a href="../index.php">Beranda</a></li>
            <li>Informasi <?php echo $data["kategori_informasi"]; ?></li>
          </ol>
          <?php

          ?>
        </div>

      </div>
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page">


      <div class="row row-cols-1 row-cols-md-3 g-4 animate__animated animate__fadeInDown col-10 mx-auto ">

        <?php
        $ambilsemuainformasi = mysqli_query($conn, "SELECT * FROM informasi WHERE kategori_informasi = '$isi' order by tanggal desc");
        while ($data = mysqli_fetch_array($ambilsemuainformasi)) {
        ?>

          <div class="col">
            <div class="card h-100 text-bg-light we">
              <img src="../admin/img/<?php echo $data["foto_informasi"]; ?>" class="card-img-top img-thumbnail" alt="<?php echo $data["kategori_informasi"]; ?>">
              <div class="card-body">
                <h5 class="card-title"><?php echo $data["nama_informasi"]; ?></h5>
                <p class="card-text"><?php echo $data["keterangan_info"]; ?></p>
                <a href="<?php echo $data["link_informasi"]; ?>" class="btn btn-danger">Baca Selengkapnya</a>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"><?php echo $data["tanggal"]; ?></small>
              </div>
            </div>
          </div>

        <?php
        };
        ?>

      </div>


    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <?php
  include 'footer.php';
  ?>


  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="../assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="../assets/vendor/aos/aos.js"></script>
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="../assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="../assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="../assets/js/main.js"></script>

  <!-- Vendor JS Files -->

  <script src="../admin/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../admin/assets/vendor/tinymce/tinymce.min.js"></script>

  <!-- Template Main JS File -->
  <script src="../admin/assets/js/main.js"></script>

</body>

</html>