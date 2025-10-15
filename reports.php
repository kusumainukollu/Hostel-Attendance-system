<?php
include 'db_config.php';
session_start();

// Fetch current logged-in user role
$user_role = $_SESSION['role']; 

if ($user_role != "warden") {
    echo "You do not have permission to access this page.";
    exit();
}

if (isset($_GET['block_id'])) {
    $block_id = $_GET['block_id'];

    // Fetch attendance data for the block
    $sql = "SELECT student_id, COUNT(*) AS total_absent FROM attendance WHERE block_id = $block_id AND status = 'Absent' GROUP BY student_id";
    $result = $conn->query($sql);

    echo "<h2>Attendance Reports for Block ID: " . $block_id . "</h2>";
    echo "<h3>Absent Students</h3>";
    echo "<table>";
    echo "<tr><th>Student ID</th><th>Total Absences</th></tr>";

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['student_id'] . "</td>";
            echo "<td>" . $row['total_absent'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='2'>No absentee records found.</td></tr>";
    }
    echo "</table>";
} else {
    echo "Invalid block.";
    exit();
}
?>
