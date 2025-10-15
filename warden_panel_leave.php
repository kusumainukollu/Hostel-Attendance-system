<?php
session_start();
include('db.php');

if ($_SESSION['role'] !== 'warden') {
    echo "Access Denied.";
    exit();
}

// Approve or reject actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'approve') {
        $query = "UPDATE leave_requests SET status='Approved' WHERE id=$id";
    } elseif ($action == 'reject') {
        $query = "UPDATE leave_requests SET status='Rejected' WHERE id=$id";
    }
    mysqli_query($conn, $query);
    header("Location: warden_leave_approval.php"); // refresh after action
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Warden Leave Approvals</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
        }
        h2 {
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table, th, td {
            border: 1px solid #444;
            padding: 8px;
        }
        .btn {
            padding: 4px 10px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
        }
        .approve {
            background-color: green;
        }
        .reject {
            background-color: red;
        }
        .status {
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Warden Panel - Leave Request Approvals</h2>

<table>
    <tr>
        <th>Student ID</th>
        <th>Username</th>
        <th>Room No</th>
        <th>From</th>
        <th>To</th>
        <th>Reason</th>
        <th>Message</th>
        <th>Status</th>
        <th>Applied At</th>
        <th>Action</th>
    </tr>
    <?php
    $query = "SELECT * FROM leave_requests ORDER BY applied_at DESC";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['student_id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['room_no']}</td>
                <td>{$row['from_date']}</td>
                <td>{$row['to_date']}</td>
                <td>{$row['leave_type']}</td>
                <td>{$row['message']}</td>
                <td class='status'>{$row['status']}</td>
                <td>{$row['applied_at']}</td>
                <td>";
        
        if ($row['status'] == 'Applied' || $row['status'] == 'Pending') {
            echo "<a class='btn approve' href='?action=approve&id={$row['id']}'>Approve</a> 
                  <a class='btn reject' href='?action=reject&id={$row['id']}'>Reject</a>";
        } else {
            echo "-";
        }

        echo "</td></tr>";
    }
    ?>
</table>

</body>
</html>
