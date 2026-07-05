<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - NightWing Library</title>
<link rel="shortcut icon" href="data/img/favicon.png" type="image/x-icon">
    <meta name="description" content="NightWing adalah Website Perpustakaan Sederhana yang ...">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "partials/navbar.php"; ?>

<?php

$anggota = [

[
"id"=>"AG001",
"nama"=>"Andi Saputra",
"jk"=>"Laki-laki",
"alamat"=>"Jakarta",
"telepon"=>"081234567890",
"status"=>"Aktif"
],

[
"id"=>"AG002",
"nama"=>"Siti Nurhaliza",
"jk"=>"Perempuan",
"alamat"=>"Bandung",
"telepon"=>"082345678901",
"status"=>"Aktif"
],

[
"id"=>"AG003",
"nama"=>"Budi Santoso",
"jk"=>"Laki-laki",
"alamat"=>"Yogyakarta",
"telepon"=>"083456789012",
"status"=>"Aktif"
],

[
"id"=>"AG004",
"nama"=>"Dewi Lestari",
"jk"=>"Perempuan",
"alamat"=>"Semarang",
"telepon"=>"084567890123",
"status"=>"Tidak Aktif"
],

[
"id"=>"AG005",
"nama"=>"Rizky Pratama",
"jk"=>"Laki-laki",
"alamat"=>"Surabaya",
"telepon"=>"085678901234",
"status"=>"Aktif"
]

];

?>

<div class="container">

<h1>Data Anggota Perpustakaan</h1>

<div class="card">

<p>
Berikut adalah daftar anggota yang terdaftar di
<b>NightWing Library</b>.
</p>

</div>

<table>

<tr>

<th>No</th>
<th>ID Anggota</th>
<th>Nama</th>
<th>Jenis Kelamin</th>
<th>Alamat</th>
<th>No. Telepon</th>
<th>Status</th>

</tr>

<?php

$no=1;

foreach($anggota as $data){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $data["id"]; ?></td>

<td><?= $data["nama"]; ?></td>

<td><?= $data["jk"]; ?></td>

<td><?= $data["alamat"]; ?></td>

<td><?= $data["telepon"]; ?></td>

<td>

<?php

if($data["status"]=="Aktif"){

echo "<span class='status-tersedia'>Aktif</span>";

}else{

echo "<span class='status-dipinjam'>Tidak Aktif</span>";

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

<li>Total Anggota :
<b><?= count($anggota); ?></b> Orang</li>

<li>Anggota Aktif dapat melakukan peminjaman buku.</li>

<li>Website ini tidak menggunakan database.</li>

</ul>

</div>

</div>

<?php include "partials/footer.php"; ?>

</body>
</html>