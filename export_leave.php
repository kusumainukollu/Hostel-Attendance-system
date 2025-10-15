<?php
include 'db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="leave_requests.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Student ID', 'Username', 'Room No', 'From', 'To', 'Reason', 'Message', 'Status', 'Applied At']);

$sql = "SELECT student_id, username, room_no, from_date, to_date, reason, message, status, applied_at FROM leave_requests";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}
fclose($output);
?>
