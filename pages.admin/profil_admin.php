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
    <title>Admin Booking</title>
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
        // Query sesuai struktur tabel booking, menambahkan jumlah_tiket
        $sql = "SELECT b.id_booking, b.nama_pengunjung, b.email, b.no_hp, b.tanggal_kunjungan, b.jumlah_tiket, t.nama AS tempat
                FROM booking_tiket b
                JOIN tempat_wisata t ON b.id_wisata = t.id
                ORDER BY b.tanggal_kunjungan DESC";

        $query = mysqli_query($koneksi, $sql);

        if($query) {
            if(mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)) {
                    echo '<div class="card">';
                    echo '<h3>'.htmlspecialchars($row['nama_pengunjung']).'</h3>';
                    echo '<p>Tempat Wisata '.htmlspecialchars($row['tempat']).'</p>';
                    echo '<p>Tanggal Kunjungan '.htmlspecialchars($row['tanggal_kunjungan']).'</p>';
                    echo '<p>Jumlah Tiket:</strong> '.htmlspecialchars($row['jumlah_tiket']).'</p>';
                    echo '<p>Email'.htmlspecialchars($row['email']).'</p>';
                    echo '<p>No HP'.htmlspecialchars($row['no_hp']).'</p>';
                    echo '</div>';
                }
            } else {
                echo '<p>Belum ada pengunjung yang booking.</p>';
            }
        } else {
            echo '<p>Error query: '.mysqli_error($koneksi).'</p>';
        }
        ?>
    </div>

</main>
</div>

<?php include '../include/footer.php'; ?>
</body>
</html>