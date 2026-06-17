<?php
require '../function.php';
require '../cek.php';
$idc = $_GET["id_contact"];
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
      <h1>Kelola Kontak</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item"><a href="tables-contact.php">Kelola Kontak</a></li>
          <li class="breadcrumb-item active">Perbarui Kontak</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Perbarui Kontak</h5>

              <?php
              $ambilsemuadatacontact = mysqli_query($conn, "SELECT * FROM contact WHERE id_contact = '$idc'");
              while ($data = mysqli_fetch_array($ambilsemuadatacontact)) {
                $email = $data['email'];
                $link_ig = $data['link_ig'];
                $link_yt = $data['link_yt'];
                $no_tlp = $data['no_tlp'];
                $alamat = $data['alamat'];
                $idc = $data['id_contact'];
              ?>

                <form action="" method="POST" enctype="multipart/form-data">
                  <label>Link Instagram</label>
                  <input type="text" name="link_ig" value="<?= $link_ig; ?>" placeholder="Link Instagram" class="form-control">
                  <br>
                  <label>Link Youtube</label>
                  <input type="text" name="link_yt" value="<?= $link_yt; ?>" placeholder="Link Youtube" class="form-control">
                  <br>
                  <label>Email</label>
                  <input type="text" name="email" value="<?= $email; ?>" placeholder="Email" class="form-control">
                  <br>
                  <label>Nomor Telepon</label>
                  <input type="text" name="no_tlp" value="<?= $no_tlp; ?>" placeholder="Nomer Telepon" class="form-control">
                  <br>
                  <label>Alamat</label>
                  <input type="text" name="alamat" value="<?= $alamat; ?>" placeholder="Alamat" class="form-control">
                  <br>
                  <?php
                  $tampiladmin = mysqli_query($conn, "SELECT * FROM admin");
                  while ($id = mysqli_fetch_array($tampiladmin)) {
                  ?>
                    <input type="hidden" name="id_admin" value="<?php echo $id['id_admin']; ?>">
                  <?php
                  };
                  ?>
                  <a type="button" class="btn btn-danger" href="tables-contact.php">
                    Kembali
                  </a>
                  <input type="hidden" name="idc" value="<?= $idc; ?>">
                  <button type="sumbit" class="btn btn-primary" name="updatecontact">Perbarui</button>
                </form>
              <?php
              };

              ?>

            </div>
          </div>

        </div>
      </div>
    </section>

    <main>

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