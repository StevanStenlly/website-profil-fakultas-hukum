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
      <h1>Kelola Kontak</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item active">Kelola Kontak</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">

              <br>

              <!-- Table with stripped rows -->

              <table class="table datatable table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Link Instagram</th>
                    <th>Link Youtube</th>
                    <th>Email</th>
                    <th>Nomor Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                  $ambilsemuadatakontak = mysqli_query($conn, "SELECT * FROM contact");
                  $i = 1;
                  while ($data = mysqli_fetch_array($ambilsemuadatakontak)) {
                    $link_ig = $data['link_ig'];
                    $link_yt = $data['link_yt'];
                    $email = $data['email'];
                    $no_tlp = $data['no_tlp'];
                    $alamat = $data['alamat'];
                    $idc = $data['id_contact'];

                  ?>

                    <tr>
                      <td><?= $i++; ?></td>
                      <td><?= $link_ig; ?></td>
                      <td><?= $link_yt; ?></td>
                      <td><?= $email; ?></td>
                      <td><?= $no_tlp; ?></td>
                      <td><?= $alamat; ?></td>
                      <td>

                        <div class="d-grid d-md-flex justify-content-md-end">
                          <a class="btn btn-warning btn-sm me-md-2" href="update-contact.php?id_contact=<?php echo $data["id_contact"]; ?>">Perbarui</a>
                        </div>

                      </td>
                    </tr>

                  <?php
                  };

                  ?>

                </tbody>
              </table>
              <!-- End Table with stripped rows -->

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