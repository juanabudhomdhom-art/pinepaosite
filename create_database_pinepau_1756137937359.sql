CREATE DATABASE pinepau;
-- Tabel admin
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100),
    email VARCHAR(100)
);

-- Tabel bakpau
CREATE TABLE bakpau (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga INT NOT NULL,
    foto VARCHAR(255) NOT NULL
);
