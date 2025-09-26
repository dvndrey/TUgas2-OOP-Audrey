<?php
// simpan.php

// Mulai session jika diperlukan (opsional)
session_start();

// Tangani data POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nama_lengkap = htmlspecialchars($_POST['nama_lengkap'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $password = $_POST['password'] ?? ''; // Jangan tampilkan password mentah di output!
    $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin'] ?? '');
    $tipe_kamar = htmlspecialchars($_POST['tipe_kamar'] ?? '');
    $fasilitas_tambahan = $_POST['fasilitas_tambahan'] ?? [];
    $catatan = htmlspecialchars($_POST['catatan'] ?? '');

    // Validasi sederhana (opsional, bisa diperluas)
    $errors = [];
    if (empty($nama_lengkap)) {
        $errors[] = "Nama lengkap wajib diisi.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid atau belum diisi.";
    }
    if (empty($password)) {
        $errors[] = "Password wajib diisi.";
    }
    if (empty($jenis_kelamin)) {
        $errors[] = "Jenis kelamin wajib dipilih.";
    }
    if (empty($tipe_kamar) || $tipe_kamar === "-- Pilih --") {
        $errors[] = "Tipe kamar wajib dipilih.";
    }

    if (!empty($errors)) {
        // Tampilkan error
        echo "<div class='container py-5'>";
        echo "<h3 class='text-danger'>Terjadi kesalahan:</h3><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "<a href='javascript:history.back()' class='btn btn-primary'>Kembali ke Form</a>";
        echo "</div>";
        exit;
    }

    // Di sini Anda bisa menyimpan ke database
    // Contoh (komennya dihapus jika sudah siap pakai):
    /*
    $pdo = new PDO("mysql:host=localhost;dbname=nama_database", $user, $pass);
    $stmt = $pdo->prepare("INSERT INTO pemesanan (nama_lengkap, email, password, jenis_kelamin, tipe_kamar, fasilitas_tambahan, catatan) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $nama_lengkap,
        $email,
        password_hash($password, PASSWORD_DEFAULT), // Selalu hash password!
        $jenis_kelamin,
        $tipe_kamar,
        json_encode($fasilitas_tambahan), // Array di-encode ke JSON
        $catatan
    ]);
    */

    // Untuk demo: tampilkan data yang diterima (tanpa password!)
    echo "<!DOCTYPE html>";
    echo "<html lang='id'>";
    echo "<head><meta charset='UTF-8'><title>Pemesanan Berhasil</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "</head><body>";
    echo "<div class='container py-5'>";
    echo "<h2 class='mb-4 text-success'>Pemesanan Berhasil!</h2>";
    echo "<div class='alert alert-info'>";
    echo "<h5>Data Pemesanan:</h5>";
    echo "<p><strong>Nama Lengkap:</strong> " . $nama_lengkap . "</p>";
    echo "<p><strong>Email:</strong> " . $email . "</p>";
    echo "<p><strong>Jenis Kelamin:</strong> " . $jenis_kelamin . "</p>";
    echo "<p><strong>Tipe Kamar:</strong> " . $tipe_kamar . "</p>";

    if (!empty($fasilitas_tambahan)) {
        echo "<p><strong>Fasilitas Tambahan:</strong> " . implode(", ", array_map('htmlspecialchars', $fasilitas_tambahan)) . "</p>";
    }

    if (!empty($catatan)) {
        echo "<p><strong>Catatan:</strong> " . $catatan . "</p>";
    }

    echo "</div>";
    echo "<a href='index.php' class='btn btn-primary'>Kembali ke Form</a>";
    echo "</div></body></html>";
} else {
    // Jika bukan POST, redirect ke form
    header("Location: index.php");
    exit;
}
