<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
include '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tempat_wisata WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    echo "Data tidak ditemukan";
    exit();

}
include '../include/header.php';
include '../include/sidebar.php';
?>
    <!-- CONTENT -->
    <main class="content">

        <div class="card-detail">
            <h2><?= $data['nama']; ?></h2>

            <?php if($data['gambar']){ ?>
                <img src="../assets/images/<?= $data['gambar']; ?>" class="detail-img">
            <?php } ?>

            <div class="detail-info">
                <p><span class="material-icons">location_on</span> <?= $data['lokasi']; ?></p>
                <p><?= nl2br($data['deskripsi']); ?></p>
            </div>

            <div class="detail-actions">
                <a href="form.php?id=<?= $data['id']; ?>" class="btn btn-edit">
                    <span class="material-icons">edit</span> Edit
                </a>
                <a href="process.php?delete=<?= $data['id']; ?>"
   onclick="return confirm('Yakin ingin menghapus data ini?')"
   class="btn btn-delete">
   <span class="material-icons">delete</span> Hapus
</a>


                <a href="data.php" class="btn btn-back">
                    <span class="material-icons">arrow_back</span> Kembali
                </a>
            </div>
        </div>

    </main>
</div>

</body>
</html>
<? include '../include/footer.php'; ?>
