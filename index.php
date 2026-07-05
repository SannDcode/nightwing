<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NightWing Library</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="data/img/favicon.png" type="image/x-icon">
    <meta name="description" content="NightWing adalah Website Perpustakaan Sederhana yang ...">
</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container">
    <div class="jumbotron">
        <h1>Selamat Datang di<br />NightWing Library</h1>
    </div>

    <div class="card">
        <div class="tentang">
            <div class="konten-gambar">
                <img src="data/img/tentang-perpus.png" alt="tentang perpus">
            </div>
            <div class="konten-text">
                <h2>📚 Tentang Perpustakaan</h2>
    
                <p>
                    NightWing Library merupakan website perpustakaan sederhana
                    yang dibuat menggunakan HTML, CSS, dan PHP tanpa menggunakan
                    database. Website ini bertujuan untuk membantu pengguna
                    melihat koleksi buku, kategori buku, data anggota,
                    serta informasi peminjaman buku.
                </p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>🎯 Visi</h2>

        <p>
            Menjadi perpustakaan digital yang mudah diakses, informatif,
            dan bermanfaat bagi seluruh pengguna.
        </p>
    </div>

    <div class="card">
        <h2>📖 Misi</h2>

        <ul>
            <li>Menyediakan informasi koleksi buku.</li>
            <li>Mempermudah pencarian kategori buku.</li>
            <li>Memberikan layanan informasi peminjaman buku.</li>
            <li>Menyediakan data anggota perpustakaan.</li>
        </ul>
    </div>

    <div class="card">
        <h2>🕒 Jam Operasional</h2>

        <table>
            <tr>
                <th>Hari</th>
                <th>Jam Buka</th>
            </tr>

            <tr>
                <td>Senin - Jumat</td>
                <td>08.00 - 16.00 WIB</td>
            </tr>

            <tr>
                <td>Sabtu</td>
                <td>08.00 - 13.00 WIB</td>
            </tr>

            <tr>
                <td>Minggu</td>
                <td>Tutup</td>
            </tr>

        </table>
    </div>

    <div class="card">
        <h2>📌 Menu Website</h2>

        <ul>
            <li>Beranda</li>
            <li>Tentang</li>
            <li>Profil Sistem</li>
            <li>Data Buku</li>
            <li>Kategori Buku</li>
            <li>Data Anggota</li>
            <li>Peminjaman Buku</li>
            <li>Form Input Buku</li>
            <li>Kontak</li>
            <li>Login Admin</li>
        </ul>
    </div>

</div>

<?php include "partials/footer.php"; ?>

</body>
</html>