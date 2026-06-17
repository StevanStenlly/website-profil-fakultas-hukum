<?php
require '../function.php';
$isi = $_GET["nama_dokumen"];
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
          $tampilkanakademik = mysqli_query($conn, "SELECT * FROM dokumen WHERE nama_dokumen = '$isi'");
          ($data =mysqli_fetch_array($tampilkanakademik))  
        ?>

      <h2><?php echo $data["nama_dokumen"]; ?></h2>

      <ol>
        <li><a href="../index.php">Beranda</a></li>
        <li><?php echo $data["nama_dokumen"]; ?></li>
      </ol>
      <?php
          ;
        ?>
    </div>

  </div>
</section><!-- End Breadcrumbs Section -->

<section id="portfolio-details" class="portfolio-details">
    <?php
        $ambildokumen = mysqli_query($conn, "SELECT * FROM dokumen WHERE nama_dokumen = '$isi'");
        ($data =mysqli_fetch_array($ambildokumen)) 
    ?>
      <div class="container" data-aos="fade-up">

        <div class="row gy-4 ">

          <div class="col-lg-8" >
            <div class="portfolio-details-slider swiper">
              <div class="swiper-wrapper align-items-center">
                  <img src="../admin/img/<?php echo $data["gambar_dokumen"]; ?>" class="card-img-top img-thumbnail" alt="<?php echo $data["gambar_dokumen"]; ?>">

              </div>
             
            </div>
          </div>

          <div class="col-lg-4 ">
            <div class="portfolio-info">
              <h3><?php echo $data["nama_dokumen"]; ?></h3>
              <div class="portfolio-description">
              <p>
                <?php echo $data["keterangan"]; ?>
              </p>
                <a href="<?php echo $data["link_dokumen"]; ?>">DOWNLOAD</a>
              </div>
            </div>

          </div>

        </div>

      </div>

    <?php
        ;
    ?>

    </section><!-- End Portfolio Details Section -->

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