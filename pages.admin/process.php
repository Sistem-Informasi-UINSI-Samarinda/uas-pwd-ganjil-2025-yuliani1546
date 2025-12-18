<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include '../config/koneksi.php';

/* ================= DELETE DATA ================= */
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    // ambil gambar
    $q = mysqli_query($koneksi, "SELECT gambar FROM tempat_wisata WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);

    if ($data) {
        // hapus gambar jika ada
        if (!empty($data['gambar'])) {
            $path = "../assets/images/" . $data['gambar'];
            if (file_exists($path)) {
                unlink($path);
            }
        }

        // hapus data dari database
        mysqli_query($koneksi, "DELETE FROM tempat_wisata WHERE id='$id'");

        echo "<script>
            alert('Data wisata berhasil dihapus');
            window.location='data.php';
        </script>";
        exit();
    } else {
        echo "Data tidak ditemukan";
        exit();
    }

} else {
    echo "ID tidak dikirim";
    exit();
}
/* ================= END DELETE ================= */
