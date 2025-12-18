<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';
include 'include/header.php';
include 'include/sidebar.php';

?>
<!-- HERO -->
<section class="welcome-box" style="margin:30px">
    <h2>🌍 Selamat Datang di Web Wisata</h2>
    <p>Temukan destinasi wisata terbaik di Indonesia dan pesan tiket dengan mudah.</p>
</section>

<!-- DAFTAR WISATA -->
<div class="main">
    <h3 class="section-title">✨ Destinasi Populer</h3>

    <div class="wisata-container">
        <?php
        $q = mysqli_query($koneksi, "SELECT * FROM tempat_wisata");
        while($w = mysqli_fetch_assoc($q)){
        ?>
        <div class="wisata-item">
            <img src="assets/css/images/<?= $w['gambar']; ?>">
            <h3><?= $w['nama']; ?></h3>
            <p>📍 <?= $w['lokasi']; ?></p>
            <p class="harga">Rp <?= number_format($w['harga']); ?></p>
        </div>
        <?php } ?>
    </div>
</div>
<? include 'include/footer.php'; ?>
