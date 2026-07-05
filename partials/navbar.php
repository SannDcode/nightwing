<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);

// Kumpulan halaman yang masuk ke dalam dropdown 'Lainnya'
$lainnyaPages = ['databuku.php', 'kategori.php', 'peminjaman.php', 'anggota.php', 'input.php'];
$isLainnyaActive = in_array($currentPage, $lainnyaPages);
?>

<div class="navbar">
    <ul>
        <li style="display: flex; justify-content: center; align-items: center; padding: 0 10px 0 10px">
            <img src="data/img/fav.png" alt="icon" height="40px">
        </li>
        <li>
            <a href="index.php" class="<?= ($currentPage == 'index.php') ? 'active' : ''; ?>">
                Beranda
            </a>
        </li>

        <li>
            <a href="tentang.php" class="<?= ($currentPage == 'tentang.php') ? 'active' : ''; ?>">
                Tentang
            </a>
        </li>

        <li>
            <a href="profil.php" class="<?= ($currentPage == 'profil.php') ? 'active' : ''; ?>">
                Profil Sistem
            </a>
        </li>

        <li>
            <a href="kontak.php" class="<?= ($currentPage == 'kontak.php') ? 'active' : ''; ?>">
                Kontak
            </a>
        </li>

        <!-- Dropdown Lainnya -->
        <li class="dropdown">
            <a href="#" class="dropbtn <?= $isLainnyaActive ? 'active' : ''; ?>">
                Lainnya ▾
            </a>
            <ul class="dropdown-content">
                <li>
                    <a href="databuku.php" class="<?= ($currentPage == 'databuku.php') ? 'active' : ''; ?>">
                        Data Buku
                    </a>
                </li>
                <li>
                    <a href="kategori.php" class="<?= ($currentPage == 'kategori.php') ? 'active' : ''; ?>">
                        Kategori
                    </a>
                </li>
                <li>
                    <a href="peminjaman.php" class="<?= ($currentPage == 'peminjaman.php') ? 'active' : ''; ?>">
                        Peminjaman
                    </a>
                </li>
                <li>
                    <a href="anggota.php" class="<?= ($currentPage == 'anggota.php') ? 'active' : ''; ?>">
                        Data Anggota
                    </a>
                </li>
                <li>
                    <a href="input.php" class="<?= ($currentPage == 'input.php') ? 'active' : ''; ?>">
                        Form Input Buku
                    </a>
                </li>
            </ul>
        </li>

        <!-- Tombol Login / Info Akun di Paling Kanan -->
        <?php if(!isset($_SESSION['login'])){ ?>
        <li class="nav-right btn-login-container">
            <a href="login.php" class="btn-login <?= ($currentPage == 'login.php') ? 'active' : ''; ?>">
                Login
            </a>
        </li>
        <?php } ?>

        <?php if(isset($_SESSION['login'])){ ?>
        <li class="nav-right">
            <a href="#">
                👤 <?= $_SESSION['username']; ?>
            </a>
        </li>
        <li>
            <a href="logout.php">
                Logout
            </a>
        </li>
        <?php } ?>
    </ul>
</div>
