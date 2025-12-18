<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
include '../config/koneksi.php';
include '../include/header.php';
?>

<!-- TOPBAR -->
<header class="topbar">
    <div class="logo">🌍 Web Wisata</div>
    <div class="user">
        <span class="material-icons">account_circle</span>
        <?= $_SESSION['username']; ?>
    </div>
</header>

<!--LOYOUT-->
<div class= "layout">
    <!--SIDEBAR -->
    <?php include '../include/sidebar.php'; ?>

<!-- MAIN -->
<main class="main">

    <h2>📍 Data Tempat Wisata</h2>

    <div class="wisata-container">
        <?php
        $query = mysqli_query($koneksi,"SELECT * FROM tempat_wisata ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($query)){
        ?>
        <div class="wisata-item">

            <?php if(!empty($row['gambar'])){ ?>
                <img src="../assets/images/<?= $row['gambar']; ?>">
            <?php } else { ?>
                <img src="../assets/images/default.jpg">
            <?php } ?>

            <h3><?= $row['nama']; ?></h3>

            <p>
                <span class="material-icons">pin_drop</span>
                <?= $row['lokasi']; ?>
            </p>

            <p><?= substr($row['deskripsi'],0,90); ?></p>

        </div>
        <?php } ?>
    </div>

</main>
</div>
<?php include '../include/footer.php'; ?>
