<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include('db_config.php');

if (!isset($_SESSION['warden_id'])) {
    header('Location: login.php');
    exit();
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['leave_id']) && isset($_POST['action'])) {
        $leave_id = intval($_POST['leave_id']);
        $action = $_POST['action']; // Approved or Rejected

        // Update leave request status
        $sqlUpdate = "UPDATE leave_requests SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sqlUpdate);
        $stmt->bind_param("si", $action, $leave_id);
        
        if ($stmt->execute()) {
            echo "<script>alert('Leave request updated successfully!'); window.location.href='hostels.php';</script>";
        } else {
            echo "<script>alert('Error updating leave request. Please try again.'); window.location.href='hostels.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid request.'); window.location.href='hostels.php';</script>";
    }
} else {
    echo "<script>alert('Invalid access.'); window.location.href='hostels.php';</script>";
}
?>
