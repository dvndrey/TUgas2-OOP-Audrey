<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">Formulir Pemesanan Hotel</h2>
    <form action="simpan.php" method="post">
        <?php
        require "Form.php";

        $fields = [
            new TextField("nama_lengkap", "Nama Lengkap", "", true),
            new TextField("email", "Email", "", true),
            new PasswordField("password", "Password", true),
            new RadioField("jenis_kelamin", "Jenis Kelamin", ["Laki-laki", "Perempuan"]),
            new SelectField("tipe_kamar", "Tipe Kamar", [
                "" => "-- Pilih --",
                "Standard" => "Standard Room",
                "Deluxe" => "Deluxe Room",
                "Suite" => "Suite Room"
            ]),
            new CheckboxField("fasilitas_tambahan", "Fasilitas Tambahan", [
                "Sarapan",
                "Wi-Fi Premium",
                "Antar-Jemput Bandara",
                "Spa"
            ]),
            new TextareaField("catatan", "Catatan Tambahan")
        ];

        foreach ($fields as $f) {
            echo $f->render();
        }
        ?>
        <button type="submit" class="btn btn-success">Pesan Sekarang</button>
    </form>
</div>
</body>
</html>
