-- Dump database SIMBAR (data barang tersimpan dalam bentuk CIPHERTEXT Stream XOR)
CREATE DATABASE IF NOT EXISTS `db_simbar` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_simbar`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;

DROP TABLE IF EXISTS `barang`;
-- Semua kolom data bertipe VARCHAR/TEXT karena berisi base64(nonce || ciphertext)
CREATE TABLE `barang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_barang` varchar(255) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `stok` varchar(255) NOT NULL,
  `harga` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Plaintext asli: (PK, Baju, Pakaian, 10, 300000) dan (EL, TV, Elektronik, 10, 7000000)
INSERT INTO `barang` (`id`, `kode_barang`, `nama_barang`, `kategori`, `stok`, `harga`) VALUES
(1, 'AQEHBwcHBwcG2w==', 'AQIHBwcHBwdF6hoV', 'AQMHBwcHBwdqGAndQJ02', 'AQQHBwcHBwdrZw==', 'AQUHBwcHBwerl1iPr2c='),
(2, 'AgEHBwcHBwdLMA==', 'AgIHBwcHBwe30Q==', 'AgMHBwcHBwfAI2aAHTq1PbKo', 'AgQHBwcHBwfUEQ==', 'AgUHBwcHBwepqx9Aof7H');

ALTER TABLE `barang` AUTO_INCREMENT = 3;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Login: admin / admin  (password disimpan sebagai HMAC-SHA256)
INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'c76065b4ac4da05bcad7ddb85c9f22488a5de5001f72a8e018666f8e021a3748');
