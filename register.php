<?php
include "db.php";

if (isset($_POST['register'])) {
    $id = $_POST['student_id'];
    $name = $_POST['full_name'];
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        "INSERT INTO students (student_id, full_name, password_hash)
         VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $id, $name, $pass);

    if ($stmt->execute()) {
        header("Location: login.php");
    }
}
?>

<link rel="stylesheet" href="style.css">

<form method="POST">
    <h2>Register</h2>
    <input name="student_id" placeholder="Student ID" required>
    <input name="full_name" placeholder="Full Name" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Register</button>
</form>