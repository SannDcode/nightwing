<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sistem - NightWing Library</title>
<link rel="shortcut icon" href="data/img/favicon.png" type="image/x-icon">
    <meta name="description" content="NightWing adalah Website Perpustakaan Sederhana yang ...">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container">

    <h1>Profil Sistem</h1>

    <div class="card">

        <h2>Tentang Sistem</h2>

        <p>
            NightWing Library merupakan aplikasi perpustakaan berbasis web
            yang dibuat menggunakan HTML, CSS, dan PHP tanpa menggunakan
            database. Sistem ini dirancang sebagai media pembelajaran
            untuk memenuhi tugas mata kuliah Web Programming I.
        </p>

    </div>

    <div class="card">

        <h2>Tujuan Sistem</h2>

        <ul>
            <li>Mengelola informasi koleksi buku.</li>
            <li>Menyediakan informasi kategori buku.</li>
            <li>Mengelola data anggota perpustakaan.</li>
            <li>Menampilkan data peminjaman buku.</li>
            <li>Menyediakan form input buku tanpa database.</li>
        </ul>

    </div>

    <div class="card">

        <h2>Teknologi yang Digunakan</h2>

        <table>

            <tr>
                <th>Komponen</th>
                <th>Keterangan</th>
            </tr>

            <tr>
                <td>HTML</td>
                <td>Membuat struktur halaman website.</td>
            </tr>

            <tr>
                <td>CSS</td>
                <td>Mengatur tampilan dan desain website.</td>
            </tr>

            <tr>
                <td>PHP</td>
                <td>Menampilkan data dan memproses form.</td>
            </tr>

            <tr>
                <td>Database</td>
                <td>Tidak menggunakan database (Array PHP).</td>
            </tr>

            <tr>
                <td>Web Server</td>
                <td>XAMPP (Apache).</td>
            </tr>

        </table>

    </div>

    <div class="card">

        <h2>Fitur Sistem</h2>

        <ul>
            <li>Beranda</li>
            <li>Tentang Perpustakaan</li>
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

    <div class="card">

        <h2>Informasi Proyek</h2>

        <table>

            <tr>
                <th>Nama Website</th>
                <td>NightWing Library</td>
            </tr>

            <tr>
                <th>Mata Kuliah</th>
                <td>Web Programming I</td>
            </tr>

            <tr>
                <th>Bahasa Pemrograman</th>
                <td>HTML, CSS, PHP</td>
            </tr>

            <tr>
                <th>Database</th>
                <td>Tidak Menggunakan Database</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>Siap dijalankan di XAMPP</td>
            </tr>

        </table>

    </div>

</div>

<?php include "partials/footer.php"; ?>

</body>
</html>