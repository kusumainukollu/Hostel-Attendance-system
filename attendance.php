<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('db_config.php');

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

$student_id = $_SESSION['student_id'];
$today = date('Y-m-d');

// Fetch student name
$sqlUser = "SELECT username FROM users WHERE student_id = ?";
$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bind_param("s", $student_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$userData = $resultUser->fetch_assoc();
$studentName = $userData['username'] ?? 'Unknown';

// Fetch today's attendance
$sqlToday = "SELECT status FROM attendance WHERE date = ? AND student_id = ?";
$stmtToday = $conn->prepare($sqlToday);
$stmtToday->bind_param("ss", $today, $student_id);
$stmtToday->execute();
$resultToday = $stmtToday->get_result();
$rowToday = $resultToday->fetch_assoc();

$todayAttendance = "Not Marked";
if ($rowToday) {
    $todayAttendance = ($rowToday['status'] == 'Present') ? "Present ✅" : "Absent ❌";
}

// Fetch total attendance for percentage calculation
$sqlTotal = "SELECT COUNT(*) AS total_days, 
                    SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) AS present_days 
             FROM attendance 
             WHERE student_id = ?";
$stmtTotal = $conn->prepare($sqlTotal);
$stmtTotal->bind_param("s", $student_id);
$stmtTotal->execute();
$resultTotal = $stmtTotal->get_result();
$rowTotal = $resultTotal->fetch_assoc();

$totalDays = $rowTotal['total_days'] ?: 1; // Avoid division by zero
$presentDays = $rowTotal['present_days'] ?? 0;

// Calculate attendance percentage
$attendancePercentage = round(($presentDays / $totalDays) * 100, 2);

// Fetch weekly attendance (Mon-Sun for Pie Chart)
$weekDays = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
$weeklyData = array_fill_keys($weekDays, 0);

$startOfWeek = date('Y-m-d', strtotime('monday this week'));

$sqlWeekly = "SELECT DATE_FORMAT(date, '%a') as day, status 
              FROM attendance 
              WHERE date >= ? AND student_id = ?";
$stmtWeekly = $conn->prepare($sqlWeekly);
$stmtWeekly->bind_param("ss", $startOfWeek, $student_id);
$stmtWeekly->execute();
$resultWeekly = $stmtWeekly->get_result();

$presentCount = 0;
$absentCount = 0;

while ($row = $resultWeekly->fetch_assoc()) {
    if ($row['status'] == 'Present') {
        $presentCount++;
    } else {
        $absentCount++;
    }
}
$weeklyPieData = json_encode([$presentCount, $absentCount]);

// Fetch monthly attendance (Last 30 days for Bar Chart)
$sqlMonthly = "SELECT DATE_FORMAT(date, '%Y-%m-%d') as day, COUNT(*) as count 
               FROM attendance 
               WHERE date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND student_id = ?
               GROUP BY day";
$stmtMonthly = $conn->prepare($sqlMonthly);
$stmtMonthly->bind_param("s", $student_id);
$stmtMonthly->execute();
$resultMonthly = $stmtMonthly->get_result();

$monthlyData = [];
while ($row = $resultMonthly->fetch_assoc()) {
    $monthlyData[$row['day']] = $row['count'];
}
$monthlyBarData = json_encode($monthlyData);

// Fetch daily attendance records (Latest 10 Days for Table)
$sqlDaily = "SELECT date, status FROM attendance 
             WHERE student_id = ? 
             ORDER BY date DESC";
$stmtDaily = $conn->prepare($sqlDaily);
$stmtDaily->bind_param("s", $student_id);
$stmtDaily->execute();
$resultDaily = $stmtDaily->get_result();

$dailyRecords = [];
while ($row = $resultDaily->fetch_assoc()) {
    $dailyRecords[] = $row;
}

// Close prepared statements
$stmtUser->close();
$stmtToday->close();
$stmtTotal->close();
$stmtWeekly->close();
$stmtMonthly->close();
$stmtDaily->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance Report</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    .chart-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        max-width: 600px; /* Reduce max width */
        margin: auto;
    }
    canvas {
        width: 250px !important; /* Reduced width */
        height: 180px !important; /* Reduced height */
    }
</style>

<script>
    // Pie Chart for Attendance
    var ctx1 = document.getElementById('pieChart').getContext('2d');
    var pieData = <?= json_encode($studentAttendanceReport['pieChartData'] ?? ['Present' => 0, 'Absent' => 0]) ?>;
    
    new Chart(ctx1, {
        type: 'pie',
        data: {
            labels: Object.keys(pieData),
            datasets: [{
                data: Object.values(pieData),
                backgroundColor: ['#4CAF50', '#FF6347']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 1.5, /* Reduces overall size */
            plugins: {
                legend: { labels: { font: { size: 10 } } } /* Smaller legend */
            }
        }
    });

    // Bar Chart for Last 7 Days Attendance
    var ctx2 = document.getElementById('barChart').getContext('2d');
    var weeklyData = <?= json_encode($studentAttendanceReport['weeklyBarData'] ?? ["Sun" => 0, "Mon" => 0, "Tue" => 0, "Wed" => 0, "Thu" => 0, "Fri" => 0, "Sat" => 0]) ?>;

    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: Object.keys(weeklyData),
            datasets: [{
                label: 'Last 7 Days',
                data: Object.values(weeklyData),
                backgroundColor: '#4CAF50'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 2, /* Makes bar chart smaller */
            scales: {
                y: { beginAtZero: true, ticks: { font: { size: 10 } } },
                x: { ticks: { font: { size: 10 } } }
            },
            plugins: {
                legend: { labels: { font: { size: 10 } } }
            }
        }
    });
</script>

</body>
</html>
