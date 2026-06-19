CREATE DATABASE IF NOT EXISTS spk_magang;
USE spk_magang;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (nama_lengkap, username, password)
VALUES ('Administrator', 'admin', MD5('admin123'));

CREATE TABLE kriteria (
    id_kriteria INT AUTO_INCREMENT PRIMARY KEY,
    kode_kriteria VARCHAR(5) NOT NULL,
    nama_kriteria VARCHAR(100) NOT NULL,
    bobot DECIMAL(3,2) NOT NULL,
    atribut ENUM('Benefit','Cost') NOT NULL
);

INSERT INTO kriteria (kode_kriteria, nama_kriteria, bobot, atribut)
VALUES
('C1','Kesesuaian Bidang Informatika',0.30,'Benefit'),
('C2','Fasilitas dan Teknologi',0.25,'Benefit'),
('C3','Peluang Pengembangan Karir',0.20,'Benefit'),
('C4','Jarak dari Kampus',0.10,'Cost'),
('C5','Uang Saku',0.15,'Benefit');

CREATE TABLE alternatif (
    id_alternatif INT AUTO_INCREMENT PRIMARY KEY,
    kode_alternatif VARCHAR(5) NOT NULL,
    nama_alternatif VARCHAR(150) NOT NULL
);

INSERT INTO alternatif (kode_alternatif, nama_alternatif)
VALUES
('A1','BPS Provinsi Sulawesi Tenggara'),
('A2','Diskominfo Provinsi Sulawesi Tenggara'),
('A3','Kantor Gubernur Sulawesi Tenggara'),
('A4','BPK RI Perwakilan Sulawesi Tenggara'),
('A5','Badan Riset dan Inovasi Daerah (BRIDA) Sultra'),
('A6','DPMPTSP Provinsi Sulawesi Tenggara'),
('A7','BPKAD Provinsi Sulawesi Tenggara'),
('A8','Dinas Perhubungan Provinsi Sulawesi Tenggara'),
('A9','Balai Penjaminan Mutu Pendidikan (BPMP) Sultra'),
('A10','Balai Bahasa Provinsi Sulawesi Tenggara'),
('A11','BKD Provinsi Sulawesi Tenggara'),
('A12','Badan Kesbangpol Provinsi Sulawesi Tenggara'),
('A13','Dinas Pendidikan dan Kebudayaan Provinsi Sulawesi Tenggara'),
('A14','KPU Kota Kendari'),
('A15','Distrik Navigasi Kelas III Kendari');

CREATE TABLE penilaian (
    id_penilaian INT AUTO_INCREMENT PRIMARY KEY,
    id_alternatif INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai INT NOT NULL,
    FOREIGN KEY (id_alternatif) REFERENCES alternatif(id_alternatif) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria) REFERENCES kriteria(id_kriteria) ON DELETE CASCADE
);

INSERT INTO penilaian (id_alternatif,id_kriteria,nilai) VALUES
(1,1,95),(1,2,90),(1,3,88),(1,4,15),(1,5,80),
(2,1,92),(2,2,95),(2,3,90),(2,4,10),(2,5,75),
(3,1,80),(3,2,85),(3,3,82),(3,4,12),(3,5,70),
(4,1,88),(4,2,90),(4,3,95),(4,4,14),(4,5,85),
(5,1,90),(5,2,88),(5,3,87),(5,4,16),(5,5,78),
(6,1,82),(6,2,80),(6,3,78),(6,4,13),(6,5,72),
(7,1,85),(7,2,82),(7,3,80),(7,4,14),(7,5,74),
(8,1,75),(8,2,78),(8,3,75),(8,4,18),(8,5,70),
(9,1,80),(9,2,84),(9,3,79),(9,4,12),(9,5,68),
(10,1,78),(10,2,80),(10,3,77),(10,4,13),(10,5,65),
(11,1,84),(11,2,82),(11,3,81),(11,4,11),(11,5,73),
(12,1,76),(12,2,75),(12,3,74),(12,4,14),(12,5,65),
(13,1,74),(13,2,72),(13,3,73),(13,4,15),(13,5,60),
(14,1,81),(14,2,83),(14,3,82),(14,4,12),(14,5,70),
(15,1,83),(15,2,85),(15,3,84),(15,4,17),(15,5,76);