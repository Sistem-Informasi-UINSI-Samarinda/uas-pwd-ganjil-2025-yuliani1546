<?php
session_start();
include '../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_booking = (int)$_POST['id_booking'];
    $nama       = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email      = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp      = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $id_wisata  = (int)$_POST['id_wisata'];
    $tanggal    = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $jumlah     = (int)$_POST['jumlah'];

    $sql = "UPDATE booking_tiket 
            SET nama_pengunjung='$nama', email='$email', no_hp='$no_hp',
                id_wisata='$id_wisata', tanggal_kunjungan='$tanggal', jumlah_tiket='$jumlah'
            WHERE id_booking='$id_booking'";

    if(mysqli_query($koneksi, $sql)) {
        // Redirect ke halaman edit lagi dengan parameter sukses
        header("Location: edit_booking.php?id=$id_booking&update=success");
        exit();
    } else {
        die("Gagal memperbarui booking: " . mysqli_error($koneksi));
    }
} else {
    die("Akses tidak valid.");
}
