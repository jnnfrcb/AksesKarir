CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `no_telp` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `nim` varchar(30) DEFAULT NULL,
  `prodi` varchar(100) DEFAULT NULL,
  `angkatan` varchar(10) DEFAULT NULL,
  `ragam_disabilitas` varchar(100) DEFAULT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `pendaftaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` bigint unsigned NOT NULL,
  `lowongan_id` bigint unsigned NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `pesan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  UNIQUE KEY `sekali_daftar` (`user_id`, `lowongan_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
