CREATE DATABASE IF NOT EXISTS db_voting_kakang_senduk
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_voting_kakang_senduk;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  no_hp VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pemilih') NOT NULL DEFAULT 'pemilih',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kontestan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_peserta VARCHAR(10) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  kategori ENUM('Kakang','Senduk') NOT NULL,
  foto VARCHAR(255) DEFAULT NULL,
  asal_instansi VARCHAR(150) DEFAULT NULL,
  tempat_lahir VARCHAR(100) DEFAULT NULL,
  tanggal_lahir DATE DEFAULT NULL,
  visi TEXT,
  misi TEXT,
  prestasi TEXT,
  deskripsi TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_kontestan_kategori (kategori)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS periode_voting (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_periode VARCHAR(100) NOT NULL,
  tanggal_mulai DATETIME NOT NULL,
  tanggal_selesai DATETIME NOT NULL,
  status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Nonaktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS voting (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  kontestan_id INT NOT NULL,
  kategori ENUM('Kakang','Senduk') NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_voting_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_voting_kontestan FOREIGN KEY (kontestan_id) REFERENCES kontestan(id) ON DELETE CASCADE,
  UNIQUE KEY unique_user_category (user_id, kategori),
  INDEX idx_voting_kontestan (kontestan_id)
) ENGINE=InnoDB;

-- Akun admin awal:
-- Email: admin@voting.local
-- Password: password
-- Ganti password setelah login pertama kali.
INSERT INTO users (nama,email,no_hp,password,role)
SELECT 'Administrator','admin@voting.local','080000000000',
       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='admin@voting.local');

-- Periode contoh (nonaktif). Atur tanggal melalui menu Periode di admin.
INSERT INTO periode_voting (nama_periode,tanggal_mulai,tanggal_selesai,status)
SELECT 'Pemilihan Kakang Senduk Ponorogo', NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 'Nonaktif'
WHERE NOT EXISTS (SELECT 1 FROM periode_voting);
