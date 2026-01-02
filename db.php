<?php
$theme = $_COOKIE['theme'] ?? 'light';
?>

<?php
$conn = new mysqli("localhost", "root", "", "herald_db");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>