<?php
session_start();
include '../config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0) die("Booking tidak valid.");

$q = mysqli_query($koneksi, "SELECT * FROM booking_tiket WHERE id_booking='$id'");
$data = mysqli_fetch_assoc($q);
if(!$data) die("Booking tidak ditemukan.");

$wisata_list = mysqli_query($koneksi, "SELECT * FROM tempat_wisata");

// Cek apakah ada update sukses
$update_sukses = isset($_GET['update']) && $_GET['update'] === 'success';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="booking-page">
    <div class="booking-card">
        <h2>✏️ Edit Booking Tiket</h2>

        <?php if($update_sukses): ?>
            <p style="color:green; font-weight:bold;">✅ Booking berhasil diperbarui!</p>
        <?php endif; ?>

        <form method="POST" action="proses_edit_booking.php">
            <input type="hidden" name="id_booking" value="<?= $data['id_booking'] ?>">

            <div class="form-group">
                <label>Nama Pengunjung</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($data['nama_pengunjung']) ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>" required>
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
                <input type="date" name="tanggal" value="<?= $data['tanggal_kunjungan'] ?>" required>
            </div>

            <div class="form-group">
                <label>Jumlah Tiket</label>
                <input type="number" name="jumlah" min="1" value="<?= $data['jumlah_tiket'] ?>" required>
            </div>

            <div class="form-actions">
                 <button type="submit" class="btn-detail">Update Booking</button>
                 <a href="dashboard.php" class="btn-detail">Kembali Ke Dashboard</a>
            </div>

        </form>
    </div>
</div>
</body>
</html>
