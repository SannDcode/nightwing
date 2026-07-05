<?php
session_start();

if (!isset($_SESSION['buku'])) {
    $_SESSION['buku'] = [];
}

if (isset($_POST['simpan'])) {

    $data = [
        "kode"      => $_POST['kode'],
        "judul"     => $_POST['judul'],
        "penulis"   => $_POST['penulis'],
        "penerbit"  => $_POST['penerbit'],
        "tahun"     => $_POST['tahun'],
        "kategori"  => $_POST['kategori'],
        "stok"      => $_POST['stok'],
        "status"    => $_POST['status']
    ];

    $_SESSION['buku'][] = $data;
}

if(isset($_GET['hapus'])){
    unset($_SESSION['buku']);
    $_SESSION['buku'] = [];
    header("Location: input.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="data/img/favicon.png" type="image/x-icon">
    <meta name="description" content="NightWing adalah Website Perpustakaan Sederhana yang ...">
<title>Form Input Buku</title>

<link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container">

<h1>Form Input Buku</h1>

<div class="card">

<form method="POST">

<label>Kode Buku</label>
<input type="text" name="kode" required>

<label>Judul Buku</label>
<input type="text" name="judul" required>

<label>Penulis</label>
<input type="text" name="penulis" required>

<label>Penerbit</label>
<input type="text" name="penerbit" required>

<label>Tahun Terbit</label>
<input type="number" name="tahun" required>

<label>Kategori</label>

<select name="kategori">

<option>Komputer</option>
<option>Novel</option>
<option>Pendidikan</option>
<option>Sejarah</option>
<option>Sains</option>
<option>Motivasi</option>

</select>

<label>Stok</label>
<input type="number" name="stok" required>

<label>Status</label>

<select name="status">

<option>Tersedia</option>
<option>Dipinjam</option>

</select>

<input type="submit" name="simpan" value="Simpan Buku">

</form>

</div>

<br>

<div class="card">

<h2>Data Buku yang Diinput</h2>

<table>

<tr>

<th>No</th>
<th>Kode</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Kategori</th>
<th>Stok</th>
<th>Status</th>

</tr>

<?php

if(count($_SESSION['buku']) > 0){

$no = 1;

foreach($_SESSION['buku'] as $buku){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $buku['kode']; ?></td>

<td><?= $buku['judul']; ?></td>

<td><?= $buku['penulis']; ?></td>

<td><?= $buku['penerbit']; ?></td>

<td><?= $buku['tahun']; ?></td>

<td><?= $buku['kategori']; ?></td>

<td><?= $buku['stok']; ?></td>

<td><?= $buku['status']; ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="9">
Belum ada data buku yang diinput.
</td>

</tr>

<?php
}
?>

</table>

<br>

<a href="input.php?hapus=1">
<button type="button">Hapus Semua Data</button>
</a>

</div>

</div>

<?php include "partials/footer.php"; ?>

</body>
</html>