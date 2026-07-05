<?php
include "data/buku.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - NightWing Library</title>
<link rel="shortcut icon" href="data/img/favicon.png" type="image/x-icon">
    <meta name="description" content="NightWing adalah Website Perpustakaan Sederhana yang ...">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container">

    <h1>Data Buku Perpustakaan</h1>

    <div class="card">
        <p>
            Berikut adalah daftar koleksi buku yang tersedia di
            <b>NightWing Library</b>.
        </p>
    </div>

    <table>

        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Status</th>
        </tr>

        <?php
        $no = 1;

        foreach($buku as $data){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $data["kode"]; ?></td>

            <td><?= $data["judul"]; ?></td>

            <td><?= $data["penulis"]; ?></td>

            <td><?= $data["penerbit"]; ?></td>

            <td><?= $data["tahun"]; ?></td>

            <td><?= $data["kategori"]; ?></td>

            <td><?= $data["stok"]; ?></td>

            <td>

                <?php
                if($data["status"]=="Tersedia"){
                    echo "<span style='color:green;font-weight:bold;'>Tersedia</span>";
                }else{
                    echo "<span style='color:red;font-weight:bold;'>Dipinjam</span>";
                }
                ?>

            </td>

        </tr>

        <?php
        }
        ?>

    </table>

    <br>

    <div class="card">

        <h2>Informasi</h2>

        <ul>
            <li>Total Koleksi Buku : <b><?= count($buku); ?></b> Buku</li>
            <li>Data berasal dari file <b>data/buku.php</b>.</li>
            <li>Tidak menggunakan MySQL atau database.</li>
        </ul>

    </div>

</div>

<?php include "partials/footer.php"; ?>

</body>
</html>