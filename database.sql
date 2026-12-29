CREATE DATABASE IF NOT EXISTS webdailyjournal
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE webdailyjournal;

CREATE TABLE IF NOT EXISTS `user` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `foto` VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun contoh untuk pengujian:
-- Username: admin
-- Password: 123456
-- Hash MD5 dari 123456:
INSERT INTO `user` (`username`, `password`, `foto`)
VALUES ('admin', MD5('123456'), NULL)
ON DUPLICATE KEY UPDATE `password` = VALUES(`password`);

-- Tabel article untuk fitur CRUD sesuai tutorial
CREATE TABLE IF NOT EXISTS `article` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(255) NOT NULL,
  `isi` TEXT NOT NULL,
  `gambar` VARCHAR(255) NOT NULL,
  `tanggal` DATETIME NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
