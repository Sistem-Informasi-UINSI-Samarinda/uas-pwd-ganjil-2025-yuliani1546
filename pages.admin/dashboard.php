<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
include '../config/koneksi.php';

// hitung total wisata
$qTotal = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tempat_wisata");
$totalWisata = mysqli_fetch_assoc($qTotal)['total'];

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

<!-- MAIN CONTENT -->
 <main class= "main">

    <!-- WELCOME -->
    <div class="welcome-box">
        <h2>👋 Selamat Datang, <?= $_SESSION['username']; ?></h2>
        <p>Kelola data tempat wisata dengan tampilan yang rapi dan modern.</p>
    </div>

    <!-- STATISTIK -->
    <h3 class="section-title">📊 Statistik</h3>

    <div class="dashboard-cards">

        <?php
        $total = mysqli_fetch_assoc(
            mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tempat_wisata")
        );
        ?>

        <div class="card">
            <span class="material-icons card-icon">map</span>
            <div>
                <h4>Total Wisata</h4>
                <p><?= $total['total']; ?></p>
            </div>
        </div>

        <div class="card">
            <span class="material-icons card-icon">check_circle</span>
            <div>
                <h4>Wisata Aktif</h4>
                <p><?= $total['total']; ?></p>
            </div>
        </div>

        <div class="card">
            <span class="material-icons card-icon">place</span>
            <div>
                <h4>Lokasi</h4>
                <p>—</p>
            </div>
        </div>

        <div class="card">
            <span class="material-icons card-icon">admin_panel_settings</span>
            <div>
                <h4>Admin</h4>
                <p>1</p>
            </div>
        </div>

    </div>

</main>
</div>
<?php include '../include/footer.php'; ?>