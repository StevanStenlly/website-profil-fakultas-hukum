<?php
require '../function.php';
require '../cek.php';
$idd = $_GET["nip"];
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
      <h1>Kelola Tenaga Kerja</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item"><a href="tables-data.php">Kelola Tenaga Kerja</a></li>
          <li class="breadcrumb-item active">Perbarui Tenaga Kerja</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Perbarui Tenaga Kerja</h5>

              <?php
              $ambilsemuadata = mysqli_query($conn, "SELECT * FROM data_fh WHERE nip = '$idd'");
              while ($data = mysqli_fetch_array($ambilsemuadata)) {
                $gambar = $data['gambar'];
                $nama_data = $data['nama_data'];
                $kategori = $data['kategori'];
                $nip = $data['nip'];
                $link_data = $data['link_data'];
                $idd = $data['nip'];
              ?>

                <form action="" method="POST" enctype="multipart/form-data">

                  <label>Foto</label>
                  <br>
                  <input type="file" name="gambar" value="<?= $gambar; ?>" class="form-control-file">
                  <br>
                  <small id="fileHelpId" class="form-text text-muted">Upload file image (jpg,jpeg,png)</small>
                  <br>
                  <br>
                  <img src="img/<?php echo $gambar; ?>" alt="<?php echo $gambar; ?>" height="100" width="100">
                  <br>
                  <br>
                  <label>Nama</label>
                  <input type="text" name="nama_data" value="<?= $nama_data; ?>" placeholder="Nama" class="form-control">
                  <br>
                  <label>NIP</label>
                  <input type="text" name="nip" value="<?= $nip; ?>" placeholder="NIP" class="form-control">
                  <br>
                  <label>Profesi</label>
                  <div class="mb-3 row">
                    <div class="col-sm-10">
                      <select type="text" class="form-control" name="kategori">
                        <option value="<?= $kategori; ?>"><?php echo $data['kategori']; ?></option>
                        <option value="Tenaga Pendidik">Tenaga Pendidik</option>
                        <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
                      </select>
                    </div>
                  </div>

                  <label>Link Profil</label>
                  <input type="text" name="link_data" value="<?= $link_data; ?>" placeholder="Link Profil" class="form-control">
                  <br>
                  <?php
                  $tampiladmin = mysqli_query($conn, "SELECT * FROM admin");
                  while ($id = mysqli_fetch_array($tampiladmin)) {
                  ?>
                    <input type="hidden" name="id_admin" value="<?php echo $id['id_admin']; ?>">
                  <?php
                  };
                  ?>
                  <a type="button" class="btn btn-danger" href="tables-data.php">
                    Kembali
                  </a>
                  <input type="hidden" name="idd" value="<?= $idd; ?>">
                  <button type="sumbit" class="btn btn-primary" name="updatedata">Perbarui</button>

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