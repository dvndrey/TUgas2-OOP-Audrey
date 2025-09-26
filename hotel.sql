CREATE DATABASE IF NOT EXISTS oop_form_db;
USE oop_form_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    hobi SET('Membaca','Olahraga','Musik','Traveling','Gaming') NULL,
    agama ENUM('Islam','Kristen','Katolik','Hindu','Buddha','Konghucu') NOT NULL,
    alamat TEXT NOT NULL,
    tanggal_lahir DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);