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
    <title>Profil Admin - Data Booking</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style_admin_booking.css">
</head>
<body>

<header class="topbar">
    <div class="logo">🌍 Web Wisata</div>
    <div class="user">
        <?php echo $_SESSION['username']; ?>
    </div>
</header>

<div class="layout">
<main class="main">

    <h2>Data Pengunjung yang Booking</h2>

    <div class="cards">
        <?php
        $sql = "SELECT b.id, b.nama_pemesan, t.nama AS tempat, b.tanggal, b.email
                FROM booking b
                JOIN tempat_wisata t ON b.tempat_id = t.id
                ORDER BY b.tanggal DESC";

        $query = mysqli_query($koneksi, $sql);

        if($query) { // cek query berhasil
            if(mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)) {
                    echo '<div class="card">';
                    echo '<h3>'.$row['nama_pemesan'].'</h3>';
                    echo '<p><strong>Tempat Wisata:</strong> '.$row['tempat'].'</p>';
                    echo '<p><strong>Tanggal:</strong> '.$row['tanggal'].'</p>';
                    echo '<p><strong>Email:</strong> '.$row['email'].'</p>';
                    echo '</div>';
                }
            } else {
                echo '<p>Belum ada pengunjung yang booking.</p>';
            }
        } else {
            echo '<p>Query error: '.mysqli_error($koneksi).'</p>';
        }
        ?>
    </div>

</main>
</div>

<?php include '../include/footer.php'; ?>
</body>
</html>