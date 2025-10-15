<?php
session_start();
include('db_config.php');

// Check if the user is logged in and has the warden role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'warden') {
    echo "<script>alert('Access denied! Only wardens can approve/reject leave requests.'); window.location.href = 'home.php';</script>";
    exit();
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['request_id'], $_POST['status'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status']; // Approved or Rejected

    // Update the leave request status in the database
    $query = "UPDATE leave_requests SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $request_id);

    if ($stmt->execute()) {
        echo "<script>alert('Leave request updated successfully!'); window.location.href = 'leave_request.php';</script>";
    } else {
        echo "<script>alert('Error updating leave request. Please try again.'); window.location.href = 'leave_request.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href = 'leave_request.php';</script>";
}
?>
