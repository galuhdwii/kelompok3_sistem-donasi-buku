CREATE DATABASE IF NOT EXISTS sabuku_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sabuku_db;

-- 1. Tabel Sekolah Binaan
CREATE TABLE sekolah_binaan (
    id_sekolah INT AUTO_INCREMENT PRIMARY KEY,
    kode_sekolah VARCHAR(20) NOT NULL UNIQUE,
    nama_sekolah VARCHAR(150) NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    kebutuhan VARCHAR(255) NOT NULL,
    target_buku INT NOT NULL DEFAULT 100,
    terkumpul INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Katalog Buku
CREATE TABLE buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    mapel VARCHAR(100) NOT NULL,
    jenjang VARCHAR(60) NOT NULL,
    kurikulum VARCHAR(60) NOT NULL DEFAULT 'Kurikulum Merdeka',
    kondisi ENUM('Sangat Baik', 'Baik', 'Cukup') NOT NULL DEFAULT 'Baik',
    stok INT NOT NULL DEFAULT 1,
    status ENUM('Tersedia', 'Didonasikan') NOT NULL DEFAULT 'Tersedia',
    gambar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel Transaksi & Tracking Donasi (Berelasi ke sekolah_binaan)
CREATE TABLE donasi (
    id_donasi INT AUTO_INCREMENT PRIMARY KEY,
    nama_donatur VARCHAR(100) NOT NULL,
    telepon VARCHAR(25) NOT NULL,
    alamat TEXT NOT NULL,
    judul_buku VARCHAR(150) NOT NULL,
    mapel VARCHAR(100) NOT NULL DEFAULT 'Umum',
    jenjang VARCHAR(60) NOT NULL DEFAULT 'SD / Kelas 5',
    jumlah INT NOT NULL,
    id_sekolah INT NULL,
    status_pengiriman ENUM('Menunggu Verifikasi', 'Dikirim', 'Diterima') NOT NULL DEFAULT 'Menunggu Verifikasi',
    no_resi VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_donasi_sekolah FOREIGN KEY (id_sekolah)
        REFERENCES sekolah_binaan(id_sekolah)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

-- Data Contoh Sekolah Binaan
INSERT INTO sekolah_binaan (kode_sekolah, nama_sekolah, lokasi, kebutuhan, target_buku, terkumpul) VALUES
('SCH-01', 'SDN 1 Supiori', 'Kab. Supiori, Papua', 'Buku Paket IPA & Matematika Kelas 5', 100, 45),
('SCH-02', 'SD Filial Pelosok', 'Nusa Tenggara Timur', 'Modul Pembelajaran Tematik Kelas 3', 150, 120),
('SCH-03', 'SMPN 2 Sumba Barat', 'Sumba Barat, NTT', 'Buku LKS Bahasa Indonesia Kelas 7 & 8', 200, 10),
('SCH-04', 'SDN 3 Kalimantan Barat', 'Kalimantan Barat', 'Buku Cerita & Ensiklopedia Anak', 80, 75);

-- Data Contoh Katalog Buku
INSERT INTO buku (judul, mapel, jenjang, kurikulum, kondisi, stok, status, gambar) VALUES
('Matematika Kurikulum Merdeka', 'Matematika', 'SMP / Kelas 7', 'Kurikulum Merdeka', 'Sangat Baik', 12, 'Tersedia', 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?q=80&w=400&auto=format&fit=crop'),
('Buku Paket IPA Terpadu', 'Ilmu Pengetahuan Alam', 'SD / Kelas 5', 'Kurikulum Merdeka', 'Baik', 8, 'Didonasikan', 'https://images.unsplash.com/photo-1532012197267-da84d127e765?q=80&w=400&auto=format&fit=crop'),
('LKS Bahasa Indonesia', 'Bahasa Indonesia', 'SMA / Kelas 10', 'Kurikulum Merdeka', 'Baik', 15, 'Tersedia', 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?q=80&w=400&auto=format&fit=crop'),
('Modul Pembelajaran Tematik', 'Tematik', 'SD / Kelas 3', 'Kurikulum 2013', 'Baik', 20, 'Didonasikan', 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=400&auto=format&fit=crop'),
('Buku Cerita Rakyat Nusantara', 'Bahasa Indonesia', 'SD / Kelas 4', 'Kurikulum Merdeka', 'Sangat Baik', 10, 'Tersedia', 'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=400&auto=format&fit=crop'),
('Pengantar Ilmu Ekonomi', 'Ekonomi', 'SMA / Kelas 11', 'Kurikulum Merdeka', 'Cukup', 6, 'Tersedia', 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=400&auto=format&fit=crop');

-- Data Contoh Transaksi Donasi
INSERT INTO donasi (nama_donatur, telepon, alamat, judul_buku, mapel, jenjang, jumlah, id_sekolah, status_pengiriman, no_resi) VALUES
('Budi Santoso', '081234567890', 'Jl. Merdeka No. 12, Cilacap', 'Buku Paket IPA Terpadu', 'Ilmu Pengetahuan Alam', 'SD / Kelas 5', 10, 1, 'Diterima', 'JNE-CLCP-882104'),
('Siti Aminah', '085611223344', 'Jl. Gatot Subroto No. 5, Kroya', 'Modul Pembelajaran Tematik', 'Tematik', 'SD / Kelas 3', 15, 2, 'Dikirim', 'POS-ID-994012'),
('Rizky Pratama', '081399887766', 'Jl. Ahmad Yani No. 8, Sidareja', 'LKS Bahasa Indonesia', 'Bahasa Indonesia', 'SMA / Kelas 10', 5, 3, 'Menunggu Verifikasi', NULL);