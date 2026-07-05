<?php

$pesan = "";

if(isset($_POST['kirim'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $subjek = $_POST['subjek'];
    $isi = $_POST['pesan'];

    $pesan = "Terima kasih <b>$nama</b>, pesan Anda berhasil dikirim.";

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="data/img/favicon.png" type="image/x-icon">
    <meta name="description" content="NightWing adalah Website Perpustakaan Sederhana yang ...">
<title>Kontak - NightWing Library</title>

<link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container">

<h1>Kontak Kami</h1>

<div class="card">

<h2>Informasi Perpustakaan</h2>

<table>

<tr>
<th>Nama Perpustakaan</th>
<td>NightWing Library</td>
</tr>

<tr>
<th>Alamat</th>
<td>Jl. Pendidikan No.123, Jakarta</td>
</tr>

<tr>
<th>Email</th>
<td>nightwinglibrary@gmail.com</td>
</tr>

<tr>
<th>Telepon</th>
<td>0812-3456-7890</td>
</tr>

<tr>
<th>Jam Operasional</th>
<td>Senin - Jumat (08.00 - 16.00 WIB)</td>
</tr>

</table>

</div>

<br>

<div class="card">

<h2>Form Hubungi Kami</h2>

<?php

if($pesan!=""){

echo "<div class='success'>$pesan</div>";

}

?>

<form method="POST">

<label>Nama</label>

<input type="text"
name="nama"
required>

<label>Email</label>

<input type="text"
name="email"
required>

<label>Subjek</label>

<input type="text"
name="subjek"
required>

<label>Pesan</label>

<textarea
name="pesan"
rows="5"
required></textarea>

<input
type="submit"
name="kirim"
value="Kirim Pesan">

</form>

</div>

<br>

<div class="card">

<h2>Lokasi Perpustakaan</h2>

<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15864.720020361712!2d107.06575525!3d-6.239991299999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698f0f6d00dd01%3A0x1fed8f949a12437f!2sTridaya%20Nuansa%20Indah!5e0!3m2!1sid!2sid!4v1783269149080!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="true" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>

</div>

</div>

<?php include "partials/footer.php"; ?>

</body>
</html>