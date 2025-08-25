[file name]: database.sql
[file content begin]
-- Buat database
CREATE DATABASE IF NOT EXISTS pinepau;
USE pinepau;

-- Buat tabel bakpao
CREATE TABLE IF NOT EXISTS bakpao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    foto VARCHAR(255)
);

-- Insert data contoh
INSERT INTO bakpao (nama, deskripsi, harga, foto) VALUES
('Bakpau Coklat', 'Bakpao lembut dengan isian coklat lezat', 12000, 'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'),
('Bakpau Keju', 'Bakpau dengan isian keju lumer yang gurih', 15000, 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'),
('Bakpau Kacang', 'Bakpau dengan isian kacang manis yang nikmat', 13000, 'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'),
('Bakpau Coklat Keju', 'Perpaduan coklat dan keju yang sempurna', 16000, 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80');
[file content end]