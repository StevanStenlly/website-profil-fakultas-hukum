<footer id="footer">
  <div class="footer-top">
    <div class="container">
      <div class="row">
        <?php
        $tampilkontak = mysqli_query($conn, "SELECT * FROM contact");
        ($kontak = mysqli_fetch_array($tampilkontak))
        ?>
        <div class="col-lg-7 col-md-6 footer-info">

          <div class="logo me-auto">
            <a href="index.php"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>
          </div>
          <br>
          <h4>KONTAK KAMI</h4>
          <p>
            <?php echo $kontak['alamat']; ?><br>
            <strong>Nomor Telepon: </strong><?php echo $kontak['no_tlp']; ?><br>
            <strong>Email: </strong><?php echo $kontak['email']; ?> <br>
          </p>
          <div class="social-links mt-3">
            <a href="<?php echo $kontak['link_ig']; ?>" class="instagram"><i class="bx bxl-instagram"></i></a>
            <a href="<?php echo $kontak['link_yt']; ?>" class="instagram"><i class="bx bxl-youtube"></i></a>
          </div>
        </div>

        <?php
        ?>

        <div class="col-lg-2 col-md-6 footer-links">
          <ul>
            <li><i class="bx bx-chevron-right"></i> <a href="#hero">Beranda</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#sejarah">Sejarah</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#profil">Profil</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#hymne">Hymne</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#visi-misi">Visi & Misi</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/organisasi.php">Struktur Organisasi</a></li>

            <?php
            $tampilkan = mysqli_query($conn, "SELECT * FROM data_fh");
            ($data = mysqli_fetch_array($tampilkan))
            ?>

            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/profil.php?kategori=Tenaga Pendidik"> Tenaga Pendidik </a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/profil.php?kategori=Tenaga Kependidikan"> Tenaga Kependidikan </a></li>

            <?php
            ?>

            <?php
            $tampilkanakademik = mysqli_query($conn, "SELECT * FROM akademik");
            ($data = mysqli_fetch_array($tampilkanakademik))
            ?>

            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/kalender.php">Kalender Akademik FH UPR</a></li>
          </ul>
        </div>


        <div class="col-lg-2 col-md-6 footer-links">
          <ul>
            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/jadwal.php">Jadwal Kuliah FH UPR</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="<?php echo $data['siakad']; ?>">SIAKAD</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/akreditas.php">Akreditas FH UPR</a></li>

            <?php
            ?>

            <?php
            $tampilkandokumen = mysqli_query($conn, "SELECT * FROM dokumen");
            ($data = mysqli_fetch_array($tampilkandokumen))
            ?>

            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/dokumen.php?nama_dokumen=SOP">SOP</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/dokumen.php?nama_dokumen=Panduan Akademik">Panduan Akademik</a></li>

            <?php
            ?>

            <?php
            $tampilkaninformasi = mysqli_query($conn, "SELECT * FROM informasi");
            ($data = mysqli_fetch_array($tampilkaninformasi))
            ?>

            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/informasi.php?kategori_informasi=Akademik">Informasi Akademik</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="halaman-dalam/informasi.php?kategori_informasi=Fakultas">Informasi Fakultas</a></li>

            <?php
            ?>

            <li><i class="bx bx-chevron-right"></i> <a class="nav-link scrollto" href="halaman-dalam/galeri.php">GALERI</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <div class="copyright">
      &copy; Copyright <strong><span>FAKULTAS HUKUM UPR</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/mamba-one-page-bootstrap-template-free/ -->
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </div>
</footer><!-- End Footer -->