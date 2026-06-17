<?php
session_start();

//Membuat koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "db-fh");

//Menambah informasi baru
if (isset($_POST['addnewinformasi'])) {
    $kategori_informasi = $_POST['kategori_informasi'];
    $foto_informasi = $_FILES['foto_informasi']['name'];

    $file_extension = array('png', 'jpg', 'jpeg', 'gif');
    $extension = pathinfo($foto_informasi, PATHINFO_EXTENSION);
    $size_gambar = $_FILES['foto_informasi']['size'];


    $nama_informasi = $_POST['nama_informasi'];
    $keterangan_info = $_POST['keterangan_info'];
    $link_informasi = $_POST['link_informasi'];
    $tanggal = $_POST['tanggal'];
    $id_admin = $_POST['id_admin'];

    if (!in_array($extension, $file_extension)) {
        echo "<script>alert('File Tidak Didukung!'); location = 'tambah-informasi.php'</script>";
    } else {
        if ($size_gambar < 609600) {

            move_uploaded_file($_FILES['foto_informasi']['tmp_name'], 'img/' . $foto_informasi);

            mysqli_query($conn, "INSERT into informasi (kategori_informasi, nama_informasi, keterangan_info, foto_informasi, link_informasi, tanggal, id_admin) VALUES ('$kategori_informasi', '$nama_informasi', '$keterangan_info', '$foto_informasi', '$link_informasi', '$tanggal', '$id_admin')");

            echo "<script>alert('Data Berhasil di Tambahkan'); location = 'tables-informasi.php'</script>";
        } else {
            echo "<script>alert('Ukuran Gambar Terlalu Besar!'); location = 'tambah-informasi.php'</script>";
        }
    }
}

//Menambah data baru
if (isset($_POST['addnewdata'])) {
    $gambar = $_FILES['gambar']['name'];

    $file_extension = array('png', 'jpg', 'jpeg', 'gif');
    $extension = pathinfo($gambar, PATHINFO_EXTENSION);
    $size_gambar = $_FILES['gambar']['size'];


    $nama_data = $_POST['nama_data'];
    $kategori = $_POST['kategori'];
    $link_data = $_POST['link_data'];
    $nip = $_POST['nip'];
    $id_admin = $_POST['id_admin'];

    $query = mysqli_query($conn, "SELECT nip FROM data_fh WHERE nip = '$nip'");

    if ($query->num_rows > 0) {
        echo "<script>alert('NIP sudah terdaftar');</script>";
    } else {
        if (!in_array($extension, $file_extension)) {
            echo "<script>alert('File Tidak Didukung!'); location = 'tambah-data.php'</script>";
        } else {
            if ($size_gambar < 409600) {

                move_uploaded_file($_FILES['gambar']['tmp_name'], 'img/' . $gambar);

                mysqli_query($conn, "INSERT into data_fh (gambar, nama_data, kategori, link_data, nip, id_admin) VALUES ('$gambar', '$nama_data', '$kategori', '$link_data', '$nip', '$id_admin')");

                echo "<script>alert('Data Berhasil di Tambahkan'); location = 'tables-data.php'</script>";
            } else {
                echo "<script>alert('Ukuran Gambar Terlalu Besar!'); location = 'tambah-data.php'</script>";
            }
        }
    }

    // cek nip



}

//Menambah galeri baru
if (isset($_POST['addnewgaleri'])) {
    $nama_foto = $_POST['nama_foto'];
    $foto = $_FILES['foto']['name'];

    $file_extension = array('png', 'jpg', 'jpeg', 'gif');
    $extension = pathinfo($foto, PATHINFO_EXTENSION);
    $size_gambar = $_FILES['foto']['size'];
    $id_admin = $_POST['id_admin'];

    if (!in_array($extension, $file_extension)) {
        echo "<script>alert('File Tidak Didukung!'); location = 'tambah-galeri.php'</script>";
    } else {
        if ($size_gambar < 409600) {

            move_uploaded_file($_FILES['foto']['tmp_name'], 'img/' . $foto);

            mysqli_query($conn, "INSERT into galeri (nama_foto, foto, id_admin) VALUES ('$nama_foto','$foto','$id_admin')");

            echo "<script>alert('Data Berhasil di Tambahkan'); location = 'tables-galeri.php'</script>";
        } else {
            echo "<script>alert('Ukuran Gambar Terlalu Besar!'); location = 'tables-galeri.php'</script>";
        }
    }
}


//Update Admin
$ambilsemuadataadmin = mysqli_query($conn, "SELECT * FROM admin");

$dataadmin = mysqli_fetch_array($ambilsemuadataadmin);

if (isset($_POST['updateadmin'])) {
    $idad = $_POST['idad'];
    $foto_admin = $_FILES['foto_admin']['name'];
    $path_gambar = "img/" . $dataadmin['foto_admin'];

    $namaAdmin = $_POST['namaAdmin'];
    $password = $_POST['password'];

    if (empty($foto_admin)) {

        mysqli_query($conn, "UPDATE admin SET namaAdmin='$namaAdmin', password='$password' WHERE id_admin='$idad'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'users-profile.php' </script>";
    } else {

        move_uploaded_file($_FILES['foto_admin']['tmp_name'], 'img/' . $foto_admin);

        mysqli_query($conn, "UPDATE admin SET namaAdmin='$namaAdmin', password='$password', foto_admin='$foto_admin'  WHERE id_admin='$idad'");

        echo "<script>alert('Data Berhasil  Diubah'); location = 'users-profile.php'</script>";
    }
}

//Update Data_fh
$ambilsemuadata = mysqli_query($conn, "SELECT * FROM data_fh");

$data = mysqli_fetch_array($ambilsemuadata);

if (isset($_POST['updatedata'])) {
    $idd = $_POST['idd'];
    $gambar = $_FILES['gambar']['name'];
    $path_gambar = "img/" . $data['gambar'];

    $nama_data = $_POST['nama_data'];
    $kategori = $_POST['kategori'];
    $link_data = $_POST['link_data'];
    $nip = $_POST['nip'];
    $id_admin = $_POST['id_admin'];

    if (empty($gambar)) {

        mysqli_query($conn, "UPDATE data_fh SET nama_data='$nama_data', link_data='$link_data', kategori='$kategori', nip='$nip', id_admin='$id_admin' WHERE nip='$idd'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-data.php' </script>";
    } else {

        move_uploaded_file($_FILES['gambar']['tmp_name'], 'img/' . $gambar);

        mysqli_query($conn, "UPDATE data_fh SET gambar='$gambar', nama_data='$nama_data', link_data='$link_data', kategori='$kategori', nip='$nip', id_admin='$id_admin' WHERE nip='$idd'");

        echo "<script>alert('Data Berhasil  Diubah'); location = 'tables-data.php'</script>";
    }
}

//Update Informasi
$ambilsemuainformasi = mysqli_query($conn, "SELECT * FROM informasi");

$datainformasi = mysqli_fetch_array($ambilsemuainformasi);

if (isset($_POST['updateinformasi'])) {
    $idi = $_POST['idi'];
    $foto_informasi = $_FILES['foto_informasi']['name'];
    $path_gambar = "img/" . $datainformasi['foto_informasi'];

    $nama_informasi = $_POST['nama_informasi'];
    $kategori_informasi = $_POST['kategori_informasi'];
    $tanggal = $_POST['tanggal'];
    $keterangan_info = $_POST['keterangan_info'];
    $link_informasi = $_POST['link_informasi'];
    $id_admin = $_POST['id_admin'];

    if (empty($foto_informasi)) {

        mysqli_query($conn, "UPDATE informasi SET nama_informasi='$nama_informasi', kategori_informasi='$kategori_informasi', tanggal='$tanggal', keterangan_info='$keterangan_info', link_informasi='$link_informasi', id_admin='$id_admin' WHERE id_informasi='$idi'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-informasi.php' </script>";
    } else {

        move_uploaded_file($_FILES['foto_informasi']['tmp_name'], 'img/' . $foto_informasi);

        mysqli_query($conn, "UPDATE informasi SET foto_informasi='$foto_informasi', nama_informasi='$nama_informasi', kategori_informasi='$kategori_informasi', tanggal='$tanggal', keterangan_info='$keterangan_info', link_informasi='$link_informasi', id_admin='$id_admin' WHERE id_informasi='$idi'");

        echo "<script>alert('Data Berhasil  Diubah'); location = 'tables-informasi.php'</script>";
    }
}

//Update Dokumen
$ambilsemuadokumen = mysqli_query($conn, "SELECT * FROM dokumen");

$datadokumen = mysqli_fetch_array($ambilsemuadokumen);

if (isset($_POST['updatedokumen'])) {
    $iddo = $_POST['iddo'];
    $gambar_dokumen = $_FILES['gambar_dokumen']['name'];
    $path_gambar = "img/" . $datadokumen['gambar_dokumen'];

    $keterangan = $_POST['keterangan'];
    $link_dokumen = $_POST['link_dokumen'];
    $id_admin = $_POST['id_admin'];

    if (empty($gambar_dokumen)) {

        mysqli_query($conn, "UPDATE dokumen SET keterangan='$keterangan', link_dokumen='$link_dokumen', id_admin='$id_admin' WHERE id_dokumen='$iddo'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-dokumen.php' </script>";
    } else {

        move_uploaded_file($_FILES['gambar_dokumen']['tmp_name'], 'img/' . $gambar_dokumen);

        mysqli_query($conn, "UPDATE dokumen SET gambar_dokumen='$gambar_dokumen', keterangan='$keterangan', link_dokumen='$link_dokumen', id_admin='$id_admin' WHERE id_dokumen='$iddo'");

        echo "<script>alert('Data Berhasil  Diubah'); location = 'tables-dokumen.php'</script>";
    }
}

//Update Galeri
$ambilsemuadatagaleri = mysqli_query($conn, "SELECT * FROM galeri");

$datagaleri = mysqli_fetch_array($ambilsemuadatagaleri);

if (isset($_POST['updategaleri'])) {
    $idg = $_POST['idg'];
    $nama_foto = $_POST['nama_foto'];

    $foto = $_FILES['foto']['name'];
    $path_gambar = "img/" . $datagaleri['foto'];
    $id_admin = $_POST['id_admin'];

    if (empty($foto)) {

        mysqli_query($conn, "UPDATE galeri SET nama_foto='$nama_foto', id_admin='$id_admin' WHERE id_galeri='$idg'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-galeri.php' </script>";
    } else {

        move_uploaded_file($_FILES['foto']['tmp_name'], 'img/' . $foto);

        mysqli_query($conn, "UPDATE galeri SET nama_foto='$nama_foto', foto='$foto', id_admin='$id_admin' WHERE id_galeri='$idg'");

        echo "<script>alert('Data Berhasil  Diubah'); location = 'tables-galeri.php'</script>";
    }
}

//Update About
$ambilsemuadataabout = mysqli_query($conn, "SELECT * FROM about");

$dataabout = mysqli_fetch_array($ambilsemuadataabout);

if (isset($_POST['updateabout'])) {
    $ida = $_POST['ida'];

    $foto_about = $_FILES['foto_about']['name'];
    $path_gambar = "img/" . $dataabout['foto_about'];

    $organisasi = $_FILES['organisasi']['name'];
    $path_organisasi = "img/" . $dataabout['organisasi'];

    $nama_about = $_POST['nama_about'];
    $sejarah = $_POST['sejarah'];
    $visi = $_POST['visi'];
    $yt_hymne = $_POST['yt_hymne'];
    $yt_about = $_POST['yt_about'];
    $id_admin = $_POST['id_admin'];

    if (empty($foto_about)) {

        mysqli_query($conn, "UPDATE about SET nama_about='$nama_about', sejarah='$sejarah', visi='$visi', yt_hymne='$yt_hymne', yt_about='$yt_about', id_admin='$id_admin' WHERE id_about='$ida'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-about.php' </script>";
    } else {

        move_uploaded_file($_FILES['foto_about']['tmp_name'], 'img/' . $foto_about);

        mysqli_query($conn, "UPDATE about SET foto_about='$foto_about', nama_about='$nama_about', sejarah='$sejarah', visi='$visi', yt_hymne='$yt_hymne', yt_about='$yt_about', id_admin='$id_admin' WHERE id_about='$ida'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-about.php'</script>";
    }

    if (empty($organisasi)) {

        mysqli_query($conn, "UPDATE about SET nama_about='$nama_about', sejarah='$sejarah', visi='$visi', yt_hymne='$yt_hymne', yt_about='$yt_about', id_admin='$id_admin' WHERE id_about='$ida'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-about.php' </script>";
    } else {

        move_uploaded_file($_FILES['organisasi']['tmp_name'], 'img/' . $organisasi);

        mysqli_query($conn, "UPDATE about SET organisasi='$organisasi', nama_about='$nama_about', sejarah='$sejarah', visi='$visi', yt_hymne='$yt_hymne', yt_about='$yt_about', id_admin='$id_admin' WHERE id_about='$ida'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-about.php'</script>";
    }
}

//Update Akademik
$ambilsemuadataakademik = mysqli_query($conn, "SELECT * FROM akademik");

$dataakademik = mysqli_fetch_array($ambilsemuadataakademik);

if (isset($_POST['updateakademik'])) {
    $idak = $_POST['idak'];

    $kalender = $_FILES['kalender']['name'];
    $path_gambar = "img/" . $dataakademik['kalender'];

    $akreditas = $_FILES['akreditas']['name'];
    $path_akreditas = "img/" . $dataakademik['akreditas'];

    $link_akreditas = $_POST['link_akreditas'];
    $link_jadwal = $_POST['link_jadwal'];
    $siakad = $_POST['siakad'];
    $id_admin = $_POST['id_admin'];

    if (empty($kalender)) {

        mysqli_query($conn, "UPDATE akademik SET link_akreditas='$link_akreditas', link_jadwal='$link_jadwal', siakad='$siakad', id_admin='$id_admin' WHERE id_akademik='$idak'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-akademik.php' </script>";
    } else {

        move_uploaded_file($_FILES['kalender']['tmp_name'], 'img/' . $kalender);

        mysqli_query($conn, "UPDATE akademik SET kalender='$kalender', link_akreditas='$link_akreditas', link_jadwal='$link_jadwal', siakad='$siakad', id_admin='$id_admin' WHERE id_akademik='$idak'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-akademik.php'</script>";
    }

    if (empty($akreditas)) {

        mysqli_query($conn, "UPDATE akademik SET link_akreditas='$link_akreditas', link_jadwal='$link_jadwal', siakad='$siakad', id_admin='$id_admin' WHERE id_akademik='$idak'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-akademik.php' </script>";
    } else {

        move_uploaded_file($_FILES['akreditas']['tmp_name'], 'img/' . $akreditas);

        mysqli_query($conn, "UPDATE akademik SET akreditas='$akreditas', link_akreditas='$link_akreditas', link_jadwal='$link_jadwal', siakad='$siakad', id_admin='$id_admin' WHERE id_akademik='$idak'");

        echo "<script>alert('Data Berhasil Diubah'); location = 'tables-akademik.php'</script>";
    }
}

//Update Contact
if (isset($_POST['updatecontact'])) {
    $idc = $_POST['idc'];
    $link_ig = $_POST['link_ig'];
    $link_yt = $_POST['link_yt'];
    $email = $_POST['email'];
    $no_tlp = $_POST['no_tlp'];
    $alamat = $_POST['alamat'];
    $id_admin = $_POST['id_admin'];

    $update = mysqli_query($conn, "UPDATE contact SET link_ig ='$link_ig', link_yt ='$link_yt', email='$email', no_tlp='$no_tlp', alamat='$alamat', id_admin='$id_admin' WHERE id_contact='$idc'");
    if ($update) {
        header('location:tables-contact.php');
    } else {
        echo 'Gagal';
        header('location:tables-contact.php');
    }
}


//Delete Data_fh
if (isset($_POST['hapusdata'])) {
    $idd = $_POST['idd'];

    $hapus = mysqli_query($conn, "DELETE FROM data_fh where nip='$idd'");
    if ($hapus) {
        header('location:tables-data.php');
    } else {
        echo 'Gagal';
        header('location:tables-data.php');
    }
}

//Delete Informasi
if (isset($_POST['hapusinformasi'])) {
    $idi = $_POST['idi'];

    $hapus = mysqli_query($conn, "DELETE FROM informasi where id_informasi='$idi'");
    if ($hapus) {
        header('location:tables-informasi.php');
    } else {
        echo 'Gagal';
        header('location:tables-informasi.php');
    }
}

//Delete Galeri
if (isset($_POST['hapusgaleri'])) {
    $idg = $_POST['idg'];

    $hapus = mysqli_query($conn, "DELETE FROM galeri where id_galeri='$idg'");
    if ($hapus) {
        header('location:tables-galeri.php');
    } else {
        echo 'Gagal';
        header('location:tables-galeri.php');
    }
}
