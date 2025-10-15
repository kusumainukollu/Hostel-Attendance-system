<?php
session_start();
include('db_config.php');

// Ensure user is logged in
if (!isset($_SESSION['student_id']) || !isset($_SESSION['role'])) {
    header('Location: login.php');
    exit();
}

// Identify role
$isWarden = $_SESSION['role'] === 'warden';
$student_id = $_SESSION['student_id'];


// Fetch leave requests
if ($isWarden) {
    // Warden sees all leave requests
    $query = "SELECT DISTINCT lr.student_id, u.username, u.block, u.room_no, 
                     lr.leave_type, lr.from_date, lr.to_date, lr.reason, lr.status, lr.applied_at 
              FROM leave_requests lr 
              JOIN users u ON lr.student_id = u.student_id 
              ORDER BY lr.applied_at DESC";

    $stmt = mysqli_prepare($conn, $query);
} else {
    // Student sees only their own leave history
    $query = "SELECT DISTINCT lr.student_id, u.username, u.block, u.room_no, 
                     lr.leave_type, lr.from_date, lr.to_date, lr.reason, lr.status, lr.applied_at 
              FROM leave_requests lr 
              JOIN users u ON lr.student_id = u.student_id 
              WHERE lr.student_id = ? 
              ORDER BY lr.applied_at DESC";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $student_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            background-color: #f9f9f9;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .pending {
            color: orange;
            font-weight: bold;
        }
        .approved {
            color: green;
            font-weight: bold;
        }
        .rejected {
            color: red;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Leave History</h2>
    <table>
        <tr>
            <th>Student ID</th>
            <th>Username</th>
            <th>Block</th>
            <th>Room No</th>
            <th>Leave Type</th>
            <th>From</th>
            <th>To</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Applied On</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['student_id']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['block']) ?></td>
            <td><?= htmlspecialchars($row['room_no']) ?></td>
            <td><?= htmlspecialchars($row['leave_type']) ?></td>
            <td><?= htmlspecialchars($row['from_date']) ?></td>
            <td><?= htmlspecialchars($row['to_date']) ?></td>
            <td><?= htmlspecialchars($row['reason']) ?></td>
            <td class="<?= strtolower($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></td>
            <td><?= htmlspecialchars($row['applied_at']) ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
