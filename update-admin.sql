-- Hanya untuk database versi sebelumnya (akun lama tetap ada)
USE `akseskarir`;
ALTER TABLE `users` ADD `role` varchar(10) NOT NULL DEFAULT 'user' AFTER `ragam_disabilitas`;

CREATE TABLE `lowongan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `posisi` varchar(255) NOT NULL,
  `perusahaan` varchar(255) NOT NULL,
  `kota` varchar(255) NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `tags` varchar(255) NOT NULL,
  `kualifikasi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `alumni` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nama` varchar(255) NOT NULL,
  `posisi` varchar(255) NOT NULL,
  `perusahaan` varchar(255) NOT NULL,
  `prodi` varchar(255) NOT NULL,
  `angkatan` varchar(255) NOT NULL,
  `kisah` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tips` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `judul` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `isi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `lowongan` (posisi,perusahaan,kota,jenis,tags,kualifikasi) VALUES
('Quality Assurance Intern', 'PT Inovasi Mandiri', 'Malang', 'magang', 'Remote, Menarik', ''),
('Front-End Developer', 'PT Teknologi Setara', 'Surabaya', 'pekerjaan', 'Akses Screen-Reader, Menarik', ''),
('UI/UX Designer Intern', 'PT Aksara Digital', 'Bandung', 'magang', 'Remote, Menarik', ''),
('Desainer Grafis', 'PT Kreasi Inklusif', 'Jakarta', 'pekerjaan', 'Ramah Tunarungu, Menarik', 'Pria/Wanita usia 20-30 tahun\nMemiliki ketertarikan di bidang desain\nBersedia bekerja di tanggal merah\nPenempatan kerja di Jakarta');

INSERT INTO `alumni` (nama,posisi,perusahaan,prodi,angkatan,kisah) VALUES
('Salsa Nur Aini', 'UI/UX Designer', 'PT Aksara Digital', 'Teknologi Informasi', '2019', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer auctor mattis diam eu tempor. Sed a odio interdum, facilisis nunc sed, feugiat augue. Suspendisse orci dui, porta et egestas in, euismod nec mi. Donec at odio efficitur nunc tincidunt convallis. Sed fringilla magna vel mollis pellentesque. Suspendisse at risus auctor, posuere turpis eget, vestibulum ex. Morbi auctor pulvinar dolor.\n\nProin leo justo, tempor ut vehicula eu, egestas eu arcu. In semper scelerisque augue non iaculis. Vivamus bibendum est ac quam consequat elementum consequat non sem. Nam hendrerit elementum libero in dictum. Cras dictum tortor sodales aliquam faucibus. Sed rutrum, sem vel lacinia venenatis, lacus justo suscipit turpis, in vestibulum dui felis at nulla.'),
('Bagas Pratama', 'Data Analyst', 'PT Data Inklusif', 'Sistem Informasi', '2017', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer auctor mattis diam eu tempor. Sed a odio interdum, facilisis nunc sed, feugiat augue. Suspendisse orci dui, porta et egestas in, euismod nec mi. Donec at odio efficitur nunc tincidunt convallis. Sed fringilla magna vel mollis pellentesque. Suspendisse at risus auctor, posuere turpis eget, vestibulum ex. Morbi auctor pulvinar dolor.\n\nProin leo justo, tempor ut vehicula eu, egestas eu arcu. In semper scelerisque augue non iaculis. Vivamus bibendum est ac quam consequat elementum consequat non sem. Nam hendrerit elementum libero in dictum. Cras dictum tortor sodales aliquam faucibus. Sed rutrum, sem vel lacinia venenatis, lacus justo suscipit turpis, in vestibulum dui felis at nulla.'),
('Rina Maharani', 'Frontend Developer', 'PT Teknologi Setara', 'Teknik Informatika', '2018', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer auctor mattis diam eu tempor. Sed a odio interdum, facilisis nunc sed, feugiat augue. Suspendisse orci dui, porta et egestas in, euismod nec mi. Donec at odio efficitur nunc tincidunt convallis. Sed fringilla magna vel mollis pellentesque. Suspendisse at risus auctor, posuere turpis eget, vestibulum ex. Morbi auctor pulvinar dolor.\n\nProin leo justo, tempor ut vehicula eu, egestas eu arcu. In semper scelerisque augue non iaculis. Vivamus bibendum est ac quam consequat elementum consequat non sem. Nam hendrerit elementum libero in dictum. Cras dictum tortor sodales aliquam faucibus. Sed rutrum, sem vel lacinia venenatis, lacus justo suscipit turpis, in vestibulum dui felis at nulla.');

INSERT INTO `tips` (judul,kategori,deskripsi,isi) VALUES
('Hak Pekerja Penyandang Disabilitas', 'hak-kerja', 'Kenali hak akomodasi yang layak di tempat kerja.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer auctor mattis diam eu tempor. Sed a odio interdum, facilisis nunc sed, feugiat augue. Suspendisse orci dui, porta et egestas in, euismod nec mi. Donec at odio efficitur nunc tincidunt convallis. Sed fringilla magna vel mollis pellentesque. Suspendisse at risus auctor, posuere turpis eget, vestibulum ex. Morbi auctor pulvinar dolor.\n\nProin leo justo, tempor ut vehicula eu, egestas eu arcu. In semper scelerisque augue non iaculis. Vivamus bibendum est ac quam consequat elementum consequat non sem. Nam hendrerit elementum libero in dictum. Cras dictum tortor sodales aliquam faucibus. Sed rutrum, sem vel lacinia venenatis, lacus justo suscipit turpis, in vestibulum dui felis at nulla.'),
('CV Rapi dalam 1 Halaman', 'cv', 'Susun CV ringkas yang mudah dibaca perekrut.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer auctor mattis diam eu tempor. Sed a odio interdum, facilisis nunc sed, feugiat augue. Suspendisse orci dui, porta et egestas in, euismod nec mi. Donec at odio efficitur nunc tincidunt convallis. Sed fringilla magna vel mollis pellentesque. Suspendisse at risus auctor, posuere turpis eget, vestibulum ex. Morbi auctor pulvinar dolor.\n\nProin leo justo, tempor ut vehicula eu, egestas eu arcu. In semper scelerisque augue non iaculis. Vivamus bibendum est ac quam consequat elementum consequat non sem. Nam hendrerit elementum libero in dictum. Cras dictum tortor sodales aliquam faucibus. Sed rutrum, sem vel lacinia venenatis, lacus justo suscipit turpis, in vestibulum dui felis at nulla.'),
('Tips Wawancara Mudah', 'wawancara', 'Persiapan menjawab pertanyaan umum saat wawancara kerja.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer auctor mattis diam eu tempor. Sed a odio interdum, facilisis nunc sed, feugiat augue. Suspendisse orci dui, porta et egestas in, euismod nec mi. Donec at odio efficitur nunc tincidunt convallis. Sed fringilla magna vel mollis pellentesque. Suspendisse at risus auctor, posuere turpis eget, vestibulum ex. Morbi auctor pulvinar dolor.\n\nProin leo justo, tempor ut vehicula eu, egestas eu arcu. In semper scelerisque augue non iaculis. Vivamus bibendum est ac quam consequat elementum consequat non sem. Nam hendrerit elementum libero in dictum. Cras dictum tortor sodales aliquam faucibus. Sed rutrum, sem vel lacinia venenatis, lacus justo suscipit turpis, in vestibulum dui felis at nulla.');

