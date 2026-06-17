<?php
require '../function.php';
require '../cek.php';
$idg = $_GET["id_galeri"];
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
      <h1>Kelola Galeri</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item"><a href="tables-galeri.php">Kelola Galeri</a></li>
          <li class="breadcrumb-item active">Perbarui Galeri</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Perbarui Galeri</h5>

              <?php
              $ambilsemuadatagaleri = mysqli_query($conn, "SELECT * FROM galeri WHERE id_galeri = '$idg'");
              while ($data = mysqli_fetch_array($ambilsemuadatagaleri)) :
                $nama_foto = $data['nama_foto'];
                $foto = $data['foto'];
              ?>

                <form action="" method="POST" enctype="multipart/form-data">
                  <label>Foto</label>
                  <br>
                  <input type="file" name="foto" value="<?= $foto; ?>" class="form-control-file">
                  <br>
                  <small id="fileHelpId" class="form-text text-muted">Upload file image (jpg,jpeg,png)</small>
                  <br>
                  <img src="img/<?php echo $foto; ?>" alt="<?php echo $foto; ?>" height="100" width="100">
                  <br>
                  <br>
                  <label>Nama Foto</label>
                  <input type="text" name="nama_foto" value="<?= $nama_foto; ?>" placeholder="Nama Foto" class="form-control">
                  <?php
                  $tampiladmin = mysqli_query($conn, "SELECT * FROM admin");
                  while ($id = mysqli_fetch_array($tampiladmin)) {
                  ?>
                    <input type="hidden" name="id_admin" value="<?php echo $id['id_admin']; ?>">
                  <?php
                  };
                  ?>
                  <br>
                  <a type="button" class="btn btn-danger" href="tables-galeri.php">
                    Kembali
                  </a>
                  <input type="hidden" name="idg" value="<?= $idg; ?>">
                  <button type="sumbit" class="btn btn-primary" name="updategaleri">Perbarui</button>

                </form>
              <?php
              endwhile;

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