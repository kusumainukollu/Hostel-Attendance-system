<?php
session_start();
$successMessage = '';
if (isset($_GET['success']) && $_GET['success'] === 'registered') {
    $successMessage = "🎉 Registration successful! Please log in.";
}

include("db_config.php");

// Check if the user is already logged in. If yes, we don't want to redirect to the home page immediately
// This ensures the login page stays open even after login
if (isset($_SESSION['username'])) {
    // We won't redirect to home here. This ensures the user stays on the login page
    // If you want to show a message that they are already logged in, you can add it here.
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Sanitize input to prevent SQL injection
    $username = htmlspecialchars($username);

    // Prepare and execute SQL query to fetch the user data based on username
    $sql = "SELECT student_id, username, password, role FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $row['password'])) {
            // Store session variables
            $_SESSION['student_id'] = $row['student_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // Redirect to home page after successful login
            header("Location: home.php");
            exit();
        } else {
            echo "<p style='color:red;'>Incorrect password.</p>";
        }
    } else {
        echo "<p style='color:red;'>User not found.</p>";
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vignan University - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br><br>
            <input type="submit" value="Login" class="button">
        </form>
        <button onclick="window.location.href='index.php'">🏠 Back to Home</button>

    </div>

</body>
</html>