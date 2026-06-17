<?php
require '../function.php';
require '../cek.php';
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
      <h1>Kelola Informasi</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item"><a href="tables-informasi.php">Kelola Informasi</a></li>
          <li class="breadcrumb-item active">Tambah Informasi</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tambah Informasi</h5>

              <form action="" method="POST" enctype="multipart/form-data">
                <label>Kategori Informasi</label>
                <div class="mb-3 row">
                  <div class="col-sm-10">
                    <select class="form-control" name="kategori_informasi" required>
                      <option value="">- Pilih Kategori -</option>
                      <option value="Akademik">Akademik</option>
                      <option value="Kegiatan Fakultas">Fakultas</option>
                    </select>
                  </div>
                </div>
                <label>Gambar Informasi</label>
                <br>
                <input type="file" name="foto_informasi" class="form-control-file" required>
                <br>
                <small id="fileHelpId" class="form-text text-muted">Upload file image (jpg,jpeg,png)</small>
                <br>
                <br>
                <label>Judul Informasi</label>
                <input type="text" name="nama_informasi" placeholder="Judul" class="form-control" required>
                <br>
                <label>Keterangan Informasi</label>
                <textarea type="text" name="keterangan_info" rows="7" class="form-control mySummernote" required></textarea>
                <br>
                <label>Link Informasi</label>
                <input type="text" name="link_informasi" placeholder="Link" class="form-control" required>
                <br>
                <input type="hidden" name="tanggal" value="<?php echo date("Y-m-d"); ?>">

                <?php
                $tampiladmin = mysqli_query($conn, "SELECT * FROM admin");
                while ($id = mysqli_fetch_array($tampiladmin)) {
                ?>
                  <input type="hidden" name="id_admin" value="<?php echo $id['id_admin']; ?>">
                <?php
                };
                ?>

                <br>
                <br>
                <a type="button" class="btn btn-danger" href="tables-informasi.php">
                  Kembali
                </a>
                <button type="sumbit" class="btn btn-primary" name="addnewinformasi">Tambah</button>

              </form>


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