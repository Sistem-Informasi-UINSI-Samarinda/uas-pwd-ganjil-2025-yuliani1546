<?php
session_start();
include '../config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id == 0){
    die("Booking tidak valid.");
}

// Ambil data terbaru booking + nama wisata
$q = mysqli_query($koneksi, "
    SELECT b.*, t.nama AS nama_wisata
    FROM booking_tiket b
    LEFT JOIN tempat_wisata t ON b.id_wisata = t.id_wisata
    WHERE b.id_booking='$id'
");
$data = mysqli_fetch_assoc($q);
if(!$data){
    die("Booking tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking Berhasil Diubah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="booking-page">
    <div class="booking-card">
        <h2>🎉 Booking Berhasil Diubah!</h2>
        <p>Terima kasih, <strong><?= htmlspecialchars($data['nama_pengunjung']); ?></strong>! Berikut detail booking terbaru Anda:</p>

        <ul>
            <li><strong>Email:</strong> <?= htmlspecialchars($data['email']); ?></li>
            <li><strong>No HP:</strong> <?= htmlspecialchars($data['no_hp']); ?></li>
            <li><strong>Wisata:</strong> <?= htmlspecialchars($data['nama_wisata']); ?></li>
            <li><strong>Tanggal Kunjungan:</strong> <?= htmlspecialchars($data['tanggal_kunjungan']); ?></li>
            <li><strong>Jumlah Tiket:</strong> <?= htmlspecialchars($data['jumlah_tiket']); ?></li>
        </ul>

        <a href="edit_booking.php?id=<?= $data['id_booking'] ?>" class="btn-detail">Ubah Lagi</a>
        <a href="booking.php" class="btn-detail">Buat Booking Baru</a>
    </div>
</div>

</body>
</html>
