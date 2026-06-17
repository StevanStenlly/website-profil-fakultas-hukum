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
          <li class="breadcrumb-item active">Kelola Informasi</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <br>
              <a type="button" class="btn btn-primary" href="tambah-informasi.php">
                Tambah Data
              </a>
              <br>
              <!-- Table with stripped rows -->
           
              <table class="table datatable table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">
              <br> 
              <thead>
                  <tr>
                    <th >#</th>
                    <th >Kategori Informasi</th>
                    <th >Gambar Informasi</th>
                    <th >Judul Informasi</th>
                    <th >Keterangan Informasi</th>
                    <th >Link Informasi</th>
                    <th >Tanggal</th>
                    <th >Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                  $ambilsemuainformasi = mysqli_query($conn,"SELECT * FROM informasi");
                  $i = 1;
                  while($data=mysqli_fetch_array($ambilsemuainformasi)){                                                
                      $kategori_informasi = $data['kategori_informasi'];
                      $foto_informasi = $data['foto_informasi'];
                      $nama_informasi = $data['nama_informasi'];
                      $keterangan_info = $data['keterangan_info'];
                      $link_informasi = $data['link_informasi'];
                      $tanggal = $data['tanggal'];
                      $idi = $data['id_informasi'];

                  ?>
                  <tr>
                      <td><?=$i++;?></td>
                      <td><?=$kategori_informasi;?></td>
                      <td><img src="img/<?php echo $foto_informasi;?>" alt="<?php echo $foto_informasi; ?>" height="100"width="100"></td>
                      <td><?=$nama_informasi;?></td>
                      <td><?=$keterangan_info;?></td>
                      <td><?=$link_informasi;?></td>
                      <td><?=$tanggal;?></td>
                      <td>

                      <div class="d-grid d-md-flex justify-content-md-end">
                      <a class="btn btn-warning btn-sm me-md-2" href="update-informasi.php?id_informasi=<?php echo $data["id_informasi"]; ?>">Perbarui</a>
                      <input type="hidden" nama="idinformasiygmaudihapus" value="<?=$idi;?>">
                      <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete<?=$idi;?>">
                          Hapus
                      </button>
                      </div>

                      </td>
                  </tr>                  

                    <!-- Delete Modal -->
                      <div class="modal fade" id="delete<?=$idi;?>">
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
                            Apakah Anda Ingin Menghapus Data <?=$nama_informasi;?>?
                            <input type="hidden" name="idi" value="<?=$idi;?>">
                            <br>
                            <br>
                            <button type="sumbit" class="btn btn-danger" name="hapusinformasi">Hapus</button>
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