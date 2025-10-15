<?php
session_start();
include('db_config.php');

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_SESSION['student_id'];
    $username = $_SESSION['username'];
    $block = $_SESSION['block'];
    $room_no = $_SESSION['room_no'];
    $leave_type = $_POST['leave_type'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $reason = $_POST['reason'];

    $sql = "INSERT INTO leave_requests (student_id, username, block, room_no, leave_type, from_date, to_date, reason) 
            VALUES ('$student_id', '$username', '$block', '$room_no', '$leave_type', '$from_date', '$to_date', '$reason')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Leave request submitted successfully!'); window.location.href='leave_history.php';</script>";
    } else {
        echo "<script>alert('Error submitting request');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Apply for Leave</title>
</head>
<body>
    <h2>Apply for Leave</h2>
    <form method="post">
        <label>Leave Type:</label>
        <select name="leave_type" required>
            <option value="Sick Leave">Sick Leave</option>
            <option value="Personal Leave">Personal Leave</option>
            <option value="Vacation">Vacation</option>
        </select>
        <br>
        <label>From Date:</label>
        <input type="date" name="from_date" required>
        <br>
        <label>To Date:</label>
        <input type="date" name="to_date" required>
        <br>
        <label>Reason:</label>
        <textarea name="reason" required></textarea>
        <br>
        <input type="submit" value="Submit Leave Request">
    </form>
</body>
</html>
