<?php
include 'db_config.php';

if (isset($_GET['block']) && isset($_GET['room'])) {
    $block = mysqli_real_escape_string($conn, $_GET['block']);
    $room = mysqli_real_escape_string($conn, $_GET['room']);

    $query = "SELECT student_id, username, room_no FROM users WHERE block = '$block' AND room_no = '$room'";
    $result = mysqli_query($conn, $query);

    $students = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $students[] = $row;
    }

    echo json_encode($students);
}
?>
