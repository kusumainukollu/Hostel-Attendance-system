<?php
session_start();

// Check if the logged-in user is a warden
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'warden') {
    echo "<h3>Access Denied: Only wardens can view this page.</h3>";
    exit();
}

// Include DB connection
include 'db_config.php';
$date_filter = "";

if (isset($_GET['date_range']) && $_GET['date_range'] !== 'all') {
    $date_range = $_GET['date_range'];

    if ($date_range === 'today') {
        $today = date('Y-m-d');
        $date_filter = "WHERE DATE(submitted_at) = '$today'";
    } elseif ($date_range === 'last_week') {
        $last_week = date('Y-m-d', strtotime("-7 days"));
        $date_filter = "WHERE DATE(submitted_at) >= '$last_week'";
    } elseif ($date_range === 'last_month') {
        $last_month = date('Y-m-d', strtotime("-1 month"));
        $date_filter = "WHERE DATE(submitted_at) >= '$last_month'";
    }
}

$sql = "SELECT * FROM contact $date_filter ORDER BY submitted_at DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Queries</title>
    <style>
body {
    background: url("bits.jpg") no-repeat center center fixed;
    background-size: cover;
    color: black;

}

h2 {
    text-align: center;
    color: #343a40;
    margin-bottom: 30px;
}

table {
    width: 90%;
    margin: auto;
    border-collapse: collapse;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px rgb(71, 206, 234);
}

th {
    background-color:rgb(32, 65, 234);
    color: yellow;
    font-weight: 600;
}

tr:nth-child(even) {
    background-color: #f1f1f1;
}

tr:hover {
    background-color: #e9ecef;
}
</style>

</head>
<body>
    <h2 style="text-align:center;">Student Queries and Emergency Messages</h2>
    <form method="get">
    <label><strong>Filter by Date:</strong></label>
    <select name="date_range" onchange="this.form.submit()">
        <option value="all" <?= (isset($_GET['date_range']) && $_GET['date_range'] === 'all') ? 'selected' : '' ?>>All</option>
        <option value="today" <?= (isset($_GET['date_range']) && $_GET['date_range'] === 'today') ? 'selected' : '' ?>>Today</option>
        <option value="last_week" <?= (isset($_GET['date_range']) && $_GET['date_range'] === 'last_week') ? 'selected' : '' ?>>Last Week</option>
        <option value="last_month" <?= (isset($_GET['date_range']) && $_GET['date_range'] === 'last_month') ? 'selected' : '' ?>>Last Month</option>
    </select>
</form>

    <table>
        <tr>
        <th>Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Block</th>
<th>Room</th>
<th>Message</th>
<th>Submitted At</th>


        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['mobile'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['blockname'] . "</td>";
                echo "<td>" . $row['roomnumber'] . "</td>";
                echo "<td>" . $row['querymessage'] . "</td>";
                echo "<td>" . $row['submitted_at'] . "</td>";

                echo "</tr>";
            }
            

            
        } else {
            echo "<tr><td colspan='8'>No messages found.</td></tr>";
        }
        ?>

    </table>
    <button onclick="window.location.href='home.php'">🏠 Back to Home</button>

</body>
</html>
