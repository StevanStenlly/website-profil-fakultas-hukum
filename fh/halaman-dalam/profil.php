<?php
require '../function.php';
$isi = $_GET["kategori"];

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

    <?php
          $tampilkandata = mysqli_query($conn, "SELECT * FROM data_fh WHERE kategori = '$isi' GROUP BY kategori");
          while ($data =mysqli_fetch_array($tampilkandata)){  
        ?>

      <h2><?php echo $data["kategori"]; ?></h2>

      <ol>
        <li><a href="../index.php">Beranda</a></li>

        <li><?php echo $data["kategori"]; ?></li>

      </ol>
      <?php
          };
        ?>
    </div>

  </div>
</section><!-- End Breadcrumbs Section -->

    <!-- ======= Our Team Section ======= -->
    <section id="team" class="team">
      <div class="container" data-aos="fade-up">

        <div class="section-title">

        <?php
          $tampilkandata = mysqli_query($conn, "SELECT * FROM data_fh WHERE kategori = '$isi' GROUP BY kategori");
          while ($data =mysqli_fetch_array($tampilkandata)){  
        ?>

          <h2><?php echo $data["kategori"]; ?></h2>

        <?php
          };
        ?>

        </div>

        <div class="row">

        <?php
          $ambilsemuadata = mysqli_query($conn,"SELECT * FROM data_fh WHERE kategori = '$isi' ORDER BY nama_data");
          while($data=mysqli_fetch_array($ambilsemuadata)){                                                
        ?>

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up">
            <div class="member">
              <div class="pic"><img src="../admin/img/<?php echo $data["gambar"]; ?>" class="img-fluid" alt="<?php echo $data["gambar"]; ?>"></div>
              <div class="member-info">
                <h4><a href="<?php echo $data["link_data"]; ?>"><?php echo $data["nama_data"]; ?></a></h4>
                <a>NIP: <?php echo $data["nip"]; ?></a>
                <div class="social">
                  <a href="<?php echo $data["link_ig"]; ?>"><i class="bi bi-instagram"></i></a>
                </div>
              </div>
            </div>
          </div>

          <?php
            };
          ?>

        </div>

      </div>
    </section><!-- End Our Team Section -->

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