<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['user_role'])) {
    header('Location: login.php');
    exit();
}

$userRole = $_SESSION['user_role'];
$userId = $_SESSION['user_id'];

// Dashboard for Warden
if ($userRole === 'warden') {
    echo "<h2>Welcome Warden</h2>";
    echo "<a href='mark_attendance.php'>Mark Attendance</a><br>";
    echo "<a href='view_attendance.php'>View Attendance Records</a><br>";
    echo "<a href='student_report.php'>View Student Reports</a><br>";
}

// Dashboard for Student
elseif ($userRole === 'student') {
    echo "<h2>Welcome Student</h2>";
    
    // Fetch today's attendance status
    $today = date('Y-m-d');
    $query = "SELECT status FROM attendance WHERE student_id = ? AND date = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('is', $userId, $today);
    $stmt->execute();
    $stmt->bind_result($status);
    if ($stmt->fetch()) {
        echo "Today's Attendance: " . ($status === 'Present' ? '✅ Present' : '❌ Absent');
    } else {
        echo "Attendance not marked yet.";
    }
    $stmt->close();

    // Attendance percentage
    $totalQuery = "SELECT COUNT(*) FROM attendance WHERE student_id = ?";
    $presentQuery = "SELECT COUNT(*) FROM attendance WHERE student_id = ? AND status = 'Present'";

    $stmt = $conn->prepare($totalQuery);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->bind_result($totalDays);
    $stmt->fetch();
    $stmt->close();

    $stmt = $conn->prepare($presentQuery);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->bind_result($presentDays);
    $stmt->fetch();
    $stmt->close();

    if ($totalDays > 0) {
        $attendancePercentage = ($presentDays / $totalDays) * 100;
        echo "<p>Your Attendance Percentage: " . round($attendancePercentage, 2) . "%</p>";
    } else {
        echo "<p>No attendance records available.</p>";
    }
    
    echo "<a href='download_attendance.php'>Download Attendance Records</a>";
}

$conn->close();
?>
