<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - NightWing Library</title>
<link rel="shortcut icon" href="data/img/favicon.png" type="image/x-icon">
    <meta name="description" content="NightWing adalah Website Perpustakaan Sederhana yang ...">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "partials/navbar.php"; ?>

<?php

$peminjaman = [

[
"id"=>"PJ001",
"nama"=>"Andi Saputra",
"buku"=>"Pemrograman PHP",
"tgl_pinjam"=>"10-06-2026",
"tgl_kembali"=>"17-06-2026",
"status"=>"Dipinjam"
],

[
"id"=>"PJ002",
"nama"=>"Siti Nurhaliza",
"buku"=>"Laskar Pelangi",
"tgl_pinjam"=>"08-06-2026",
"tgl_kembali"=>"15-06-2026",
"status"=>"Dikembalikan"
],

[
"id"=>"PJ003",
"nama"=>"Budi Santoso",
"buku"=>"Belajar HTML & CSS",
"tgl_pinjam"=>"11-06-2026",
"tgl_kembali"=>"18-06-2026",
"status"=>"Dipinjam"
],

[
"id"=>"PJ004",
"nama"=>"Dewi Lestari",
"buku"=>"Algoritma dan Pemrograman",
"tgl_pinjam"=>"05-06-2026",
"tgl_kembali"=>"12-06-2026",
"status"=>"Dikembalikan"
],

[
"id"=>"PJ005",
"nama"=>"Rizky Pratama",
"buku"=>"Atomic Habits",
"tgl_pinjam"=>"12-06-2026",
"tgl_kembali"=>"19-06-2026",
"status"=>"Dipinjam"
]

];

?>

<div class="container">

<h1>Data Peminjaman Buku</h1>

<div class="card">

<p>
Berikut adalah daftar peminjaman buku di
<b>NightWing Library</b>.
</p>

</div>

<table>

<tr>
<th>No</th>
<th>ID Peminjaman</th>
<th>Nama Peminjam</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
</tr>

<?php

$no=1;

foreach($peminjaman as $data){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $data["id"]; ?></td>

<td><?= $data["nama"]; ?></td>

<td><?= $data["buku"]; ?></td>

<td><?= $data["tgl_pinjam"]; ?></td>

<td><?= $data["tgl_kembali"]; ?></td>

<td>

<?php

if($data["status"]=="Dipinjam"){

echo "<span class='status-dipinjam'>Dipinjam</span>";

}else{

echo "<span class='status-tersedia'>Dikembalikan</span>";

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

<h2>Ringkasan</h2>

<p><strong>Total Data Peminjaman :</strong> <?= count($peminjaman); ?></p>

<p><strong>Website ini menggunakan PHP Array tanpa Database.</strong></p>

</div>

</div>

<?php include "partials/footer.php"; ?>

</body>
</html>