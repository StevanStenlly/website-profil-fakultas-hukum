-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2023 at 03:04 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db-fh`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id_about` int(11) NOT NULL,
  `id_admin` int(50) NOT NULL,
  `foto_about` text NOT NULL,
  `nama_about` varchar(300) NOT NULL,
  `sejarah` text NOT NULL,
  `yt_about` text NOT NULL,
  `yt_hymne` text NOT NULL,
  `visi` text NOT NULL,
  `organisasi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id_about`, `id_admin`, `foto_about`, `nama_about`, `sejarah`, `yt_about`, `yt_hymne`, `visi`, `organisasi`) VALUES
(1, 1, 'about.png', 'Fakultas Hukum Universitas Palangka Raya', 'Program Studi Ilmu Hukum Universitas Palangka Raya pada tahun 2000 mendapat legalitas dari DIKTI DEPDIKNAS dengan Surat Keputusan No. 411/DIKTI/KEP/2000. Selanjutnya pada tahun ajaran baru tahun 2001 Program Studi Ilmu Hukum Universitas Palangka Raya mulai menerima mahasiswa baru sebanyak 314 orang mahasiswa (Angkatan Pertama). Pada tahun 2003 Program Studi Ilmu Hukum statusnya ditingkatkan menjadi Fakultas Hukum Definitif dengan SK Pendiriannya yaitu Surat Keputusan MENDIKNAS RI No. 204/O/2003 tanggal 31 Desember 2003. Atas dasar SK MENDIKNAS tersebut selanjutnya dilakukan pembenahan dan penyempurnaan kelembagaan yang ada pada Fakultas Hukum tersebut sesuai dengan SK pendiriannya. Sehingga saat ini program studi ilmu hukum merupakan satu-satunya program studi yang berada dibawah Fakultas Hukum. Program studi ilmu hukum berdasarkan Surat Keputusan No. 1262/SK/BAN-PT/Akred/S/XII/2015 pada saat ini berstatus akreditasi \"B\".', 'src=\"https://www.youtube.com/embed/4lrPo__SUx0?si=U9krmIzu49iEXlhl\" title=\"YouTube video player\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" allowfullscreen  ', 'src=\"https://www.youtube.com/embed/pikbLS4tGM8?si=scmo98dGpNkGM5F_\" title=\"YouTube video player\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" allowfullscreen', '<h5><b>Visi :\r\n</b></h5><p>Mewujudkan Program Studi terkemuka untuk menghasilkan lulusan berdaya saing tinggi dalam pengembangan hukum lokal berbasis nilai-nilai Pancasila.\r\n</p><h5><b>\r\nMisi :\r\n</b></h5><ol><li>Menyelenggarakan pendidikan hukum yang terintegrasi antara hukum nasional dengan nilai – nilai dan norma – norma hukum masyarakat lokal.</li><li>Menyelenggarakan penelitian yang hasilnya dapat dimanfaatkan untuk pengembangan hukum adat sebagai dasar pembentukan dan penegakan peraturan – peraturan daerah.\r\n</li><li>Melaksanakan pengabdian pada masyarakat melalui pendayagunaan hukum lokal dan sumber daya manusia dalam rangka meningkatkan kesejahteraan dan keadilan masyarakat.</li></ol>', 'Struktur Organisasi Fak. Hukum.png');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(50) NOT NULL,
  `foto_admin` text NOT NULL,
  `namaAdmin` varchar(300) NOT NULL,
  `password` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `foto_admin`, `namaAdmin`, `password`) VALUES
(1, 'upr1.png', 'Admin', 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `akademik`
--

CREATE TABLE `akademik` (
  `id_akademik` int(11) NOT NULL,
  `kalender` text NOT NULL,
  `akreditas` text NOT NULL,
  `link_akreditas` text NOT NULL,
  `link_jadwal` text NOT NULL,
  `siakad` text NOT NULL,
  `id_admin` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `akademik`
--

INSERT INTO `akademik` (`id_akademik`, `kalender`, `akreditas`, `link_akreditas`, `link_jadwal`, `siakad`, `id_admin`) VALUES
(1, 'upr1.png', 'upr1.png', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 'https://siakad.upr.ac.id/web/database/selector', 1);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id_contact` int(11) NOT NULL,
  `email` varchar(300) NOT NULL,
  `no_tlp` varchar(50) NOT NULL,
  `alamat` varchar(300) NOT NULL,
  `link_ig` varchar(300) NOT NULL,
  `link_yt` varchar(300) NOT NULL,
  `id_admin` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id_contact`, `email`, `no_tlp`, `alamat`, `link_ig`, `link_yt`, `id_admin`) VALUES
(1, 'tes.fh@gmail.com', '+62-222-222223', 'Jl. Yos Sudarso Raya 73111, Kalimantan Tengah', 'https://instagram.com/law_upr?igshid=NGVhN2U2NjQ0Yg==', 'https://youtube.com/@officialfhupr2439?si=4jbgxVEitunHqTD4', 1);

-- --------------------------------------------------------

--
-- Table structure for table `data_fh`
--

CREATE TABLE `data_fh` (
  `nip` varchar(50) NOT NULL,
  `gambar` text NOT NULL,
  `nama_data` varchar(300) NOT NULL,
  `kategori` varchar(300) NOT NULL,
  `link_data` text NOT NULL,
  `link_ig` varchar(300) NOT NULL,
  `id_admin` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `data_fh`
--

INSERT INTO `data_fh` (`nip`, `gambar`, `nama_data`, `kategori`, `link_data`, `link_ig`, `id_admin`) VALUES
('11111111111111111', 'upr1.png', 'Stevan', 'Tenaga Kependidikan', '', 'https://instagram.com/law_upr?igshid=NGVhN2U2NjQ0Y', 1),
('196806192001121001', 'upr1.png', 'TAHASAK SAHAY, S.H. ,M.H', 'Tenaga Pendidik', 'https://wblog.upr.ac.id/tahasaksahay', 'https://instagram.com/law_upr?igshid=NGVhN2U2NjQ0Y', 1),
('197905062003121002', 'upr1.png', 'ARIS TOTELES, S.H.', 'Tenaga Pendidik', 'http://wblog.upr.ac.id/aristoteles', 'https://instagram.com/law_upr?igshid=NGVhN2U2NjQ0Yg==', 1),
('198106202015041001', 'upr1.png', 'KRISTIAN, S.H ,M.H', 'Tenaga Pendidik', 'http://wblog.upr.ac.id/kristian', 'https://instagram.com/law_upr?igshid=NGVhN2U2NjQ0Yg==', 1),
('198411192008122001', 'upr1.png', 'Dr. THEA FARINA, S.H.', 'Tenaga Pendidik', 'http://wblog.upr.ac.id/theafarina', 'https://instagram.com/law_upr?igshid=NGVhN2U2NjQ0Yg==', 1),
('22222222222222222', 'upr1.png', 'Stenlly', 'Tenaga Kependidikan', '', 'https://instagram.com/law_upr?igshid=NGVhN2U2NjQ0Yg==', 1),
('33333333333333333', 'upr1.png', 'Sinaga', 'Tenaga Kependidikan', '', 'https://instagram.com/law_upr?igshid=NGVhN2U2NjQ0Yg==', 1),
('4444444444444444', 'upr1.png', 'Bagus', 'Tenaga Kependidikan', '', 'https://instagram.com/law_upr?igshid=NGVhN2U2NjQ0Yg==', 1);

-- --------------------------------------------------------

--
-- Table structure for table `dokumen`
--

CREATE TABLE `dokumen` (
  `id_dokumen` int(50) NOT NULL,
  `nama_dokumen` varchar(300) NOT NULL,
  `keterangan` varchar(300) NOT NULL,
  `gambar_dokumen` text NOT NULL,
  `link_dokumen` varchar(300) NOT NULL,
  `id_admin` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dokumen`
--

INSERT INTO `dokumen` (`id_dokumen`, `nama_dokumen`, `keterangan`, `gambar_dokumen`, `link_dokumen`, `id_admin`) VALUES
(1, 'SOP', 'SOP 2023', 'upr1.png', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 1),
(2, 'Panduan Akademik', 'Panduan Akademik Fakultas Hukum', 'upr1.png', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 1);

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id_galeri` int(11) NOT NULL,
  `nama_foto` varchar(300) NOT NULL,
  `foto` text NOT NULL,
  `id_admin` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id_galeri`, `nama_foto`, `foto`, `id_admin`) VALUES
(50, 'Fakultas Hukum', 'tes2.png', 1),
(51, 'Fakultas Hukum', 'fhupr.png', 1),
(52, 'Ruang Peradilan Semu', 'ruangan.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `informasi`
--

CREATE TABLE `informasi` (
  `id_informasi` int(11) NOT NULL,
  `kategori_informasi` varchar(50) NOT NULL,
  `nama_informasi` text NOT NULL,
  `keterangan_info` text NOT NULL,
  `foto_informasi` text NOT NULL,
  `tanggal` date NOT NULL,
  `link_informasi` varchar(300) NOT NULL,
  `id_admin` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `informasi`
--

INSERT INTO `informasi` (`id_informasi`, `kategori_informasi`, `nama_informasi`, `keterangan_info`, `foto_informasi`, `tanggal`, `link_informasi`, `id_admin`) VALUES
(8, 'Fakultas', 'Lorem', 'Lorem', 'upr1.png', '2023-10-16', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 1),
(9, 'Fakultas', 'Lorem', 'Lorem', 'upr1.png', '2023-10-24', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 1),
(13, 'Akademik', 'Lorem', 'Lorem', 'upr1.png', '2023-10-16', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 1),
(14, 'Akademik', 'Lorem', 'Lorem', 'upr1.png', '2023-10-03', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 1),
(15, 'Akademik', 'Lorem', 'Lorem', 'upr1.png', '2023-10-16', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 1),
(20, 'Fakultas', 'Lorem', 'Lorem', 'upr1.png', '2023-11-29', 'https://drive.google.com/drive/folders/14X4cUO6zNeK_As_zlurcdQuEZ0rEGyuw?usp=sharing', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id_about`),
  ADD UNIQUE KEY `id_admin` (`id_admin`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `akademik`
--
ALTER TABLE `akademik`
  ADD PRIMARY KEY (`id_akademik`),
  ADD UNIQUE KEY `id_admin` (`id_admin`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id_contact`),
  ADD UNIQUE KEY `id_admin` (`id_admin`);

--
-- Indexes for table `data_fh`
--
ALTER TABLE `data_fh`
  ADD PRIMARY KEY (`nip`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `dokumen`
--
ALTER TABLE `dokumen`
  ADD PRIMARY KEY (`id_dokumen`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_galeri`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `informasi`
--
ALTER TABLE `informasi`
  ADD PRIMARY KEY (`id_informasi`),
  ADD KEY `informasi_ibfk_1` (`id_admin`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id_about` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `akademik`
--
ALTER TABLE `akademik`
  MODIFY `id_akademik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id_contact` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `dokumen`
--
ALTER TABLE `dokumen`
  MODIFY `id_dokumen` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_galeri` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id_informasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `about`
--
ALTER TABLE `about`
  ADD CONSTRAINT `about_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `akademik`
--
ALTER TABLE `akademik`
  ADD CONSTRAINT `akademik_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `contact_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `data_fh`
--
ALTER TABLE `data_fh`
  ADD CONSTRAINT `data_fh_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dokumen`
--
ALTER TABLE `dokumen`
  ADD CONSTRAINT `dokumen_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `galeri`
--
ALTER TABLE `galeri`
  ADD CONSTRAINT `galeri_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `informasi`
--
ALTER TABLE `informasi`
  ADD CONSTRAINT `informasi_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
