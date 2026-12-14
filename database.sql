CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori_id INT NULL,
    status ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    tag VARCHAR(150) NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id)
        REFERENCES kategori(id) ON DELETE SET NULL
);

INSERT IGNORE INTO kategori (id, nama) VALUES (1,'Teknologi'),(2,'Pemrograman'),(3,'Kampus');
INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
('Mengenal OOP di PHP', 2, 'publish', 'php, oop', 'Class adalah cetak biru, object adalah instance-nya.'),
('Routing dengan Front Controller', 2, 'draft', 'php, routing', 'Semua request masuk lewat index.php lalu diarahkan ke modul.');

-- Jadikan akun admin (setelah registrasi lewat web):
-- UPDATE users SET role = 'admin' WHERE email = 'emailkamu@example.com';
