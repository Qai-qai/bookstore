-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Apr 2026 pada 11.31
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `created_at`) VALUES
(1, 'bookstore', '$2y$10$FBe7UmW/ISBAPXKkOqfa6.tH1VmHFa6qEAUo3ry.4ffUY.WZ6u/Ue', '2026-04-06 04:07:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_rekomendasi` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `harga`, `stok`, `deskripsi`, `gambar`, `id_kategori`, `created_at`, `is_rekomendasi`) VALUES
(10, 'Senja di Alaska', 'Abellstr25', 90000, 20, 'Akibat perusahaan keluarganya bangkrut, Arka menjadi sasaran ayahnya untuk bersedia menikah dengan keponakan teman bisnisnya yang bisa memberikan suntikan dana. Namun, Arka yang tidak sudi menikah dengan bocah yang baru saja lulus SMA dan bukan tipenya sama sekalilalu ia memilih mengancam adiknya untuk menggantikan dirinya. Menjadi mempelai pria pengganti bukan keinginan Alaska apalagi mempunyai istri disaat ia sudah memiliki kekasih. Lalu bagaimana kehidupan Senja menghadapi seorang Alaska yang dingin dan enggan menerimanya sebagai istri?', '1775789167_69d8646f15085.jpg', 1, '2026-04-10 02:46:07', 0),
(11, 'Yang Telah Lama Pergi', 'Tere Liye', 100000, 25, '\"KAMU sudah gila!”\r\n\r\nItulah kalimat yang terakhir kali Al Mas\'ud ingat sebelum día pingsan beberapa saat lalu.\r\nSekarang, matanya terbuka, mengerjap-ngerjap. Terang? Seberkas cahaya matahari menembus celah kecil di dinding. Sudah siang? Berapa lama dia pingsan? Beringsut hendak duduk. Mengeluh pelan, tubuhnya terasa sakit. Ada memar di lengan, juga lebam di paha, punggung.', '1775791346_69d86cf28f26d.jpg', 1, '2026-04-10 03:22:26', 0),
(12, 'Ketua Ekskul', 'Unknown Author', 90000, 25, 'Kamu pasti pernah atau hobi membaca novel. Novel adalah karangan prosa yang panjang mengandung rangkaian cerita kehidupan seseorang dengan orang di sekelilingnya dengan menonjolkan watak dan sifat pelaku. Novel merupakan sebuah narasi prosa yang diciptakan dengan panjang yang cukup dan kompleksitas tertentu. Novel adalah genre fiksi dan fiksi dapat didefinisikan sebagai seni atau kerajinan untuk merancang melalui kata-kata tertulis, representatif kehidupan manusia yang menginstruksikan atau mengalihkan keduanya. Saat ini novel sangat digandrungi oleh para remaja, apalagi kisahnya mengenai cinta-cintaan apalagi berdasarkan kisah nyata atau pengalaman penulisnya, pasti pembaca akan ikut merasakan hal yang dirasakan penulisnya.', '1775791805_69d86ebd0dfe0.jpg', 1, '2026-04-10 03:30:05', 1),
(13, 'Kamu Tidak salah', 'Jung Hyeshin', 120000, 35, 'Kita akrab dengan resusitasi jantung paru (CPR) dan kotak P3K untuk menolong korban dengan luka fisik. Namun, bagaimana dengan luka batin atau masalah mental? Itulah pertanyaan yang membuat Jung Hyeshin menuliskan buku ini. Bagi Jung Hyeshin yang memiliki tiga puluh tahun pengalaman di bidang kesehatan mental, panduan untuk menolong diri sendiri maupun orang lain dalam keadaan gawat darurat kesehatan mental jelas sekali urgensinya.', '1775792094_69d86fdeca8bd.jpg', 1, '2026-04-10 03:34:54', 0),
(14, 'Tiga Setia Gara', 'Tiga Setia Gara', 90000, 20, 'Kasih Tubi tumbuh di antara Rimbut Jambit, Ganjar Petir, Dewo Purbo, Hari Kuncuk, dan Warnah Duri yang tidak pernah benar-benar menunjukkan pada dirinya seperti apa nilai seorang perempuan yang sebetulnya. Ibunya pergi begitu Kasih selesai menyusu, meninggalkannya untuk menyusu kehidupan yang pahit rasanya. Persepsinya terbentuk oleh jalanan, oleh kepolosan seorang anak yang berusaha bertahan di situasi yang tidak selalu mengenakkan.', '1775792337_69d870d1a74a2.jpg', 1, '2026-04-10 03:38:57', 0),
(15, 'Sejauh Meja Memandang', 'Carmantyo', 85000, 25, 'Agam dan Carina, rekan kerja di sebuah bank era Orde Baru, menemukan cinta di dunia barunya yang membosankan. Keduanya menantang pahit manis asmara di tempat kerja. Kebijakan perusahaan memaksa salah satu dari mereka untuk mengundurkan diri. Ketegangan meningkat ketika tragedi ekonomi menuntut keputusan yang memilukan. Jarak tercipta antara Jakarta dan New York. Hingga akhirnya ungkapan perasaan Agam dinyatakan melalui secarik surat yang paling romantis sedunia.', '1775792831_69d872bfcafa8.jpg', 1, '2026-04-10 03:47:11', 0),
(16, 'Rumah Lebah', 'Ruwi Meita', 120000, 7, 'Mala, gadis kecil berusia enam tahun yang terobsesi dengan ensiklopedia. Dia hanya membaca buku ensiklopedia dan selalu mengurutkan buku satu sampai buku terakhir dari sisi kiri ke sisi kanan. Dia juga tertarik dengan beruang. Di rumah, Mala hanya tinggal bersama orangtuanya, tetapi dia selalu membicarakan enam orang asing yang hidup bersama di dalam rumahnya. Dia selalu takut pada Satira, bersahabat dekat dengan Wilis, berbicara dengan Tante Ana yang suka berdandan, belajar bahasa Spanyol dengan Abuela, dan si Kembar yang hanya bisa mendengar, melihat dan mencatat.Siapakah sebenarnya enam orang asing yang selalu dibicarakan Mala? Rahasia apakah yang dimiliki oleh enam orang asing tersebut?', '1775794678_69d879f613929.jpg', 1, '2026-04-10 04:17:58', 0),
(17, '2029', 'Ryu Gwang-ho', 80000, 19, 'Andai saja mahakarya George Orwell, 1984, hanyalah distopia masyarakat yang berada di bawah kontrol Big Brother belaka.Empat puluh lima tahun berselang, pada 2029, segala sesuatunya telah berbeda.Jauh lebih siap.Jauh lebih sempurna.AI, kartu vaksin, uang elektronik, identitas digital, hingga kredit sosial.Apa yang akan kau lakukan jika lima hal yang kau anggap remeh ternyata berbalik mengancammu? Ryu Kwang-ho meramalkan bahwa era modernisasi yang menawarkan kenyamanan dan keamanan malah mengekang eksistensi manusia.', '1775795019_69d87b4b9b42f.jpg', 1, '2026-04-10 04:23:39', 0),
(18, 'Ensiklopedia Lengkap Pertamaku', 'Renzo Barsotti', 150000, 21, 'Mari menjelajahi halaman ensiklopedia visual ini untuk menemukan dan memahami dunia di sekitarmu: ruang angkasa, alam, binatang, tubuh manusia, geologi, transportasi, eksplorasi, penemuan, sejarah, tanaman, teknologi, arsitektur, sains, meteorologi, makanan, dinosaurus, ekologi. Dilengkapi dengan teks sederhana dan ilustrasi mendetail yang menarik.', '1775795275_69d87c4b921fb.jpg', 2, '2026-04-10 04:27:55', 0),
(19, '1000 Kata Pertamaku - Alam', 'Jules Pottle', 120000, 27, 'Buku 1000 Kata Pertamaku - Alam adalah buku bergambar yang ditujukan untuk anak-anak usia 2-5 tahun. Buku ini berisi berbagai topik mengenai alam, mulai dari siklus kehidupan tanaman dan hewan sampai ke habitatnya, dan apa yang bisa kita lakukan.Buku ini dirancang untuk membantu anak-anak mengembangkan bahasa dan kosakata mereka. Setiap halaman buku berisi gambar yang menarik dan kata-kata yang sederhana. Anak-anak dapat belajar tentang berbagai hal di alam dengan melihat gambar dan membaca kata-kata.', '1775802194_69d89752d4a90.jpg', 2, '2026-04-10 06:23:14', 0),
(20, 'Dompet Ajaib', 'Harryka Joddy P., S.Psi, CFP, IFP', 60000, 25, 'Siapa bilang belajar keuangan itu membosankan? Siapa juga yang mengatakan bahwa belajar keuangan hanya untuk orang dewasa yang sudah berpenghasilan?Belajar keuangan bisa jadi sangat menyenangkan bagi anak-anak apabila dikemas dengan cara yang seru. Buku ini hadir untuk menjadi teman perjalanan bagi teman-teman cilik untuk belajar keuangan dengan menyenangkan. Berisi pemahaman tentang uang, asal-usul uang, bentuk uang, money mapping yang khusus dibuat untuk anak-anak, tujuan keuangan, dan banyak hal lainnya. Buku ini juga disertai dengan aktivitas yang bisa diisi oleh anak-anak terkait dengan goals mereka dalam menabung atau habit mereka dalam mengelola uang yang mereka miliki.', '1775802405_69d898259c6f1.jpg', 2, '2026-04-10 06:26:45', 0),
(21, 'Hujan dan Rian', 'Icha Latifa', 120000, 18, 'Hujan sangat deras Rian mulai cemas. Semua menjadi gelap dan susah dilihat tapi ibu segera datang dan memeluk erat. Ibu bertanya Rian tak apa? Rian ingin bermain tapii hujan di luar sana.Hujan datang bersama kegelapan. Rian ketakutan! Bagaimana Rian menemukan keberanian dan berteman dengan hujan?Buku ini mengangkat isu sosial lingkungan khususnya banjir di Indonesia sekaligus mengenalkan proses hujan dengan bahasa yang mudah dimengerti anak.', '1775802705_69d8995154906.jpg', 2, '2026-04-10 06:31:45', 0),
(22, 'Komik 10 Shahabiyah', 'Izzah Annisa', 120000, 14, 'Tidak hanya kisah para sahabat Nabi yang menggetarkan langit karena keimanannya. Para shahabiyah pun tak terbilang keindahan iman dan akhlak yang menghiasinya. Semuanya mengandung teladan yang patut diikuti oleh para muslimah di seluruh dunia. Kisah-kisah mereka harum semerbak hingga akhir zaman. Kisah yang terus diulang dan dibacakan dari generasi ke generasi.\r\n', '1775802918_69d89a26e3ca2.jpg', 2, '2026-04-10 06:35:18', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cart`
--

CREATE TABLE `cart` (
  `id_cart` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_buku` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT 1,
  `status` enum('aktif','checkout') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cart`
--

INSERT INTO `cart` (`id_cart`, `id_user`, `id_buku`, `jumlah`, `status`, `created_at`) VALUES
(53, 17, 22, 1, 'aktif', '2026-04-10 08:16:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `contact`
--

CREATE TABLE `contact` (
  `id_contact` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `pesan` text NOT NULL,
  `balasan` text DEFAULT NULL,
  `status` enum('belum_dibalas','sudah_dibalas') DEFAULT 'belum_dibalas',
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_order`
--

CREATE TABLE `detail_order` (
  `id_detail` int(11) NOT NULL,
  `id_order` int(11) DEFAULT NULL,
  `id_buku` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_order`
--

INSERT INTO `detail_order` (`id_detail`, `id_order`, `id_buku`, `jumlah`, `harga`, `subtotal`) VALUES
(22, 17, 17, 1, 80000, NULL),
(23, 18, 16, 8, 120000, NULL),
(24, 19, 18, 1, 150000, NULL),
(25, 20, 22, 3, 120000, NULL),
(26, 21, 22, 1, 120000, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Fiksi'),
(2, 'Nonfiksi'),
(3, 'Jurnal');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id_order` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `tanggal_order` datetime DEFAULT current_timestamp(),
  `total_harga` int(11) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `ongkir` int(11) DEFAULT 0,
  `status_order` enum('pending','diproses','dikirim','selesai') DEFAULT 'pending',
  `status_pembayaran` enum('belum_bayar','sudah_bayar') DEFAULT 'belum_bayar',
  `alamat_pengiriman` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id_order`, `id_user`, `tanggal_order`, `total_harga`, `metode_pembayaran`, `ongkir`, `status_order`, `status_pembayaran`, `alamat_pengiriman`) VALUES
(12, 17, '2026-04-10 07:40:26', 443000, NULL, 0, 'pending', 'sudah_bayar', 'JL. MERPATI III, Jakarta, 12320'),
(13, 17, '2026-04-10 07:46:48', 445000, NULL, 0, 'diproses', 'sudah_bayar', 'JL. MERPATI III, Jakarta, 12320'),
(14, 17, '2026-04-10 09:10:31', 105000, 'COD', 20000, '', 'belum_bayar', 'JL. MERPATI III, Jakarta, 12320'),
(15, 17, '2026-04-10 09:19:52', 95000, 'COD', 10000, '', 'belum_bayar', 'JL. MERPATI III, Jakarta, 12320'),
(16, 17, '2026-04-10 09:35:09', 273000, 'GoPay', 18000, 'dikirim', 'sudah_bayar', 'JL. MERPATI III, Jakarta, 12320'),
(17, 17, '2026-04-10 11:29:48', 90000, 'COD', 10000, '', 'belum_bayar', 'JL. MERPATI III, Jakarta, 12320'),
(18, 17, '2026-04-10 11:49:31', 978000, 'BNI', 18000, 'selesai', 'sudah_bayar', 'JL. MERPATI III, Jakarta, 12320'),
(19, 17, '2026-04-10 13:36:05', 160000, 'COD', 10000, '', 'belum_bayar', 'JL. MERPATI III, Jakarta, 12320'),
(20, 17, '2026-04-10 15:09:56', 370000, 'GoPay', 10000, 'pending', 'sudah_bayar', 'JL. MERPATI III, Jakarta, 12320'),
(21, 17, '2026-04-10 15:10:50', 130000, 'BNI', 10000, 'pending', 'sudah_bayar', 'JL. MERPATI III, Jakarta, 12320');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment`
--

CREATE TABLE `payment` (
  `id_payment` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama_pengirim` varchar(100) DEFAULT NULL,
  `id_order` int(11) DEFAULT NULL,
  `metode` enum('cod','transfer') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT current_timestamp(),
  `status` enum('pending','berhasil','gagal') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payment`
--

INSERT INTO `payment` (`id_payment`, `id_user`, `nama_pengirim`, `id_order`, `metode`, `jumlah`, `bukti`, `tanggal_bayar`, `status`) VALUES
(2, 11, 'chy', NULL, '', 3213908, '1775643768_1775616860_69d5c35c538ae.jpeg', '2026-04-08 00:00:00', 'pending'),
(3, 12, 'halimacan', NULL, '', 7045441, '1775648413_1775615927_69d5bfb7e9b1a.jpeg', '2026-04-08 00:00:00', 'pending'),
(4, 12, 'halimacan', NULL, '', 6240998, '1775649262_1775615927_69d5bfb7e9b1a.jpeg', '2026-04-08 00:00:00', 'pending'),
(5, 12, 'halimacan', NULL, '', 4505721, '1775649928_1775616860_69d5c35c538ae.jpeg', '2026-04-08 00:00:00', 'pending'),
(6, 13, 'Chelfia Meylany', NULL, '', 4175717, '1775659340_1775616860_69d5c35c538ae.jpeg', '2026-04-08 00:00:00', 'pending'),
(17, NULL, NULL, 12, '', 443719, NULL, '2026-04-10 07:40:26', 'pending'),
(18, NULL, NULL, 13, '', 445576, NULL, '2026-04-10 07:46:48', 'pending'),
(19, 17, 'Qaisya Azahra', 16, '', 273721, '1775788509_Latar Belakang.png', '2026-04-10 09:35:09', 'pending'),
(20, 17, 'Qaisya Azahra', 18, '', 978124, '1775796571_Rumah Lebah.jpg', '2026-04-10 11:49:31', 'pending'),
(21, 17, 'Qaisya Azahra', 20, '', 370522, '1775808596_Komik 10 Shahabiyah.jpg', '2026-04-10 15:09:56', 'pending'),
(22, 17, 'Qaisya Azahra', 21, '', 130753, '1775808650_2029.jpg', '2026-04-10 15:10:50', 'pending');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `nama`, `email`, `password`, `alamat`, `no_hp`, `created_at`) VALUES
(17, 'Qaisya Azahra', 'qaisyazahra38@gmail.com', '$2y$10$MsFbiCqebl6GPwo2ohapy.gXr.qdS2uuehQ8ReFdqwz3UhEYbtoXq', 'JL. MERPATI III', '085718124341', '2026-04-09 23:58:51'),
(18, 'Chelfya', 'Chelfya@gmail.com', '$2y$10$lZOjskvTW0YJKETly2EM2.hgG8LEQV8Pwyc6ldERi1mXnSk8L4vDa', 'Jalan dogol', '0825634213728', '2026-04-10 04:55:54');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id_cart`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id_contact`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `detail_order`
--
ALTER TABLE `detail_order`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_order` (`id_order`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id_payment`),
  ADD KEY `id_order` (`id_order`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `cart`
--
ALTER TABLE `cart`
  MODIFY `id_cart` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT untuk tabel `contact`
--
ALTER TABLE `contact`
  MODIFY `id_contact` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_order`
--
ALTER TABLE `detail_order`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `payment`
--
ALTER TABLE `payment`
  MODIFY `id_payment` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `contact_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_order`
--
ALTER TABLE `detail_order`
  ADD CONSTRAINT `detail_order_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_order_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
