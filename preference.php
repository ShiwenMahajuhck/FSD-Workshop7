<?php
$currentTheme = $_COOKIE['theme'] ?? "light";

if (isset($_POST['theme'])) {
    setcookie("theme", $_POST['theme'], time() + 86400 * 30);
    header("Location: dashboard.php");
}
?>

<link rel="stylesheet" href="style.css">

<form method="POST">
    <h2>Theme Preference</h2>

    <select name="theme">
        <option value="light" <?= $currentTheme == "light" ? "selected" : "" ?>>
            Light Mode
        </option>
        <option value="dark" <?= $currentTheme == "dark" ? "selected" : "" ?>>
            Dark Mode
        </option>
    </select>

    <button>Save</button>
</form>