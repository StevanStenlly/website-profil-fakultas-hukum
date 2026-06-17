<?php
require '../function.php';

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

<!-- ======= Breadcrumbs Section ======= -->
<section class="breadcrumbs">
  <div class="container">

    <div class="d-flex justify-content-between align-items-center">

      <h2>Struktur Organisasi</h2>

      <ol>
        <li><a href="../index.php">Beranda</a></li>

        <li><a>Struktur Organisasi</a></li>

      </ol>
    </div>

  </div>
</section><!-- End Breadcrumbs Section -->

<section  class="portfolio section-bg">

<div class="container" data-aos="fade-up" data-aos-delay="100">

  <div class="section-title">
    <h2>Struktur Organisasi</h2>
  </div>

  <?php
    $tampilkanorganisasi = mysqli_query($conn, "SELECT * FROM about ");
    ($organisasi =mysqli_fetch_array($tampilkanorganisasi))  
  ?>

      <div class="portfolio-wrap">
        <img src="../admin/img/<?php echo $organisasi['organisasi']; ?> " class="img-fluid" alt=""  width="1300">
        <div class="portfolio-info">
          <div class="portfolio-links">
            <a href="../admin/img/<?php echo $organisasi['organisasi']; ?> " width="450" data-gallery="portfolioGallery" class="portfolio-lightbox"><i class="bi bi-plus"></i></a>
   
          </div>
        </div>
      </div>

    <?php
      ;
    ?>

</div>

</section><!-- End Our Portfolio Section -->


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

</body>

</html>