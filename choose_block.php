<?php
session_start();
if ($_SESSION['role'] != 'warden') {
    // Redirect to login page if the user is not a warden
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // After selecting the block, redirect to mark_attendance.php
    $block = $_POST['block'];
    $_SESSION['block'] = $block; // Store selected block in session
    header("Location: mark_attendance.php"); // Redirect to attendance page
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Block</title>
</head>
<body>
    <h2>Select Block for Attendance</h2>
    <form method="POST">
        <label for="block">Assigned Block:</label>
        <select id="block" name="block" required>
            <option value="Delight">Delight</option>
            <option value="Elite">Elite</option>
            <option value="Priyadarshini">Priyadarshini</option>
        </select>
        <br><br>
        <input type="submit" value="Select Block" />
    </form>
</body>
</html>
