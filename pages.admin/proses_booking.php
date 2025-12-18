<?php
session_start();
include '../config/koneksi.php';

// Ambil data dari form
$nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email     = mysqli_real_escape_string($koneksi, $_POST['email']);
$no_hp     = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
$id_wisata = mysqli_real_escape_string($koneksi, $_POST['id_wisata']);
$tanggal   = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
$jumlah    = mysqli_real_escape_string($koneksi, $_POST['jumlah']);

// Validasi
if(empty($nama) || empty($email) || empty($no_hp) || empty($id_wisata) || empty($tanggal) || empty($jumlah)){
    die("Form tidak lengkap.");
}

// Simpan ke database
$sql = "INSERT INTO booking_tiket 
(nama_pengunjung, email, no_hp, id_wisata, tanggal_kunjungan, jumlah_tiket)
VALUES 
('$nama', '$email', '$no_hp', '$id_wisata', '$tanggal', '$jumlah')";

if(mysqli_query($koneksi, $sql)){
    // Ambil ID booking terakhir
    $id_booking = mysqli_insert_id($koneksi);
    // Redirect ke halaman sukses_booking.php dengan ID
    header("Location: sukses_booking.php?id=$id_booking");
    exit();
} else {
    echo "ID booking terakhir: $id_booking"; exit();
    die("Gagal menyimpan booking: " . mysqli_error($koneksi));
}
