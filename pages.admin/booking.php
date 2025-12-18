<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Booking Tiket</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="booking-page">
    <div class="booking-card">
        <h2>📝 Form Booking Tiket</h2>

        <form method="POST" action="proses_booking.php">

            <div class="form-group">
                <label>Nama Pengunjung</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" required>
            </div>

            <div class="form-group">
                <label>Pilih Wisata</label>
                <select name="id_wisata" required>
                    <option value="">-- Pilih --</option>
                    <?php
                    $wisata = mysqli_query($koneksi, "SELECT * FROM tempat_wisata");
                    while($w = mysqli_fetch_assoc($wisata)){
                    ?>
                        <option value="<?= $w['nama']; ?>"><?= $w['nama']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Kunjungan</label>
                <input type="date" name="tanggal" required>
            </div>

            <div class="form-group">
                <label>Jumlah Tiket</label>
                <input type="number" name="jumlah" min="1" required>
            </div>

            <button type="submit" class="btn-detail">Booking Sekarang</button>
        </form>
    </div>
</div>

</body>
</html>
