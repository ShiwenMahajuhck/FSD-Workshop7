<?php
session_start();
include "db.php";

$error = "";

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT full_name, password_hash FROM students WHERE student_id = ?"
    );
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // 👇 USER NOT FOUND
    if ($result->num_rows === 0) {
        $error = "User not found, please register";
    } else {
        $row = $result->fetch_assoc();

        // 👇 PASSWORD CHECK
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['student_name'] = $row['full_name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Incorrect password";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body class="light">

<form method="POST">
    <h3>Login</h3>

    <?php if ($error): ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <input type="text" name="student_id" placeholder="Student ID" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>

    <p>
        Not registered?
        <a href="register.php">Register here</a>
    </p>
</form>

</body>
</html>