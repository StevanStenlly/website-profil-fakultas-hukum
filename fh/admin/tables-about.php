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
      <h1>Kelola Tentang FH</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item active">Kelola Tentang FH</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">


              <!-- Table with stripped rows -->

              <table class="table datatable table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Gambar Beranda</th>
                    <th>Struktur Organisasi</th>
                    <th>Nama</th>
                    <th>Sejarah</th>
                    <th>Visi & Misi</th>
                    <th>Yt Hymne</th>
                    <th>Yt Profil</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                  $ambilsemuadataabout = mysqli_query($conn, "SELECT * FROM about");
                  $i = 1;
                  while ($data = mysqli_fetch_array($ambilsemuadataabout)) {
                    $foto_about = $data['foto_about'];
                    $organisasi = $data['organisasi'];
                    $nama_about = $data['nama_about'];
                    $sejarah = $data['sejarah'];
                    $visi = $data['visi'];
                    $yt_about = $data['yt_about'];
                    $yt_hymne = $data['yt_hymne'];
                    $ida = $data['id_about'];

                  ?>

                    <tr>
                      <td><?= $i++; ?></td>
                      <td><img src="img/<?php echo $foto_about; ?>" alt="<?php echo $foto_about; ?>" height="70" width="100"></td>
                      <td><img src="img/<?php echo $organisasi; ?>" alt="<?php echo $organisasi; ?>" height="70" width="100"></td>
                      <td><?= $nama_about; ?></td>
                      <td><?= $sejarah; ?></td>
                      <td><?= $visi; ?></td>
                      <td> <iframe <?= $yt_hymne; ?> height="200" width="150"> </iframe> </td>
                      <td> <iframe <?= $yt_about; ?> height="200" width="150"> </iframe> </td>

                      <td>

                        <div class="d-grid d-md-flex justify-content-md-end">
                          <a class="btn btn-warning btn-sm me-md-2" href="update-about.php?id_about=<?php echo $data["id_about"]; ?>">Perbarui</a>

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