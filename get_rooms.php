<?php
include 'db_config.php';

// Check if block is set
if (!isset($_GET['block'])) {
    echo json_encode(["error" => "Block parameter missing"]);
    exit;
}

$block = mysqli_real_escape_string($conn, $_GET['block']);

// Fetch distinct room numbers for the selected block
$query = "SELECT DISTINCT room_no FROM users WHERE block = '$block' AND room_no IS NOT NULL AND room_no <> '' ORDER BY room_no";
$result = mysqli_query($conn, $query);

$rooms = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rooms[] = $row;
}

echo json_encode($rooms);
