<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- TOPBAR -->
<header class="topbar">
    <div class="logo">🌍 Web Wisata</div>
    <div class="user">
        👤 <?= $_SESSION['username']; ?>
    </div>
</header>

<div class="layout">

<!-- SIDEBAR -->
<!-- <aside class="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="data.php">Data Wisata</a>
    <a href="profil.php" class="active">Profil Admin</a>
    <a href="../logout.php" class="logout">Logout</a>
</aside> -->

<!-- MAIN -->
<main class="main">

    <h2>Informasi Web</h2>

    <div class="form-card">

        <div class="form-group">
            <label>Instagram</label>
            <input type="text" value="@webwisata" readonly>
        </div>

        <div class="form-group">
            <label>whatsapp</label>
            <input type="text" value="+62 823-5228-5302" readonly>
        </div>

        <div class="form-group">
            <label>tiktok</label>
            <input type="text" value="@webwisata" readonly>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" value="info@webwisata.com" readonly>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <input type="text" value="Jl. Wisata No.10, Kota Wisata" readonly>
        </div>

    </div>

</main>
</div>

</body>
</html>
<?php include '../include/footer.php'; ?>