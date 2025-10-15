<?php
session_start();
include('db_config.php');

if (!isset($_SESSION['role']) || !isset($_SESSION['student_id'])) {
    echo "<script>alert('Session expired. Please log in again.'); window.location.href = 'login.php';</script>";
    exit();
}

$user_role = $_SESSION['role'];
$user_id = $_SESSION['student_id'];

// Fetch student info for display
if ($user_role === 'student') {
    $stmt = $conn->prepare("SELECT student_id, username, room_no FROM users WHERE student_id = ?");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Handle Apply Leave
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_leave'])) {
    $student_id = $_SESSION['student_id'];
$username = $student['username'];
$room_no = $student['room_no'];

    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $reason = $_POST['reason'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO leave_requests (student_id, username, room_no, from_date, to_date, reason, message, status, applied_at) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())");
    $stmt->bind_param("sssssss", $student_id, $username, $room_no, $from_date, $to_date, $reason, $message);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Leave request submitted successfully!'); window.location.href='leave_request.php';</script>";
    exit();
}

// Warden Approval/Rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $user_role === 'warden') {
    $leave_id = $_POST['leave_id'];
    $action = $_POST['action'];
    if (in_array($action, ['Approved', 'Rejected'])) {
        $stmt = $conn->prepare("UPDATE leave_requests SET status=? WHERE id=?");
        $stmt->bind_param("si", $action, $leave_id);
        $stmt->execute();
        $stmt->close();
    }
    echo "<script>window.location.href='leave_request.php';</script>";
    exit();
}

// Filter status
$status_filter = isset($_GET['status']) && in_array($_GET['status'], ['Pending', 'Approved', 'Rejected']) ? $_GET['status'] : '';
$where_clause = $status_filter ? " AND status='$status_filter'" : '';
// --- Date Filter Logic ---
$date_filter = "";
$today = date('Y-m-d');

if (isset($_GET['date_range'])) {
    $range = $_GET['date_range'];

    if ($range === 'today') {
        $date_filter = "AND DATE(applied_at) = '$today'";
    } elseif ($range === 'last_week') {
        $last_week = date('Y-m-d', strtotime('-7 days'));
        $date_filter = "AND DATE(applied_at) BETWEEN '$last_week' AND '$today'";
    } elseif ($range === 'last_month') {
        $last_month = date('Y-m-d', strtotime('-30 days'));
        $date_filter = "AND DATE(applied_at) BETWEEN '$last_month' AND '$today'";
    }
}

// Append the date filter to existing $where_clause
$where_clause .= " $date_filter";


// Fetch Leave Requests
if ($user_role === 'warden') {
    $query = "SELECT * FROM leave_requests WHERE 1 $where_clause ORDER BY applied_at DESC";
} else {
    $query = "SELECT * FROM leave_requests WHERE student_id = '$user_id' $where_clause ORDER BY applied_at DESC";
}
$result = mysqli_query($conn, $query);

// Fetch summary counts (for warden dashboard)
if ($user_role === 'warden') {
    $summary = [];
    $status_types = ['Total' => "", 'Pending' => "WHERE status='Pending'", 'Approved' => "WHERE status='Approved'", 'Rejected' => "WHERE status='Rejected'"];
    foreach ($status_types as $label => $condition) {
        $res = mysqli_query($conn, "SELECT COUNT(*) AS count FROM leave_requests $condition");
        $summary[$label] = mysqli_fetch_assoc($res)['count'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">



    <title>Leave Management</title>
    
        <style>
    body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #2c3e50; /* Nice dark blue-gray color */
    background-color: #f9fbfd;
}

    
}

h2, h3 {
    text-align: center;
    color:rgb(76, 229, 101);
    margin-bottom: 15px;
}

.container {
    max-width: 1200px;
    margin: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 12px 15px;
    text-align: center;
}

th {
    background: #2980b9;
    color: white;
    text-transform: uppercase;
    font-size: 14px;
}

tr:nth-child(even) {
    background-color:rgb(112, 204, 240);
}

tr:hover {
    background-color:rgb(101, 174, 231);
    transition: 0.3s;
}

.status-approved {
    background: #d4edda;
    color:rgb(87, 56, 21);
    padding: 5px 10px;
    border-radius: 20px;
    font-weight: bold;
}

.status-rejected {
    background: #f8d7da;
    color: #721c24;
    padding: 5px 10px;
    border-radius: 20px;
    font-weight: bold;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
    padding: 5px 10px;
    border-radius: 20px;
    font-weight: bold;
}

.btn {
    background-color: #3498db;
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #21618c;
}

.filters, .summary {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-bottom: 20px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.summary div {
    font-weight: bold;
    margin: 10px;
    font-size: 16px;
}
.student-details td:nth-child(2),
.student-details td:nth-child(3),
.student-details td:nth-child(4) {
    font-weight: bold;
    color: #1a5276; /* Deep blue */
    background-color: #e8f6f3;
    border-radius: 6px;
}
.highlight-student {
    font-weight: bold;
    color: #1a5276;
    background-color: #eaf2f8;
    border-radius: 6px;
}
.student-info-banner {
    background-color:rgb(73, 174, 229);
    padding: 15px;
    border-radius: 8px;
    font-weight: bold;
    color:rgb(52, 26, 220);
    font-size: 16px;
    text-align: center;
    margin-bottom: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}





form button[type="submit"],
form input[type="submit"] {
    background-color: #3498db;
    color: white;
    padding: 10px 20px;
    font-size: 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 15px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

form button[type="submit"]:hover,
form input[type="submit"]:hover {
    background-color: #21618c;
}


form {
    margin: 0;
}

</style>

</head>
<body>

<h2>Leave Request System</h2>

<?php if ($user_role === 'student') { ?>
    <h3>Apply for Leave</h3>
    <div class="student-info-banner">
    <p><b>Student ID:</b> <?= $student['student_id'] ?> | 
    <b>Name:</b> <?= $student['username'] ?> | 
    <b>Room:</b> <?= $student['room_no'] ?></p>
</div>

    
    <form method="post" class="form-section">
        <input type="hidden" name="apply_leave" value="1">
        
        <label>From:</label><br>
        <input type="date" name="from_date" required><br><br>

        <label>To:</label><br>
        <input type="date" name="to_date" required><br><br>

        <label>Reason:</label><br>
        <select name="reason" required>
            <option>Sick Leave</option>
            <option>Casual Leave</option>
            <option>Emergency Leave</option>
        </select><br><br>

        <label>Message:</label><br>
        <textarea name="message" rows="4" cols="50" required></textarea><br><br>

        <button type="submit">Submit</button>
    </form>
<?php } ?>


<!-- Warden Dashboard Summary -->
<?php if ($user_role === 'warden') { ?>
    <div class="summary">
        <h3>Summary</h3>
        <?php foreach ($summary as $type => $count) { echo "<div>$type: $count</div>"; } ?>
    </div>
<?php } ?>

<!-- Filters -->
<div class="filters">
    <form method="get" style="display:inline;">
        <label>Filter by Status:</label>
        <select name="status" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="Pending" <?= $status_filter === 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Approved" <?= $status_filter === 'Approved' ? 'selected' : '' ?>>Approved</option>
            <option value="Rejected" <?= $status_filter === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
        </select>

        &nbsp;&nbsp;

        <form method="get">
    <label>Filter by Date:</label>
    <select name="date_range" onchange="this.form.submit()">
        <option value="">All</option>
        <option value="today" <?= isset($_GET['date_range']) && $_GET['date_range'] === 'today' ? 'selected' : '' ?>>Today</option>
        <option value="last_week" <?= isset($_GET['date_range']) && $_GET['date_range'] === 'last_week' ? 'selected' : '' ?>>Last Week</option>
        <option value="last_month" <?= isset($_GET['date_range']) && $_GET['date_range'] === 'last_month' ? 'selected' : '' ?>>Last Month</option>
    </select>
</form>


    </form>

    <button onclick="exportCSV()">Export CSV</button>
</div>


<!-- Leave Table -->
<table id="leaveTable">
    <tr>
        <th>ID</th>
        <th>Student ID</th>
        <th>Name</th>
        <th>Room No</th>
        <th>From</th>
        <th>To</th>
        <th>Reason</th>
        <th>Message</th>
        <th>Status</th>
        <th>Applied At</th>
        <?php if ($user_role === 'warden') echo "<th>Action</th>"; ?>
    </tr>
    <?php
function getStatusColor($status) {
    switch ($status) {
        case 'Approved':
            return 'style="color: green; font-weight: bold;"';
        case 'Rejected':
            return 'style="color: red; font-weight: bold;"';
        case 'Pending':
            return 'style="color: orange; font-weight: bold;"';
        default:
            return '';
    }
}
?>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
    <td><?= $row['id'] ?></td>
<td class="highlight-student"><?= $row['student_id'] ?></td>
<td class="highlight-student"><?= $row['username'] ?></td>
<td class="highlight-student"><?= $row['room_no'] ?></td>
<td><?= $row['from_date'] ?></td>
<td><?= $row['to_date'] ?></td>
<td><?= $row['reason'] ?></td>
<td><?= $row['message'] ?></td>
<td class="status-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></td>


        <td><?= $row['applied_at'] ?></td>
        <?php if ($user_role === 'warden' && $row['status'] === 'Pending') { ?>
        <td>
            <form method="post" style="display:inline;">
                <input type="hidden" name="leave_id" value="<?= $row['id'] ?>">
                <button type="submit" name="action" value="Approved" class="btn">Approve</button>
                <button type="submit" name="action" value="Rejected" class="btn">Reject</button>
            </form>
        </td>
        <?php } elseif ($user_role === 'warden') echo "<td>-</td>"; ?>
    </tr>
    <?php } ?>
</table>

<!-- Export Script -->
<script>
function exportCSV() {
    let table = document.getElementById("leaveTable");
    let rows = Array.from(table.rows);
    let csv = rows.map(row => Array.from(row.cells).map(cell => `"${cell.innerText}"`).join(",")).join("\n");
    let blob = new Blob([csv], { type: "text/csv" });
    let a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "leave_requests.csv";
    a.click();
}
</script>
<div style="text-align: center; margin-top: 20px;">
    <button onclick="window.location.href='home.php'">🏠 Back to Home</button>
</div>

</body>
</html>
