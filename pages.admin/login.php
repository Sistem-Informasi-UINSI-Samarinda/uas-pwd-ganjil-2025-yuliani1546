<?php
session_start();
include '../config/koneksi.php'; // pastikan file ini berisi $conn

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Eksekusi query
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password' LIMIT 1"
    );

    // Cek jika query error
    if (!$query) {
        die("Query Error: " . mysqli_error($koneksi));
    }

    // Cek apakah user ditemukan
    if (mysqli_num_rows($query) == 1) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Login gagal! Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <main style="padding:50px; text-align:center;">
        <h1>Login Admin</h1>

        <?php 
        if (isset($error)) {
            echo '<p style="color:red;">'.$error.'</p>';
        }
        ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit" name="login">
                <span class="material-icons">login</span> Login
            </button>
        </form>
    </main>
</body>
</html>
