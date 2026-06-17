<?php
require '../function.php';
require '../cek.php';
$iddo = $_GET["id_dokumen"];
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
      <h1>Kelola Dokumen</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item"><a href="tables-data.php">Kelola Dokumen</a></li>
          <li class="breadcrumb-item active">Perbarui Dokumen</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Perbarui Dokumen</h5>

              <?php
              $ambilsemuadokumen = mysqli_query($conn, "SELECT * FROM dokumen WHERE id_dokumen = '$iddo'");
              while ($data = mysqli_fetch_array($ambilsemuadokumen)) {
                $gambar_dokumen = $data['gambar_dokumen'];
                $nama_dokumen = $data['nama_dokumen'];
                $keterangan = $data['keterangan'];
                $link_dokumen = $data['link_dokumen'];
                $iddo = $data['id_dokumen'];
              ?>

                <form action="" method="POST" enctype="multipart/form-data">

                  <label>Gambar Dokumen</label>
                  <br>
                  <input type="file" name="gambar_dokumen" value="<?= $gambar_dokumen; ?>" class="form-control-file">
                  <br>
                  <small id="fileHelpId" class="form-text text-muted">Upload file image (jpg,jpeg,png)</small>
                  <br>
                  <br>
                  <img src="img/<?php echo $gambar_dokumen; ?>" alt="<?php echo $gambar_dokumen; ?>" height="100" width="100">
                  <br>
                  <br>
                  <label>Nama Dokumen</label>
                  <p class="form-control"><?php echo $data["nama_dokumen"]; ?></p>
                  <br>
                  <label>Keterangan Dokumen</label>
                  <textarea type="text" name="keterangan" value="<?= $keterangan; ?>" rows="8" class="form-control mySummernote"><?php echo $keterangan ?></textarea>
                  <br>
                  <label>Link Dokumen</label>
                  <input type="text" name="link_dokumen" value="<?= $link_dokumen; ?>" placeholder="Link Dokumen" class="form-control">
                  <br>
                  <?php
                  $tampiladmin = mysqli_query($conn, "SELECT * FROM admin");
                  while ($id = mysqli_fetch_array($tampiladmin)) {
                  ?>
                    <input type="hidden" name="id_admin" value="<?php echo $id['id_admin']; ?>">
                  <?php
                  };
                  ?>
                  <a type="button" class="btn btn-danger" href="tables-dokumen.php">
                    Kembali
                  </a>
                  <input type="hidden" name="iddo" value="<?= $iddo; ?>">
                  <button type="sumbit" class="btn btn-primary" name="updatedokumen">Perbarui</button>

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