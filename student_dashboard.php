<?php
session_start();
include 'db_config.php';

$student_id = $_SESSION['student_id'];  // Assuming you're using student_id to identify the student

// Fetch attendance data for the student
$sql = "SELECT * FROM attendance WHERE student_id = ?";  // Use student_id instead of student_username
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_id);  // Bind the student_id parameter
$stmt->execute();

$result = $stmt->get_result();
$attendance = $result->fetch_all(MYSQLI_ASSOC);  // Fetch all records

?>

<h2>Your Attendance</h2>
<table>
    <tr>
        <th>Date</th>
        <th>Status</th>
    </tr>
    <?php foreach ($attendance as $record): ?>
    <tr>
        <td><?php echo $record['date']; ?></td>
        <td><?php echo $record['status']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Request Leave</h2>
<form method="post" action="request_leave.php">
    <label for="leave_date">Leave Date:</label>
    <input type="date" id="leave_date" name="leave_date" required><br><br>

    <label for="reason">Reason for Leave:</label><br>
    <textarea id="reason" name="reason" required></textarea><br><br>

    <button type="submit">Submit Leave Request</button>
</form>
