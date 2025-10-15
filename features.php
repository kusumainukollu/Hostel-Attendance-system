<?php
session_start();
include 'db_config.php';

// Check user role
$userRole = $_SESSION['role'] ?? null;
if ($userRole !== 'warden' && $userRole !== 'student') {
    header("Location: login.php");
    exit();
}

// Fetch blocks dynamically for warden
if ($userRole === 'warden') {
    $query = "SELECT DISTINCT block FROM users";
    $result = mysqli_query($conn, $query);
    $blocks = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $blocks[] = $row['block'];
    }
}

// Handle attendance marking for wardens
if ($userRole === 'warden' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendance'])) {
    foreach ($_POST['attendance'] as $studentId => $status) {
        $date = $_POST['date'];
        $insertSql = "INSERT INTO attendance (student_id, status, date) VALUES ('$studentId', '$status', '$date')
                      ON DUPLICATE KEY UPDATE status='$status';";
        mysqli_query($conn, $insertSql);
    }
    echo "<script>alert('Attendance submitted successfully!');</script>";
}
// Handle student attendance report
$studentAttendanceReport = null;
if ($userRole === 'student') {
    $student_id = $_SESSION['student_id']; 
    $today = date('Y-m-d');

    // Fetch student name
    $sqlStudent = "SELECT username FROM users WHERE student_id = '$student_id'";
    $resultStudent = mysqli_query($conn, $sqlStudent);
    $rowStudent = mysqli_fetch_assoc($resultStudent);
    $studentName = $rowStudent['username'] ?? 'Unknown';

    $sqlToday = "SELECT status FROM attendance WHERE date = '$today' AND student_id = '$student_id'";
    $resultToday = mysqli_query($conn, $sqlToday);
    $rowToday = mysqli_fetch_assoc($resultToday);

    $todayAttendance = "Not Marked";
    if ($rowToday) {
        $todayAttendance = ($rowToday['status'] == 'Present') ? "Present ✅" : "Absent ❌";
    }

    $sqlTotal = "SELECT COUNT(*) AS total_days, 
                        SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) AS present_days 
                 FROM attendance 
                 WHERE student_id = '$student_id'";
    $resultTotal = mysqli_query($conn, $sqlTotal);
    $rowTotal = mysqli_fetch_assoc($resultTotal);

    $totalDays = $rowTotal['total_days'] ?: 1;
    $presentDays = $rowTotal['present_days'] ?? 0;
    $attendancePercentage = round(($presentDays / $totalDays) * 100, 2);

    $sqlMonthly = "SELECT status, COUNT(*) as count 
                   FROM attendance 
                   WHERE MONTH(date) = MONTH(CURRENT_DATE()) AND student_id = '$student_id'
                   GROUP BY status";
    $resultMonthly = mysqli_query($conn, $sqlMonthly);

    $presentCount = 0;
    $absentCount = 0;
    while ($row = mysqli_fetch_assoc($resultMonthly)) {
        if ($row['status'] == 'Present') {
            $presentCount = $row['count'];
        } else {
            $absentCount = $row['count'];
        }
    }

    $pieChartData = json_encode(['Present' => $presentCount, 'Absent' => $absentCount]);

    $daysOfWeek = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
    $weeklyData = array_fill_keys($daysOfWeek, 0);

    $sqlWeekly = "SELECT DATE_FORMAT(date, '%a') as day, status 
                  FROM attendance 
                  WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) 
                    AND student_id = '$student_id'";
    $resultWeekly = mysqli_query($conn, $sqlWeekly);

    while ($row = mysqli_fetch_assoc($resultWeekly)) {
        $weeklyData[$row['day']] = ($row['status'] == 'Present') ? 1 : 0;
    }

    $weeklyBarData = json_encode($weeklyData);

    $studentAttendanceReport = [
        'studentName' => $studentName,
        'todayAttendance' => $todayAttendance,
        'attendancePercentage' => $attendancePercentage,
        'pieChartData' => $pieChartData,
        'weeklyBarData' => $weeklyBarData,
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<style>
    body {
        background: url("bits.jpg") no-repeat center center fixed;
    background-size: cover;
    color: black;
    }

    h2, h3 {
        color: #2c3e50;
        text-align: center;
    }

    form {
        background: #faf6f6ff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        max-width: 1000px;
        margin: 0 auto 30px;
    }

    label {
        margin-right: 10px;
        font-weight: bold;
    }

    select {
        padding: 8px 12px;
        margin: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background: #faf7f7ff;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 12px;
        text-align: center;
    }

    th {
        background-color: #4CAF50;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f7f2f2ff;
    }

    tr:hover {
        background-color: #f7fcf9ff;
    }

    input[type="checkbox"] {
        transform: scale(1.2);
    }

    button {
        margin-top: 20px;
        padding: 12px 25px;
        border: none;
        background: #4CAF50;
        color: white;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background: #45a049;
    }

    .chart-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 20px;
    }

    canvas {
        background: white;
        border-radius: 12px;
        padding: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .back-home {
        text-align: center;
        margin-top: 30px;
    }

    .back-home button {
        background: #3498db;
    }

    .back-home button:hover {
        background: #2980b9;
    }

    .download-btn {
        margin: 30px auto;
        display: block;
        padding: 10px 20px;
        background: #e67e22;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .download-btn:hover {
        background: #d35400;
    }

</style>


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php if ($userRole === 'warden'): ?>
    <title>Mark Attendance</title>
    

    <script>
       function fetchRooms(block) {
    if (block) {
        fetch('get_rooms.php?block=' + block)
            .then(response => response.json())
            .then(data => {
                let roomSelect = document.getElementById('roomSelect');
                roomSelect.innerHTML = '<option value="">Select Room</option>';
                
                if (data.error) {
                    console.error(data.error);
                    alert(data.error);
                } else {
                    data.forEach(room => {
                        roomSelect.innerHTML += `<option value="${room.room_no}">Room ${room.room_no}</option>`;
                    });
                }
            })
            .catch(error => console.error('Error fetching rooms:', error));
    }
}


        function fetchStudents() {
            let block = document.getElementById('blockSelect').value;
            let room = document.getElementById('roomSelect').value;
            
            if (block && room) {
                fetch('get_students.php?block=' + block + '&room=' + room)
                    .then(response => response.json())
                    .then(data => {
                        let studentList = document.getElementById('studentList');
                        studentList.innerHTML = ''; // Clear previous data

                        if (data.length === 0) {
                            studentList.innerHTML = '<tr><td colspan="5">No students found for this room.</td></tr>';
                        } else {
                            data.forEach(student => {
                                let row = document.createElement("tr");
                                row.innerHTML = `
                                    <td>${student.student_id}</td>
                                    <td>${student.username}</td>
                                    <td>${student.room_no}</td>
                                    <td>
                                        <input type="checkbox" name="attendance[${student.student_id}]" value="Present" class="present-checkbox" onchange="toggleCheckbox(this)">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="attendance[${student.student_id}]" value="Absent" class="absent-checkbox" onchange="toggleCheckbox(this)">
                                    </td>
                                `;
                                studentList.appendChild(row);
                            });
                        }
                    })
                    .catch(error => console.error('Error fetching students:', error));
            }
        }

        function toggleCheckbox(clickedCheckbox) {
            let row = clickedCheckbox.closest("tr");
            let checkboxes = row.querySelectorAll("input[type='checkbox']");
            
            checkboxes.forEach(checkbox => {
                if (checkbox !== clickedCheckbox) {
                    checkbox.checked = false;
                }
            });
        }

        function validateAttendance(event) {
            let rows = document.querySelectorAll("#studentList tr");
            let allMarked = true;

            rows.forEach(row => {
                let present = row.querySelector(".present-checkbox").checked;
                let absent = row.querySelector(".absent-checkbox").checked;

                if (!present && !absent) {
                    allMarked = false;
                }
            });

            if (!allMarked) {
                alert("Please mark attendance for all students before submitting.");
                event.preventDefault();
            }
        }
    </script>
</head>
<body>
    <h2>Mark Attendance</h2>
    <form action="submit_attendance.php" method="POST" onsubmit="validateAttendance(event)">
        <label for="blockSelect">Select Block:</label>
        <select id="blockSelect" name="block" onchange="fetchRooms(this.value)" required>
            <option value="">Select Block</option>
            <?php foreach ($blocks as $block) { echo "<option value='$block'>$block</option>"; } ?>
        </select>
        
        <label for="roomSelect">Select Room:</label>
        <select id="roomSelect" name="room" onchange="fetchStudents()" required>
            <option value="">Select Room</option>
        </select>
        
        <h3>Date: <?php echo date("Y-m-d"); ?></h3>
        <input type="hidden" name="date" value="<?php echo date("Y-m-d"); ?>">

        <table border="1">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Room No</th>
                    <th>Present</th>
                    <th>Absent</th>
                </tr>
            </thead>
            <tbody id="studentList">
            </tbody>
        </table>
        
        <button type="submit">Submit Attendance</button>
    </form>
<?php elseif ($userRole === 'student'): ?>
    <h2>Student Attendance Report</h2>
    <p><strong>Student ID:</strong> <?= htmlspecialchars($student_id ?? 'Unknown') ?></p>
    <p><strong>Student Name:</strong> <?= htmlspecialchars($studentName ?? 'Unknown') ?></p>
<p><strong>Today's Attendance:</strong> <?= htmlspecialchars($studentAttendanceReport['todayAttendance'] ?? 'Not Marked') ?></p>
<p><strong>Total Attendance Percentage:</strong> <?= htmlspecialchars($studentAttendanceReport['attendancePercentage'] ?? 0) ?>%</p>

    <div style="display: flex; justify-content: center; align-items: center; flex-direction: column; height: auto;">
    <div style="width: 350px; height: 350px;">
        <canvas id="pieChart"></canvas>
    </div>

    <div style="width: 350px; height: 300px; margin-top: 80px;">
        <canvas id="barChart"></canvas>
    </div>
</div>


    <script>
    // Pie Chart
   // Pie Chart
// Pie Chart
var ctx1 = document.getElementById('pieChart').getContext('2d');
var pieData = <?= $studentAttendanceReport['pieChartData'] ?? json_encode(['Present' => 0, 'Absent' => 0]) ?>;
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
        maintainAspectRatio: false,  // This allows resizing
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Bar Chart
var ctx2 = document.getElementById('barChart').getContext('2d');
var weeklyData = <?= $studentAttendanceReport['weeklyBarData'] ?? json_encode(["Sun"=>0, "Mon"=>0, "Tue"=>0, "Wed"=>0, "Thu"=>0, "Fri"=>0, "Sat"=>0]) ?>;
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
        scales: {
            y: { beginAtZero: true }
        },
        plugins: {
            legend: { display: false }
        }
    }
});

    </script>

<?php endif; ?>

<div style="text-align: center; margin-top: 20px;">
    <button onclick="window.location.href='home.php'">🏠 Back to Home</button>
</div>

</body>
</html>


<?php
if ($userRole === 'student') {
    // Fetch student attendance records
    $sqlAttendanceRecords = "SELECT date, status FROM attendance WHERE student_id = '$student_id' ORDER BY date DESC";
    $resultAttendanceRecords = mysqli_query($conn, $sqlAttendanceRecords);
    $attendanceRecords = mysqli_fetch_all($resultAttendanceRecords, MYSQLI_ASSOC);
}
?>

<?php if ($userRole === 'student' && !empty($attendanceRecords)): ?>
    <h3 style="margin-top: 50px;">📅 Attendance Records</h3>
    <table border="1" style="width: 100%; text-align: center; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="padding: 10px; background: #ddd;">Date</th>
                <th style="padding: 10px; background: #ddd;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($attendanceRecords as $record): ?>
                <tr>
                    <td style="padding: 8px;"><?= htmlspecialchars($record['date']) ?></td>
                    <td style="padding: 8px; font-weight: bold; <?= $record['status'] == 'Present' ? 'color: green;' : 'color: red;' ?>">
                        <?= $record['status'] == 'Present' ? "✅ Present" : "❌ Absent" ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <button onclick="downloadCSV()" style="margin-top: 20px; padding: 10px 15px; background: #4CAF50; color: white; border: none; cursor: pointer;">📥 Download Attendance Records</button>

    <script>
    function downloadCSV() {
        let csvContent = "data:text/csv;charset=utf-8,Date,Status\n";

        // PHP will echo the rows as JavaScript array elements
        let attendanceData = [
            <?php foreach ($attendanceRecords as $record): ?>
                ["\"<?= $record['date'] ?>\"", "<?= $record['status'] ?>"],
            <?php endforeach; ?>
        ];

        // Convert array to CSV format
        attendanceData.forEach(row => {
            csvContent += row.join(",") + "\n";
        });

        let encodedUri = encodeURI(csvContent);
        let link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "attendance_records.csv");
        document.body.appendChild(link);
        link.click();
    }
</script>



<?php endif; ?>
