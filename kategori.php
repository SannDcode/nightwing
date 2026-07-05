<?php
include "data/buku.php";

/* Menghitung jumlah buku setiap kategori */
$kategori = [];

foreach ($buku as $data) {

    $namaKategori = $data["kategori"];

    if(isset($kategori[$namaKategori])){
        $kategori[$namaKategori]++;
    }else{
        $kategori[$namaKategori] = 1;
    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="data/img/favicon.png" type="image/x-icon">
    <meta name="description" content="NightWing adalah Website Perpustakaan Sederhana yang ...">
<title>Kategori Buku - NightWing Library</title>

<link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container">

<h1>Kategori Buku</h1>

<div class="card">

<p>
Berikut adalah kategori buku yang tersedia di
<b>NightWing Library</b>.
</p>

</div>

<table>

<tr>
    <th>No</th>
    <th>Nama Kategori</th>
    <th>Jumlah Buku</th>
</tr>

<?php

$no = 1;

foreach($kategori as $nama => $jumlah){

?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $nama; ?></td>

    <td><?= $jumlah; ?> Buku</td>

</tr>

<?php

}

?>

</table>

<br>

<div class="card">

<h2>Informasi</h2>

<ul>

<li>Total Kategori :
<b><?= count($kategori); ?></b></li>

<li>Total Koleksi Buku :
<b><?= count($buku); ?></b></li>

<li>Data kategori dibuat otomatis dari file
<b>data/buku.php</b>.</li>

</ul>

</div>

</div>

<?php include "partials/footer.php"; ?>

</body>
</html>