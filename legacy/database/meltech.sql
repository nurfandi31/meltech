-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Sep 2023 pada 06.39
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `meltech`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kat` int(11) NOT NULL,
  `nama` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kat`, `nama`) VALUES
(1, 'Desain'),
(2, 'Pelaksanaan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konten`
--

CREATE TABLE `konten` (
  `id_konten` int(11) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `gambar` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `konten`
--

INSERT INTO `konten` (`id_konten`, `judul`, `gambar`, `deskripsi`) VALUES
(29, 'Hotel1', '1695193109-Screenshot (119).png', 'HOTEL SWISS BEL BANDARA KULONPROGO'),
(30, 'Hotel 2', '1695193143-Screenshot (120).png', 'HOTEL AMARANTA PRAMBANAN'),
(31, 'Hotel 3', '1695193204-Screenshot (122).png', 'UNIVERSITAS NEGERI YOGYAKARTA KAMPUS GUNUNG KIDUL'),
(32, 'hotel 4', '1695193234-Screenshot (123).png', 'AKULTAS ILMU AGAMA ISLAM UNIVERSITAS ISLAM INDONESIA'),
(33, 'Gedung', '1695193260-Screenshot (124).png', 'GEDUNG FAKULTAS HUKUM UNIVERSITAS ISLAM INDONESIA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `portofolio`
--

CREATE TABLE `portofolio` (
  `id_portofolio` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `id_kat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `portofolio`
--

INSERT INTO `portofolio` (`id_portofolio`, `deskripsi`, `id_kat`) VALUES
(14, 'Gedung Kuliah FTI UII', 1),
(15, 'Gedung Perpustakaan UII', 1),
(16, 'Gedung Fakultas Hukum UII (Jl. taman Siswa)', 1),
(17, 'Gedung Lab Kedokteran UII', 1),
(18, 'Pertamina Tower FEB UGM', 1),
(19, 'Gedung Kuliah FK UGM', 1),
(20, 'Gedung Pascasarjana F MIPA UGM', 1),
(21, 'Gedung Kuliah Filsafat UGM', 1),
(22, 'Gedung Kuliah dan Lab FK UNS', 1),
(23, 'Gedung kuliah dan lab Anatomi Unwahas Semarang', 1),
(24, 'Gedung Politeknik Negeri Indramayu (Poindra)', 1),
(25, 'Gedung Politeknik Kesehatan Mataram (POTEKES)', 1),
(26, 'RSA UGM tahap III', 1),
(27, 'RSUD. DR. Wahidin Mojokerto', 1),
(28, 'RSUD. Kota Yogyakarta (Ranap VIP dan klas III)', 1),
(29, 'RSUD. Tidar Magelang (IGD, Ranap VIP)', 1),
(30, 'RSJ. Soeroyo Magelang', 1),
(31, 'RSJ. Ghrasia Yogyakarta', 1),
(32, 'RS. Hidayatullah Yogyakarta', 1),
(33, 'RS. Mulia Hati Wonogiri', 1),
(34, 'RS. Harapan Ibu Purbalinga', 1),
(35, 'RS. Carmon Medika Purbalingga', 1),
(36, 'RSI. Klaten', 1),
(37, 'RS. Gladiol Magelang', 1),
(38, 'GEDUNG PERPUSTAKAAN UII', 2),
(39, 'GEDUNG LAB KEDOKTERAN UII', 2),
(40, 'GEDUNG FAKULTAS MIPA UII', 2),
(41, ' ISALAMIC CENTER /MASJID UAD', 2),
(42, ' GEDUNG KULIAH PAUD KAMPUS 4', 2),
(43, 'GEDUNG LAB DAN RUANG DOSEN KAMPUS 3 UAD', 2),
(44, 'HATCHERY JANUPUTRO', 2),
(45, 'BREADING 1,2,3 JANUPUTRO', 2),
(46, 'PASAR RAYA JANUPUTRO KLATEN', 2),
(47, 'PASAR RAYA JANUPUTRO SLEMAN', 2),
(48, 'POWER HOUSE TM-TR MIPA UII', 2),
(49, 'HYDRANT & SPRINKLE HOTEL ZODIAK', 2),
(50, 'HYDRANT & SPRINKLE HOTEL THE CUBE', 2),
(51, 'HOTEL ARRAYAN', 2),
(52, 'HOTEL GRAND ROHAN JOGJA', 2),
(53, 'HOTEL AMARANTA PRAMBANAN', 2),
(54, 'HOTEL SWISS BELL BANDARA KULONPROGO', 2),
(55, 'FAKULTAS HUKUM UII', 2),
(56, 'FAKULTAS ILMU AGAMA ISLAM UII', 2),
(57, 'KAMPUS UNY GUNUNG KIDUL', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `gambar` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `judul`, `gambar`, `deskripsi`) VALUES
(15, 'Daikin', '1695191832-daikin.png', 'Schneider, ABB (Peralatan Distribusi Listrik/MCB,MCCB,ACB)'),
(16, 'Pralon', '1695191870-pralon.png', ' Pipa PVC Pralon, Rucika (Conduit, Pipa AW, D, HDPE)'),
(17, 'Rifeng', '1695191911-rifeng.png', 'Air Conditioning “Daikin, Gree”'),
(18, 'cctv', '1695191948-pipa.png', 'CCTV “Vivotek, HIKVISION”'),
(19, 'HixVision', '1695192002-cctv.png', 'Telepon/ PABX Panasonic, Transtel, Sangoma, Ericsson LG'),
(20, 'Protector', '1695192045-protector.png', 'Fire Proctection Protrctor (alarm,Perlengkapan Hydrant, APAR)'),
(21, 'Rheem', '1695192072-pabx.png', 'Water Heater “Rheem”');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_perusahaan`
--

CREATE TABLE `profil_perusahaan` (
  `id_profil` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `gambar` varchar(225) NOT NULL,
  `email` varchar(80) NOT NULL,
  `web` varchar(225) NOT NULL,
  `akte_pendirian` varchar(50) NOT NULL,
  `badan_usaha` varchar(100) NOT NULL,
  `surat_keterangan` varchar(100) NOT NULL,
  `nomor_induk` varchar(100) NOT NULL,
  `ijin_usaha_jasa_kontruksi` varchar(100) NOT NULL,
  `ijin_usaha_perdagangan` varchar(100) NOT NULL,
  `tanda_daftar` varchar(100) NOT NULL,
  `bank` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `profil_perusahaan`
--

INSERT INTO `profil_perusahaan` (`id_profil`, `nama`, `alamat`, `telepon`, `gambar`, `email`, `web`, `akte_pendirian`, `badan_usaha`, `surat_keterangan`, `nomor_induk`, `ijin_usaha_jasa_kontruksi`, `ijin_usaha_perdagangan`, `tanda_daftar`, `bank`) VALUES
(1, 'CV.Meltech solusindo', 'JL.Pasir Luhur, Mendiro Rt 04,Rw 26 Sukoharjo, Ngaglik, Sleman, Yogyakarta', '0274-2860-071', '', 'meltechsolusindo@gmail.com', 'www:Meltechsolusindo@gmail.com', 'Yuli Iswadi,SH', '31.682.547.0.542.000', 'PEM-0001416ER/WPJ.23/KP.0103/2013', '9120001110923. Tanggal 02 jaanuari 2019', 'KBLI 42212, 42213 Tanggal 02 Januari 2019', 'KBLI 47793, 47726 Tanggal 02 Januari 2019', '120234703913', 'Mandiri, Kantor cabang Pembantu UII No. rek. 137-00-1104465-4 Atas Nama : CV.Meltech Solusindo');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`) VALUES
(40, 'Admin Meltech', 'admin', '12345');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kat`);

--
-- Indeks untuk tabel `konten`
--
ALTER TABLE `konten`
  ADD PRIMARY KEY (`id_konten`);

--
-- Indeks untuk tabel `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id_portofolio`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `profil_perusahaan`
--
ALTER TABLE `profil_perusahaan`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `konten`
--
ALTER TABLE `konten`
  MODIFY `id_konten` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT untuk tabel `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id_portofolio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `profil_perusahaan`
--
ALTER TABLE `profil_perusahaan`
  MODIFY `id_profil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
