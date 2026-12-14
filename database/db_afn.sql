CREATE DATABASE IF NOT EXISTS db_afn CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_afn;

CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

-- Akun default -> username: admin | password: password
INSERT INTO admin (username, password, nama_lengkap) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator AFN');

CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    kode_paket VARCHAR(20) NOT NULL,
    nama_buket VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 10,
    foto VARCHAR(255) DEFAULT 'no-image.svg'
);

INSERT INTO produk (kode_paket, nama_buket, harga, stok, foto) VALUES
('Paket A', 'Buket Mawar Kecil', 50000, 15, 'mawar kecil.jfif'),
('Paket B', 'Buket Mawar Sedang', 85000, 15, 'mawar sedang.jfif'),
('Paket C', 'Buket Mawar Besar', 125000, 10, 'mawar besar.jfif'),
('Paket D', 'Buket Lily Kecil', 45000, 20, 'lily kecil.jfif'),
('Paket E', 'Buket Lily Sedang', 75000, 20, 'lily sedang.jfif'),
('Paket F', 'Buket Lily Besar', 110000, 12, 'lily besar.jfif');

CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(20) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    tgl_pengambilan DATE NOT NULL,
    alamat TEXT NOT NULL,
    kartu_ucapan TEXT NULL,
    total_harga INT NOT NULL,
    tgl_transaksi DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE detail_transaksi (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE RESTRICT
);