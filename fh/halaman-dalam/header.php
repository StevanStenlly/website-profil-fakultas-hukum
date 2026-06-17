<header id="header" class="d-flex align-items-center">
    <div class="container d-flex align-items-center">

      <div class="logo me-auto">
        <a href="../index.php"><img src="../assets/img/logo.png" alt="" class="img-fluid"></a>
      </div>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto" href="../index.php#hero">BERANDA</a></li>
          <li class="dropdown"><a href="#"><span>TENTANG FAKULTAS HUKUM</span> <i class="bi bi-chevron-down "></i></a>
            <ul>
              <li><a href="../index.php#sejarah">Sejarah</a></li>
              <li><a href="../index.php#profil">Profil</a></li>
              <li><a href="../index.php#hymne">Hymne</a></li>
              <li><a href="../index.php#visi-misi">Visi dan Misi</a></li>
              <li class="dropdown"><a href="#"><span>Struktur</span> <i class="bi bi-chevron-right"></i></a>
                <ul>

                  <li><a href="organisasi.php">Struktur Organisasi</a></li>

                  <?php
                    $tampilkan = mysqli_query($conn, "SELECT * FROM data_fh GROUP BY kategori DESC");
                    ($data =mysqli_fetch_array($tampilkan))
                  ?>
 
                  <li><a href="profil.php?kategori=Tenaga Pendidik"> Tenaga Pendidik </a></li>
                  <li><a href="profil.php?kategori=Tenaga Kependidikan"> Tenaga Kependidikan </a></li>
                  
                  <?php
                    ;
                  ?>

                </ul>
              </li>
            </ul>
          </li>
          <li class="dropdown"><a href="#"><span>AKADEMIK</span> <i class="bi bi-chevron-down "></i></a>
            <ul>
              <li><a href="kalender.php">Kalender Akademik FH UPR</a></li>
              <li><a href="jadwal.php">Jadwal Kuliah FH UPR</a></li>
              <li><a href="https://siakad.upr.ac.id/web/database/selector">SIAKAD</a></li>
              <li><a href="akreditas.php">Akreditas FH UPR</a></li>
            </ul>
          </li>
          <li class="dropdown"><a href="#"><span>DOKUMEN</span> <i class="bi bi-chevron-down "></i></a>
          <ul>
              <?php
                    $tampilkandokumen = mysqli_query($conn, "SELECT * FROM dokumen");
                    ($data =mysqli_fetch_array($tampilkandokumen)) 
                  ?>

                  <li><a href="dokumen.php?nama_dokumen=SOP"> SOP </a></li>
                  <li><a href="dokumen.php?nama_dokumen=Panduan Akademik"> Panduan Akademik </a></li>
                  
                  <?php
                    ;
                  ?>
            </ul>
          </li>
          <li class="dropdown"><a href="#"><span>INFORMASI</span> <i class="bi bi-chevron-down "></i></a>
            <ul>
            <?php
                    $tampilkaninformasi = mysqli_query($conn, "SELECT * FROM informasi");
                    ($data =mysqli_fetch_array($tampilkaninformasi)) 
                  ?>

                  <li><a href="informasi.php?kategori_informasi=Akademik"> Akademik </a></li>
                  <li><a href="informasi.php?kategori_informasi=Fakultas"> Fakultas </a></li>
                  
                  <?php
                    ;
                  ?>
            </ul>
          </li>
          <li><a class="nav-link scrollto" href="galeri.php">GALERI</a></li>
          <li><a class="nav-link scrollto" href="#footer">KONTAK</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->