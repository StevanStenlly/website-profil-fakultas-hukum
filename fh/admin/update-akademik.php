<?php
require '../function.php';
require '../cek.php';
$idak = $_GET["id_akademik"];
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <?php
  include 'link.php';
  ?>

</head>

<body>

  <?php
  include 'header.php';
  include 'siderbar.php';
  ?>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Kelola Akademik</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="tables-akademik.php">Kelola Akademik</a></li>
          <li class="breadcrumb-item active">Perbarui Akademik</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card ">
            <div class="card-body">
              <h5 class="card-title">Perbarui Akademik</h5>

              <?php
              $ambilsemuadataakademik = mysqli_query($conn, "SELECT * FROM akademik WHERE id_akademik = '$idak'");
              while ($data = mysqli_fetch_array($ambilsemuadataakademik)) {
                $kalender = $data['kalender'];
                $akreditas = $data['akreditas'];
                $link_akreditas = $data['link_akreditas'];
                $link_jadwal = $data['link_jadwal'];
                $siakad = $data['siakad'];
                $idak = $data['id_akademik'];
              ?>

                <form action="" method="POST" enctype="multipart/form-data">
                  <label>Kalender</label>
                  <br>
                  <input type="file" name="kalender" value="<?= $kalender; ?>" class="form-control-file">

                  <br>
                  <small id="fileHelpId" class="form-text text-muted">Upload file image (jpg,jpeg,png)</small>
                  <br>

                  <br>
                  <img src="img/<?php echo $kalender; ?>" alt="<?php echo $kalender; ?>" height="100" width="100">
                  <br>

                  <br>
                  <br>
                  <label>Akreditas</label>
                  <br>
                  <input type="file" name="akreditas" value="<?= $akreditas; ?>" class="form-control-file">

                  <br>
                  <small id="fileHelpId" class="form-text text-muted">Upload file image (jpg,jpeg,png)</small>
                  <br>
                  <br>
                  <img src="img/<?php echo $akreditas; ?>" alt="<?php echo $akreditas; ?>" height="100" width="100">
                  <br>
                  <br>
                  <label>Link Akreditas</label>
                  <input type="text" name="link_akreditas" value="<?= $link_akreditas; ?>" placeholder="Link Akreditas" class="form-control">
                  <br>
                  <br>
                  <label>Link Jadwal</label>
                  <input type="text" name="link_jadwal" value="<?= $link_jadwal; ?>" placeholder="Link Jadwal" class="form-control">
                  <br>
                  <br>
                  <label>Link SIAKAD</label>
                  <input type="text" name="siakad" value="<?= $siakad; ?>" placeholder="Link SIAKAD" class="form-control">
                  <br>
                  <?php
                  $tampiladmin = mysqli_query($conn, "SELECT * FROM admin");
                  while ($id = mysqli_fetch_array($tampiladmin)) {
                  ?>
                    <input type="hidden" name="id_admin" value="<?php echo $id['id_admin']; ?>">
                  <?php
                  };
                  ?>
                  <br>
                  <a type="button" class="btn btn-danger" href="tables-akademik.php">
                    Kembali
                  </a>
                  <input type="hidden" name="idak" value="<?= $idak; ?>">
                  <button type="submit" class="btn btn-primary" name="updateakademik">Perbarui</button>

                </form>
              <?php
              };

              ?>

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <?php
  include 'footer.php';
  ?>


  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>


</html>