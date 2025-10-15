<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('db_config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'warden') {
    echo "<script>alert('You are not logged in as a warden. Please login again.'); window.location.href = 'login.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['attendance']) || !is_array($_POST['attendance'])) {
    echo "<script>alert('Unauthorized access! Please submit the form properly.'); window.location.href = 'mark_attendance.php';</script>";
    exit();
}

date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

// Check if attendance already marked for any of the selected students
$alreadyMarked = false;
foreach ($_POST['attendance'] as $student_id => $status) {
    $student_id = mysqli_real_escape_string($conn, $student_id);
    $checkQuery = "SELECT * FROM attendance WHERE student_id = '$student_id' AND date = '$date'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        $alreadyMarked = true;
        break;
    }
}

if ($alreadyMarked) {
    echo "<script>alert('Attendance has already been marked for today.'); window.location.href = 'mark_attendance.php';</script>";
    exit();
}

// If not marked yet, insert data
foreach ($_POST['attendance'] as $student_id => $status) {
    $student_id = mysqli_real_escape_string($conn, $student_id);
    $status = mysqli_real_escape_string($conn, $status);

    $insertQuery = "INSERT INTO attendance (student_id, date, status) 
                    VALUES ('$student_id', '$date', '$status')";

    if (!mysqli_query($conn, $insertQuery)) {
        error_log("MySQL Error: " . mysqli_error($conn));
        echo "<script>alert('Error while submitting attendance. Please try again.'); window.location.href = 'mark_attendance.php';</script>";
        exit();
    }
}

echo "<script>
        alert('Thank you! Attendance submitted successfully.');
        window.location.href = 'mark_attendance.php';
      </script>";
exit();
?>
