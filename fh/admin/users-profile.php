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

  <?php
    $tampiladmin= mysqli_query($conn, "SELECT * FROM admin");
    while ($data =mysqli_fetch_array($tampiladmin)):
  ?>

    <div class="pagetitle">
      <h1>Profil Admin</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item">Profil Admin</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
    

      <div class="row">
        <div class="col-xl-4">

          <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
            
              <img src="img/<?php echo $data['foto_admin']; ?>" alt="<?php echo $data['foto_admin'];?>" class="rounded-circle">
              <h2><?php echo $data['namaAdmin']; ?></h2>
              <h3>Admin Fakultas Hukum</h3>
            
            </div>
          </div>

        </div>

        <div class="col-xl-8">

          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered">

                <li class="nav-item">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Profil</button>
                </li>

                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profil</button>
                </li>

              </ul>
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <h5 class="card-title">Profil Detail</h5>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label ">Nama</div>
                    <div class="col-lg-9 col-md-8"><?php echo $data['namaAdmin']; ?></div>
                  </div>

                </div>

                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
                  
                <?php
                    $ambilsemuadataadmin = mysqli_query($conn,"SELECT * FROM admin");
                    while($data=mysqli_fetch_array($ambilsemuadataadmin)){                                                
                        $namaAdmin = $data['namaAdmin'];
                        $password = $data['password'];
                        $foto_admin = $data['foto_admin'];
                        $idad = $data['id_admin'];

                    ?>

                  <!-- Profile Edit Form -->
                  <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row mb-3">
                      <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Foto Profil</label>
                      <div class="col-md-8 col-lg-9">
                        <input type="file" name="foto_admin" value="<?=$foto_admin;?>" class="form-control-file">
                        <br>
                        <small id="fileHelpId" class="form-text text-muted">Upload file image (jpg,jpeg,png)</small>
                        <br>
                        <img src="img/<?php echo $foto_admin;?>" alt="<?php echo $foto_admin; ?>" height="100"width="100">
                        
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Nama</label>
                      <div class="col-md-8 col-lg-9">
                        <input type="text" name="namaAdmin" value="<?=$namaAdmin;?>" placeholder="Nama" class="form-control">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="Password" class="col-md-4 col-lg-3 col-form-label">Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input type="text" name="password" value="<?=$password;?>" placeholder="Password" class="form-control">
                      </div>
                    </div>

                    <div class="text-center">
                      <input type="hidden" name="idad" value="<?=$idad;?>">
                      <button type="sumbit" class="btn btn-primary" name="updateadmin">Perbarui</button>
                    </div>

                  </form><!-- End Profile Edit Form -->
                  
                  <?php
                     };

                    ?>
                </div>

              </div><!-- End Bordered Tabs -->

            </div>
          </div>

        </div>
      </div>
      
    </section>

    <?php
  endwhile;
  ?>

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