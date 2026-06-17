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
      <h1>Kelola Tenaga Kerja</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item active">Kelola Tenaga Kerja</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <br>
              <a type="button" class="btn btn-primary" href="tambah-data.php">
                Tambah Data
              </a>
              <br>
              <!-- Table with stripped rows -->

              <table class="table datatable table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">
                <br>
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Profesi</th>
                    <th>Link Profil</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                  $ambilsemuadata = mysqli_query($conn, "SELECT * FROM data_fh");
                  $i = 1;
                  while ($data = mysqli_fetch_array($ambilsemuadata)) {
                    $gambar = $data['gambar'];
                    $nama_data = $data['nama_data'];
                    $kategori = $data['kategori'];
                    $link_data = $data['link_data'];
                    $idd = $data['nip'];

                  ?>
                    <tr>
                      <td><?= $i++; ?></td>
                      <td><img src="img/<?php echo $gambar; ?>" alt="<?php echo $gambar; ?>" height="100" width="100"></td>
                      <td><?= $nama_data; ?></td>
                      <td><?= $idd; ?></td>
                      <td><?= $kategori; ?></td>
                      <td><?= $link_data; ?></td>
                      <td>

                        <div class="d-grid d-md-flex justify-content-md-end">
                          <a class="btn btn-warning btn-sm me-md-2" href="update-data.php?nip=<?php echo $data["nip"]; ?>">Perbarui</a>
                          <input type="hidden" nama="iddataygmaudihapus" value="<?= $idd; ?>">
                          <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete<?= $idd; ?>">
                            Hapus
                          </button>
                        </div>

                      </td>
                    </tr>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="delete<?= $idd; ?>">
                      <div class="modal-dialog">
                        <div class="modal-content">

                          <!-- Modal Header -->
                          <div class="modal-header">
                            <h4 class="modal-title fs-5" id="myModal">Hapus Data</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>

                          <!-- Modal body -->
                          <form action="" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                              Apakah Anda Ingin Menghapus Data <?= $nama_data; ?>?
                              <input type="hidden" name="idd" value="<?= $idd; ?>">
                              <br>
                              <br>
                              <button type="sumbit" class="btn btn-danger" name="hapusdata">Hapus</button>
                            </div>
                          </form>

                        </div>
                      </div>
                    </div>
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