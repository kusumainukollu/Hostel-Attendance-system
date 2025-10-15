<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'warden') {
    echo "<p style='color:red;'>Unauthorized access!</p>";
    exit();
}

require_once 'db_config.php'; // Ensure database connection

$attendance_data = null;
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['student_id'])) {
        $student_id = $_POST['student_id'];

        // Fetch student's attendance details
        $query = "SELECT date, status FROM attendance WHERE student_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $attendance_data = $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $error_message = "No attendance records found for Student ID: $student_id";
        }
    } else {
        $error_message = "Please enter a Student ID.";
    }
}
?>

<div class="container mt-4">
    <h2>View Attendance Report</h2>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="student_id" class="form-label">Enter Student ID:</label>
            <input type="text" class="form-control" id="student_id" name="student_id" required>
        </div>
        <button type="submit" class="btn btn-primary">View Report</button>
    </form>

    <?php if ($error_message): ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php endif; ?>

    <?php if ($attendance_data): ?>
        <h3 class="mt-4">Attendance Records for Student ID: <?php echo htmlspecialchars($student_id); ?></h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attendance_data as $record): ?>
                    
                    <tr>
                        <td><?php echo $record['date']; ?></td>
                        <td><?php echo strtolower($record['status']) === 'present' ? '✅ Present' : '❌ Absent'; ?></td>
                        </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
