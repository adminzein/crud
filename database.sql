-- database: rpl_website (you can change the name)
CREATE DATABASE IF NOT EXISTS rpl_website CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE rpl_website;

DROP TABLE IF EXISTS siswa;
CREATE TABLE siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  jenis_kelamin ENUM('L','P') NOT NULL,
  kelas VARCHAR(20) NOT NULL,
  tempat_lahir VARCHAR(100),
  tanggal_lahir DATE,
  alamat TEXT,
  email VARCHAR(100),
  telepon VARCHAR(20),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
