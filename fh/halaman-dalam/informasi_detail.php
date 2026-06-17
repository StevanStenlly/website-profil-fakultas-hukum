<?php
require '../function.php';
$detail = $_GET["id_informasi"];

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
          $tampilkandetail = mysqli_query($conn, "SELECT * FROM informasi WHERE id_informasi = '$detail'");
          while ($data =mysqli_fetch_array($tampilkandetail)){  
        ?>

      <h2>Detail Informasi <?php echo $data["kategori_informasi"];?></h2>

      <ol>
        <li><a href="../index.php">Beranda</a></li>
        <li><a href="informasi.php?kategori_informasi=<?php echo $data["kategori_informasi"]; ?>"><?php echo $data["kategori_informasi"]; ?></a></li>
        <li>Detail Informasi <?php echo $data["kategori_informasi"]; ?></li>
      </ol>
      <?php
          };
        ?>
    </div>

  </div>
</section><!-- End Breadcrumbs Section -->

<section id="portfolio-details" class="portfolio-details">
    <?php
        $ambilinformasi = mysqli_query($conn, "SELECT * FROM informasi WHERE id_informasi = '$detail'");
        while ($data =mysqli_fetch_array($ambilinformasi)){  
    ?>
      <div class="container" data-aos="fade-up">

        <div class="row gy-4 ">

          <div class="col-lg-8" >
            <div class="portfolio-details-slider swiper">
              <div class="swiper-wrapper align-items-center">
                  <img src="../admin/img/<?php echo $data["foto_informasi"]; ?>" class="card-img-top img-thumbnail" alt="<?php echo $data["kategori_informasi"]; ?>">

              </div>
             
            </div>
          </div>

          <div class="col-lg-4 ">
            <div class="portfolio-info">
              <h3>Informasi <?php echo $data["kategori_informasi"]; ?></h3>
              <ul>
                <li><strong>Kategori</strong>: <?php echo $data["kategori_informasi"]; ?></li>
                <li><strong>Tanggal Informasi</strong>: <?php echo $data["tanggal"]; ?></li>
              </ul>
            </div>
            <div class="portfolio-description">
              <h2><?php echo $data["nama_informasi"]; ?></h2>
              <p>
                <?php echo $data["keterangan_info"]; ?>
              </p>
            </div>
          </div>

        </div>

      </div>

    <?php
        };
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