<?php
session_start();
include '../config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$data = null;
if($id > 0){
    $query = "
        SELECT b.*, t.nama AS nama_wisata
        FROM booking_tiket b
        LEFT JOIN tempat_wisata t ON b.id_wisata = t.id_wisata
        WHERE b.id_booking = $id
        LIMIT 1
    ";
    $result = mysqli_query($koneksi, $query);
    if($result){
        $data = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking Berhasil</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="booking-page">
    <div class="booking-card">
        <h2>🎉 Booking Berhasil!</h2>

        <?php if($data): ?>
            <p>Terima kasih, <strong><?= htmlspecialchars($data['nama_pengunjung']); ?></strong>! Berikut detail booking Anda:</p>

            <ul>
                <li><strong>Email:</strong> <?= htmlspecialchars($data['email']); ?></li>
                <li><strong>No HP:</strong> <?= htmlspecialchars($data['no_hp']); ?></li>
                <li><strong>Wisata:</strong> <?= htmlspecialchars($data['nama_wisata']); ?></li>
                <li><strong>Tanggal Kunjungan:</strong> <?= htmlspecialchars($data['tanggal_kunjungan']); ?></li>
                <li><strong>Jumlah Tiket:</strong> <?= htmlspecialchars($data['jumlah_tiket']); ?></li>
            </ul>
        <?php else: ?>
            <p>Booking berhasil! Silakan cek data Anda di dashboard atau hubungi admin untuk detail.</p>
        <?php endif; ?>

        <a href="edit_booking.php?id=<?= $id ?>" class="btn-detail">Edit Booking Lagi</a>
        <a href="booking.php" class="btn-detail">Buat Booking Baru</a>
        <a href="dashboard.php" class="btn-detail">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
