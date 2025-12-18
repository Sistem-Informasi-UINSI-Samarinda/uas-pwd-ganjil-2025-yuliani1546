<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <header class="header">
    <div class="header-left">
        <span class="material-icons">travel_explore</span>
    </div>

    <div class="header-right">
        <span class="material-icons">account_circle</span>
        <span><?= $_SESSION['username']; ?></span>
    </div>
</header>


