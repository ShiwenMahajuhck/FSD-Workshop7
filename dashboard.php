<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
}

$theme = $_COOKIE['theme'] ?? "light";
?>

<link rel="stylesheet" href="style.css">

<body class="<?= $theme ?>">
    <h2>Welcome <?= $_SESSION['student_name'] ?></h2>

    <a href="preference.php">Change Theme</a><br><br>
    <a href="logout.php">Logout</a>
</body>