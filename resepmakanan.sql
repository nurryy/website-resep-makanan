-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Des 2022 pada 13.07
-- Versi server: 10.4.25-MariaDB
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `resepmakanan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `is_active`) VALUES
(1, 'Makanan', 1),
(2, 'Minuman', 1),
(3, 'Cemilan', 1),
(7, 'Sayuran', 1),
(8, 'Kue', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `resep`
--

CREATE TABLE `resep` (
  `id` int(11) NOT NULL,
  `nama_resep` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `durasi` varchar(255) NOT NULL,
  `porsi` varchar(255) NOT NULL,
  `bahan_makanan` text NOT NULL,
  `langkah_memasak` text NOT NULL,
  `foto` varchar(255) NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `resep`
--

INSERT INTO `resep` (`id`, `nama_resep`, `user_id`, `kategori_id`, `deskripsi`, `durasi`, `porsi`, `bahan_makanan`, `langkah_memasak`, `foto`, `is_active`) VALUES
(1, 'Sambal Goreng Terasi', 1, 1, 'Sambal terasi ini dibuat dengan campuran bahan cabai, bawang merah, garam, dan terasi. Di sini, terasi menjadi bahan utama yang memberikan aroma dan cita rasa khas yang berbeda dengan olahan sambal lain. Tidak heran, jika banyak masyarakat senang mengonsumsi sambal terasi untuk menyantap berbagai macam hidangan menu.', ' 30 Menit', '4 porsi', '<ul><li>10 buah cabe rawit merah (atau sesuai selera)</li><li>5 buah cabe merah keriting.</li><li>5 siung bawang merah.</li><li>3 siung bawang putih.</li><li>1 buah <strong>tomat</strong> merah ukuran sedang.</li><li>1 sachet <strong>terasi</strong>.</li><li>¼ bongkah gula merah.</li><li>Garam dan penyedap masakan secukupnya.</li></ul>', '<ol><li>Masukan cabai merah besar, rawit, bawang merah, dan bawang putih ke <strong>dalam</strong> pot kecil untuk digoreng setengah matang sampai layu.&nbsp;</li><li>Setelah itu bahan-bahan <strong>di</strong> tiriskan dan siap untuk dihaluskan atau <strong>di</strong>-blender kasar.</li></ol>', 'ssambal.jpg', 1),
(11, 'Nasi Goreng Biasa Aja', 1, 1, 'Nasi goreng adalah makanan berupa nasi yang digoreng dan dicampur dalam minyak goreng, margarin atau mentega. Biasanya ditambah kecap manis, bawang merah, bawang putih, asam jawa, lada dan bahan lainnya; seperti telur, daging ayam, dan kerupuk.', '50 Menit', '4 Porsi', '<ul><li>Nasi 2 piring</li><li>bawang putih</li><li>bawang merah</li><li>minyak</li><li>telur</li><li>kecap</li></ul>', '<ol><li>tumis bumbu</li><li>masukkan telur</li><li>masukkan nasi</li><li>masukkan kecap</li></ol>', 'nasi goreng.jpg', 1),
(14, 'Sayur Lodeh', 1, 7, 'Rasa dari sayur lodeh ini tentunya sangat bervariasi, mulai dari rasa gurih, manis, pedas menjadi satu kesatuan. Sayur lodeh ini juga sangat cocok jika disantap dengan ikan asin. Rasa gurih dan pedas pada sayur lodeh sangat cocok dengan asinnya ikan asin yang renyah', '50 menit', '5 orang', '<ul><li>1 liter air</li><li>500 ml santan</li><li>2 sdm ebi, seduh air panas</li><li>1 sdm garam</li><li>1 sdm gula pasir</li><li>2 lembar daun salam</li><li>1 batang serai, memarkan</li><li>4 cm lengkuas</li><li>Minyak untuk menumis</li></ul><p><strong>Bahan untuk bumbu halus:</strong></p><ul><li>5 siung bawang merah</li><li>4 siung bawang putih</li><li>4 buah kemiri</li><li>2 cm jahe</li><li>5 buah cabai merah besar</li><li>7 buah cabai rawit merah</li></ul>', '<ol><li>Tumis bumbu halus, daun salam, serai, lengkuas dan ebi dengan minyak goreng hingga harum kemudian masukkan air dan santan.</li><li>Masak hingga mendidih, kemudian masukkan semua bahan (sayur dan bahan tambahan). Masak hingga isian matang. Koreksi rasa.</li><li>Sayur lodeh siap disajikan.</li></ol>', 'lodeh.jpeg', 1),
(15, 'Pisang Goreng Crispy', 1, 3, 'Pisang goreng crispy menjadi salah satu camilan yang banyak digemari. Tidak hanya oleh anak-anak saja, tetapi orang dewasa pun menyukai camilan manis ini. Teksturnya yang renyah dan dipadukan dengan kelembutan serta rasa manis dari pisang goreng crispy membuat camilan ini memiliki daya tarik tersendiri.', '50 Menit', '4 Porsi', '<ul><li>1/2 sisir pisang kepok yang sudah matang</li><li>80 gram tepung beras</li><li>50 gram tepung terigu</li><li>50 gram tepung maizena</li><li>35 gram mentega</li><li>1/4 sdt garam</li><li>1/4 sdt baking soda</li><li>1/2 sdt vanili</li><li>2 sdm gula pasir</li><li>250 ml air</li></ul>', '<ol><li>Siapkan bahan-bahan yang akan digunakan. Kupas kulit pisang kepok, lalu belah pisang sesuai dengan selera. Kemudian, sisihkan pisang.</li><li>Setelah itu, siapkan wadah lain. Campurkan tepung beras, tepung terigu, tepung maizena, garam, baking soda, vanili dan gula pasir. Lalu, aduk hingga rata. Jika sudah, masukkan air dengan perlahan dan aduk lagi sampai semua bahan tercampur. Pastikan tidak ada adonan yang menggumpal.</li><li>Kemudian, lelehkan mentega dan masukkan ke dalam wadah adonan. Lalu, aduk hingga tercampur rata. Setelah itu, ambil pisang kepok yang telah diiris dan celupkan ke dalam adonan. Pastikan seluruh sisi pisang telah dilumuri oleh adonan.</li><li>Lalu, panaskan minyak dengan api sedang cenderung kecil. Goreng pisang yang telah dilumuri adonan sampai setengah lalu. Jika sudah, tuang perlahan adonan 2 sdm dari atas wajan dengan jarak kurang lebih 25 cm. Aduk-aduk dan balik pisang hingga adonan menempel. Pisahkan pisang yang saling menempel.</li><li>Ulangi tuang adonan ke dalam wajan hingga 2 atau 3 kali. Lalu, masak pisang goreng sampai berubah warna menjadi kuning kecokelatan. Jika sudah, angkat dan tiriskan. Pisang goreng crispy telah siap untuk disajikan.</li></ol>', 'pisang goreng.jpeg', 1),
(16, 'Tumis Kangkung', 1, 7, 'khasiat kangkung ternyata sangat beragam, mulai dari menjaga kesehatan mata, mencegah diabetes, melawan penyakit hati (liver), dan lainnya. Untungnya, sayuran ini sangat mudah Anda temui di pasaran sehingga mudah pula untuk mengambil manfaat baiknya.', '30 Menit', '3 porsi', '<ul><li>1 ikat kangkung</li><li>2 bawang merah</li><li>1 bawang putih</li><li>2 cabai merah</li><li>3 cabai rawit</li><li>Gula garam saos tiram</li><li>Minyak untuk menumis</li></ul>', '<ol><li>Cuci bersih <strong>kangkung</strong> dengan air bersih. Tiriskan sebentar.</li><li>Panaskan minyak goreng dengan api sedang. <strong>Tumis</strong> bawang merah, bawang putih, dan cabai <strong>tumis</strong> hingga layu. ...</li><li>Masukkan <strong>kangkung</strong>, garam, gula, saus tiram dan penyedap rasa.</li><li><strong>Tumis</strong> hingga matang. ...</li><li>Sajikan selagi masih hangat.</li></ol>', 'tumis kangkung.jpe', 1),
(18, 'Sunny Side Up Egg', 1, 1, 'Mengonsumsi telur, termasuk telor ceplok, dalam jumlah yang tepat dapat meningkatkan kadar kolesterol baik atau HDL. Sebuah studi menunjukkan bahwa mengonsumsi dua butir telur setiap harinya selama 6 minggu dapat meningkatkan jumlah HDL hingga 10 persen.', '10 Menit', '1 Porsi', '<ul><li>telur ayam segar</li><li>garam</li><li>lada</li><li>minyak/margarin</li></ul>', '<ol><li>Panaskan teflon kemudian oleskan margarin di atasnya.</li><li><strong>Ceplok telur</strong> di atas teflon, <strong>masak</strong> dengan suhu api kecil.</li><li>Tunggu hingga bagian bawah <strong>telur</strong> cukup matang.</li><li>Taburkan garam dan lada bubuk di bagian atas <strong>telur</strong>.</li><li>Kembali <strong>masak</strong> hingga <strong>telur</strong> matang dengan api kecil.</li></ol>', 'telur sunny.jpg', 1),
(20, 'Jus Alpukat', 1, 2, 'Selain serat dan lemak yang baik, buah Alpukat juga terdapat kandungan kalium. Jenis mineral ini bermanfaat membantu mengendalikan tekanan darah dan mencegah terjadinya tekanan darah tinggi. Kalium juga sangat baik untuk membantu mengatur detak jantung agar tetap normal.', '20 Menit', '2 porsi', '<ul><li>1 buah alpukat</li><li>sdm gula pasir</li><li>Susu kental manis cokelat</li><li>Es batu secukupnya</li></ul>', '<ol><li>Kupas alpukat.</li><li>Haluskan semua bahan dengan blender.</li><li>Tuangkan susu kental manis cokelat sebagai hiasan di gelas sesuai selera.</li></ol>', 'jus alpukat.jpg', 1),
(21, 'Brownies Panggang', 1, 8, 'Kue brownies ini memang bermacam-macam, ada brownies dengan tekstur mirip kue yang ringan, brownies cokelat pekat, chewy brownies dan banyak lainnya.', '40 Menit', '4 Porsi', '<p>- 150 gr dark cooking chocolate (dcc)<br>- 50 gr mentega<br>- 40 ml minyak sayur<br>- 2 butir telur<br>- 150 gr gula halus<br>- 100 gr tepung terigu<br>- 35 gr cokelat bubuk<br>- topping sesuai selera</p>', '<p>1. Lelehkan dark cooking chocolate, mentega, minyak sayur dengan cara di tim.<br>2. Kocok telur dan gula halus menggunakan whisk hingga gula larut.<br>3. Masukan lelehan cokelat, aduk rata.<br>4. Tambahkan tepung terigu dan cokelat bubuk (ayak), aduk lagi hingga rata. Adonan sangat kental dan berat.<br>5. Tuang adonan ke cetakan 20x20cm yang dialasi kertas roti / baking paper.<br>6. Beri topping sesuai selera.<br>7. Panggang dalam oven yang sudah dipanaskan terlebih dahulu, dengan api 150 di rak tengah sampai matang atau gunakan 180 derajat celcius selama 30 menit, 5 menit terakhir api atas bawah.</p>', 'brownies.jpg', 1),
(22, 'Kentang goreng', 1, 3, 'Kentang goreng adalah kudapan yang sangat sering kita temui di kafe, restoran, ataupun di pinggir jalan. Kudapan ini adalah menu wajib yang ada di gerai fast food dengan rasa yang guring dan tekstur renyah.', '50 Menit', '3 porsi', '<ul><li>2 Buah kentang ukuran besar</li><li>1/2 Sendok teh kunyit bubuk</li><li>1 Sendok makan tepung terigu</li><li>2 Gelas air untuk merebus</li><li>2 Gelas air es</li><li>Garam secukupnya</li><li>Minyak untuk menggoreng secukupnya</li></ul>', '<ol><li>Kupas dan potong-potong kentang, kemudian iris dengan bentuk stik setebal 0,5 cm sampai 1 cm. Segera masukkan ke dalam air setelah kentang diiris agar tidak berubah warna.</li><li>Didihkan air rebusan, kemudian tambahkan 1/4 sendok teh kunyit bubuk agar kentang tidak terlalu pucat. Rebus kentang selama 3 atau 4 menit.</li><li>Tiriskan kentang dan segera masukkan ke dalam air es.</li><li>Campur terigu dan garam, kemudian gulingkan kentang di atasnya. Aduk hingga seluruh bagian kentang terlumuri tepung dan garam.</li><li>Panaskan minyak secukupnya, kemudian goreng kentang hingga berwarna kekuningan. Setelah itu angkat dan tiriskan minyaknya di atas kertas minyak atau kertas tisu.</li></ol>', 'kentang goreng.jpe', 1),
(23, 'Nasi Goreng Spesial', 1, 1, 'Nasi goreng merupakan makanan yang paling mudah untuk dibuat, rasanya juga enak. Kita bisa mengkreasikan bagaimana penyajian nasi goreng yang kita buat, bisa ditambakna dengan berbagai macam sayur maupun dengan telur dan lauk lainnya.', '40 Menit', '3 Porsi', '<ul><li>tepung bumbu serba guna nasi goreng</li><li>5 siung bawang putih</li><li>11 siung bawang merah</li><li>5 biji cabai rawit</li><li>3 biji telur segar</li><li>kecap</li><li>10 lembar sawi</li><li>1 buah terong</li><li>garam dan penyedap rasa secukupnya</li><li>minyak goreng / margarin secukupnya</li></ul>', '<ol><li>Goreng secara terpisang telur dan terong yang telah di potong menjadi ukuran yang lebih kecil.</li><li>haluskan bawang merah, bawang putih, dan cabai, lalu tumis sampai harum.</li><li>masukkan nasi, tepung bumbu, garam dan penyedap rasa secukupnya, kemudian aduk sampai tercampur.</li><li>setelah semua tercampur, masukkan kecap, sawi, lalu aduk sampai matang.</li><li>setalh diaduk, matikkan kompor dan tambahkan toping telur mata sapi dan terong yang sudah digoreng terpisah</li></ol>', 'nasgor.jpeg', 1),
(24, 'Martabak', 1, 8, 'Di Indonesia ada dua jenis martabak, yaitu martabak asin/telur yang terbuat dari campuran telur dan daging serta terang bulan yang biasanya diisi coklat dan keju. Berbeda dengan martabak telur, martabak manis adalah sejenis kue atau roti isi selai yang biasa dimakan di saat santai sebagai makanan ringan. Di Malaysia, martabak manis (yang dikenal dengan nama Apam Balik) sering dijadikan sebagai hidangan sarapan dengan ditemani segelas teh tarik. Martabak manis yang dikenal diIndonesia bukanlah sejenis martabak. Tetapi merupakan Kue Terang Bulan.', '50 menit', '4 porsi', '<ul><li>250 gram tepung terigu</li><li>350 ml air</li><li>1 sdm tepung tapioka</li><li>2 sdm gula pasir</li><li>½ sdt baking powder</li><li>½ sdt garam</li><li>1 sdt vanilla</li><li>1 butir telur</li><li>1 sdt baking soda</li><li>Mentega secukupnya</li><li>Gula pasir, sebagai taburan</li></ul><p>Bahan untuk topping :</p><ul><li>Kacang panggang</li><li><a href=\"http://frisianflag.com/resep-kami/resep-dengan-kental-manis/resep-martabak-manis-teflon\">Meses coklat</a></li><li>Keju parut</li><li>100 ml susu kental manis</li></ul>', '<ol><li>Campur tepung terigu, tapioka, baking powder, garam, gula, dan air aduk rata</li><li>Diamkan adonan selama 1 jam</li><li>Tambahkan telur dan baking soda aduk rata</li><li>Oles sedikit mentega pada wajan, jika sudah panas tuang adonan martabak, saat setengah matang tuang gula ke atasnya</li><li>Oles mentega secukupnya</li><li>Tambahkan topping, kacang panggang, coklat meses, dan keju parut</li></ol>', 'martabak.jpeg', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `foto`, `is_active`) VALUES
(1, 'Nuri Iman Sari', 'nurryy', 'nurryy123', NULL, 1);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `vw_resep`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `vw_resep` (
`id` int(11)
,`nama_resep` varchar(255)
,`user_id` int(11)
,`user_name` varchar(255)
,`kategori_id` int(11)
,`nama_kategori` varchar(50)
,`deskripsi` text
,`durasi` varchar(255)
,`porsi` varchar(255)
,`bahan_makanan` text
,`langkah_memasak` text
,`foto` varchar(255)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `vw_resep`
--
DROP TABLE IF EXISTS `vw_resep`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_resep`  AS SELECT `resep`.`id` AS `id`, `resep`.`nama_resep` AS `nama_resep`, `resep`.`user_id` AS `user_id`, `users`.`nama` AS `user_name`, `resep`.`kategori_id` AS `kategori_id`, `kategori`.`nama_kategori` AS `nama_kategori`, `resep`.`deskripsi` AS `deskripsi`, `resep`.`durasi` AS `durasi`, `resep`.`porsi` AS `porsi`, `resep`.`bahan_makanan` AS `bahan_makanan`, `resep`.`langkah_memasak` AS `langkah_memasak`, `resep`.`foto` AS `foto` FROM ((`resep` join `users` on(`resep`.`user_id` = `users`.`id`)) join `kategori` on(`resep`.`kategori_id` = `kategori`.`id`)) WHERE `resep`.`is_active` = 1 AND `kategori`.`is_active` = 1 AND `users`.`is_active` = 11  ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `resep`
--
ALTER TABLE `resep`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `resep`
--
ALTER TABLE `resep`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `resep`
--
ALTER TABLE `resep`
  ADD CONSTRAINT `resep_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `resep_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
