<?php
session_start();
include('db_config.php');

if (!isset($_SESSION['role']) || (!isset($_SESSION['student_id']) && $_SESSION['role'] !== 'warden')) {
    echo "<script>alert('Session expired. Please log in again.'); window.location.href = 'login.php';</script>";
    exit();
}

$user_role = $_SESSION['role'];
$username = $_SESSION['username'];
$student_id = $_SESSION['student_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f8ff;
            margin: 0;
            padding: 0;
        }

        nav {
            background-color: #003366;
            padding: 12px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 10px;
            font-weight: bold;
            border-radius: 6px;
            transition: background 0.3s;
        }

        nav a:hover {
            background-color: #00509e;
        }

        .logout-btn {
            background-color: #cc0000;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
            text-align: center;
        }

        h1 {
            color: #003366;
            font-size: 28px;
        }

        h3 {
            color: #444;
        }

        p {
            font-size: 16px;
            color: #555;
        }

        .btn-home {
            margin-top: 30px;
            padding: 12px 25px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn-home:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<nav>
    <a href="hostels.php">🏠 Home</a>
    <a href="leave_request.php">📄 Leave Requests</a>
    <a href="logout.php" class="logout-btn">🚪 Logout</a>
</nav>

<div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
    <p>You are logged in as a <strong><?php echo htmlspecialchars($user_role); ?></strong>.</p>

    <?php if ($user_role == 'warden') { ?>
        <h3>Warden Dashboard</h3>
        <p>Manage student leave requests, queries, and mark attendance.</p>
    <?php } else { ?>
        <h3>Student Dashboard</h3>
        <p>Apply for leave, check your leave history, submit queries, and view attendance records.</p>
    <?php } ?>

    <button class="btn-home" onclick="window.location.href='home.php'">Back to Home</button>
</div>

</body>
</html>
