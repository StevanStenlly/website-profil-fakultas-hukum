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
      <h1>Kelola Akademik</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item active">Kelola Akademik</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
            <div class="table-responsive">


              <!-- Table with stripped rows -->
              
              <table class="table datatable table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th >#</th>
                    <th>Kalender</th>
                    <th>Akreditas</th>
                    <th>Link Akreditas</th>
                    <th>Link Jadwal</th>
                    <th>Link SIAKAD</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                  $ambilsemuadataakademik = mysqli_query($conn,"SELECT * FROM akademik");
                  $i = 1;
                  while($data=mysqli_fetch_array($ambilsemuadataakademik)){                                                
                      $kalender = $data['kalender'];
                      $akreditas = $data['akreditas'];
                      $link_akreditas = $data['link_akreditas'];
                      $link_jadwal = $data['link_jadwal'];
                      $siakad = $data['siakad'];
                      $idak = $data['id_akademik'];

                  ?>

                  <tr>
                    <td><?=$i++;?></td>
                    <td><img src="img/<?php echo $kalender;?>" alt="<?php echo $kalender; ?>" height="70"width="100"></td>
                    <td><img src="img/<?php echo $akreditas;?>" alt="<?php echo $akreditas; ?>" height="70"width="100"></td>
                    <td><?=$link_akreditas;?></td>
                    <td><?=$link_jadwal;?></td>
                    <td><?=$siakad;?></td>
                    <td>

                    <div class="d-grid d-md-flex justify-content-md-end">
                    <a class="btn btn-warning btn-sm me-md-2" href="update-akademik.php?id_akademik=<?php echo $data["id_akademik"]; ?>">Perbarui</a>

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