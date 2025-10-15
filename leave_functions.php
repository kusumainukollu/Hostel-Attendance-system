<?php
session_start();
include('db_config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'warden') {
    echo "<script>alert('Unauthorized access!'); window.location.href = 'hostels.php';</script>";
    exit();
}

$id = $_GET['id'];
$status = $_GET['status'];

$query = "UPDATE leave_requests SET status='$status' WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Leave request updated!'); window.location.href='hostels.php';</script>";
} else {
    echo "<script>alert('Error updating request!');</script>";
}
?>
