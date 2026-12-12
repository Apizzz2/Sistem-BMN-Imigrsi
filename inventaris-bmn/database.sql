CREATE DATABASE IF NOT EXISTS db_inventaris;
USE db_inventaris;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS mutasi, barang, ruangan, kategori, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pimpinan') NOT NULL DEFAULT 'admin'
);

CREATE TABLE kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
);

CREATE TABLE ruangan (
  id_ruangan INT AUTO_INCREMENT PRIMARY KEY,
  nama_ruangan VARCHAR(100) NOT NULL,
  penanggung_jawab VARCHAR(100)
);

CREATE TABLE barang (
  id_barang INT AUTO_INCREMENT PRIMARY KEY,
  kode_barang VARCHAR(50) NOT NULL UNIQUE,
  nama_barang VARCHAR(150) NOT NULL,
  id_kategori INT NOT NULL,
  id_ruangan INT NOT NULL,
  merk VARCHAR(100),
  tahun_perolehan YEAR,
  jumlah INT NOT NULL DEFAULT 1,
  kondisi ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  keterangan TEXT,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori),
  FOREIGN KEY (id_ruangan) REFERENCES ruangan(id_ruangan)
);

CREATE TABLE mutasi (
  id_mutasi INT AUTO_INCREMENT PRIMARY KEY,
  id_barang INT NOT NULL,
  ruangan_asal INT NOT NULL,
  ruangan_tujuan INT NOT NULL,
  tanggal DATE NOT NULL,
  keterangan TEXT,
  id_user INT NOT NULL,
  FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE,
  FOREIGN KEY (ruangan_asal) REFERENCES ruangan(id_ruangan),
  FOREIGN KEY (ruangan_tujuan) REFERENCES ruangan(id_ruangan),
  FOREIGN KEY (id_user) REFERENCES users(id_user)
);

INSERT INTO users (nama, username, password, role) VALUES
('Admin Tata Usaha', 'admin', '$2y$10$B6QLFTkN6GzI8ICIgUN.N.otqyG.p6H2UsO0BbebLSjoY9lZTeeqe', 'admin'),
('Kepala Subbag TU', 'pimpinan', '$2y$10$B6QLFTkN6GzI8ICIgUN.N.otqyG.p6H2UsO0BbebLSjoY9lZTeeqe', 'pimpinan');

INSERT INTO kategori (nama_kategori) VALUES
('Elektronik'), ('Mebel'), ('Kendaraan'), ('Alat Tulis Kantor');

INSERT INTO ruangan (nama_ruangan, penanggung_jawab) VALUES
('Ruang Tata Usaha', 'Budi Santoso'),
('Ruang Pelayanan Paspor', 'Siti Aminah'),
('Ruang Kepala Kantor', 'Ahmad Fauzi'),
('Gudang', 'Rahmat Hidayat');

INSERT INTO barang (kode_barang, nama_barang, id_kategori, id_ruangan, merk, tahun_perolehan, jumlah, kondisi, keterangan) VALUES
('BMN-ELK-001', 'Laptop', 1, 1, 'Lenovo ThinkPad', 2022, 3, 'Baik', ''),
('BMN-ELK-002', 'Printer', 1, 2, 'Epson L3210', 2021, 2, 'Rusak Ringan', 'Tinta sering macet'),
('BMN-MBL-001', 'Meja Kerja', 2, 1, 'Olympic', 2019, 5, 'Baik', ''),
('BMN-MBL-002', 'Kursi Tunggu', 2, 2, 'Chitose', 2020, 10, 'Baik', ''),
('BMN-KND-001', 'Mobil Dinas', 3, 4, 'Toyota Innova', 2018, 1, 'Rusak Berat', 'Mesin perlu turun');
