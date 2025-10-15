<?php
session_start();
include('db_config.php'); // Ensure database connection

// Check if form data is received
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['student_id']) && !empty($_POST['status'])) {

        // Get form data
        $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);

        // Update query to change status
        $query = "UPDATE leave_requests SET status = ? WHERE student_id = ? AND status = 'Pending'";
        $stmt = mysqli_prepare($conn, $query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $status, $student_id);
            $execute = mysqli_stmt_execute($stmt);

            if ($execute) {
                echo "<script>alert('Leave request updated successfully!'); window.location.href = 'hostels.php';</script>";
            } else {
                echo "Error updating leave request: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "Database error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Invalid request. Missing data!'); window.location.href = 'hostels.php';</script>";
    }
} else {
    echo "<script>alert('Access denied.'); window.location.href = 'hostels.php';</script>";
}
?>
