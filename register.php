<?php
include 'db_config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch Form Data
    $student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : null;
    $role = isset($_POST['role']) ? trim($_POST['role']) : null;
    $username = isset($_POST['username']) ? trim($_POST['username']) : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;
    $mobile = isset($_POST['mobile']) ? trim($_POST['mobile']) : null;
    $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    $year = isset($_POST['year']) ? trim($_POST['year']) : null;
    $branch = isset($_POST['branch']) ? trim($_POST['branch']) : null;
    $room_no = isset($_POST['room_no']) ? trim($_POST['room_no']) : null;
    $block = isset($_POST['block']) ? trim($_POST['block']) : null;
    // Capture the correct block based on role
if ($role === 'student') {
    $block = isset($_POST['student_block']) ? trim($_POST['student_block']) : null;
    if (empty($block) || empty($room_no)) {
        echo "Error: Please select a block and enter a room number!";
        exit();
    }
} elseif ($role === 'warden') {
    $block = isset($_POST['warden_block']) ? trim($_POST['warden_block']) : null;
    if (empty($block)) {
        echo "Error: Please select an assigned block!";
        exit();
    }
}


    // Validate Required Fields
    if (empty($username) || empty($password) || empty($role) || empty($mobile) || empty($email)) {
        echo "Error: All required fields must be filled!";
        exit();
    }

    // Hash Password for Security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if User Already Exists
   // Check if User Already Exists
$check_sql = "SELECT * FROM users WHERE username = ? OR email = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Error: Username or Email already exists!";
    exit();
}

// Insert Data Using Prepared Statements for Users Table
$sql = "INSERT INTO users (student_id, username, password, role, mobile, email, year, branch, block, room_no) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssss", $student_id, $username, $hashed_password, $role, $mobile, $email, $year, $branch, $block, $room_no);

if ($stmt->execute()) {
    // Insert into rooms table using INSERT IGNORE to avoid duplicates
    $room_sql = "INSERT IGNORE INTO rooms (room_no, block) VALUES (?, ?)";
    $stmt_room = $conn->prepare($room_sql);
    $stmt_room->bind_param("ss", $room_no, $block);

    if ($stmt_room->execute()) {
        echo "User registered successfully and room data stored!";
        header("Location: login.php?success=registered");
        exit();
    } else {
        echo "Error storing room data: " . $stmt_room->error;
    }
} else {
    echo "Error: Registration failed. Please try again!";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vignan University - Registration</title>
    <style>
        /* Shared Styles */
        
body {
    font-family: 'Segoe UI', sans-serif;
    background-image: url('bits.jpg');

    margin: 0;
    padding: 0;
}

.container {
    background-color: white;
    padding: 40px;
    max-width: 500px;
    margin: 60px auto;
    border-radius: 12px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.container:hover {
    transform: scale(1.01);
}

h2 {
    text-align: center;
    color: #007BFF;
    margin-bottom: 30px;
}

label {
    display: block;
    margin-bottom: 6px;
    color: #333;
    font-weight: 500;
}

input, select {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
    transition: 0.2s ease-in-out;
}

input:focus, select:focus {
    border-color: #007BFF;
    outline: none;
    box-shadow: 0 0 4px rgba(0,123,255,0.5);
}

.button {
    background-color: #007BFF;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.button:hover {
    background-color: #0056b3;
}

/* Hide extra fields until shown */
.hidden {
    display: none;
}

/* Note paragraph style */
#adminFields p {
    background: #f2f2f2;
    padding: 10px;
    border-left: 4px solid #007BFF;
    border-radius: 4px;
    font-size: 14px;
    color: #555;
}

    </style>
    <script>
function toggleFields() {
    var role = document.getElementById('role').value;

    document.getElementById('studentFields').style.display = (role === 'student') ? 'block' : 'none';
    document.getElementById('wardenFields').style.display = (role === 'warden') ? 'block' : 'none';
    document.getElementById('adminFields').style.display = (role === 'admin') ? 'block' : 'none';

    // Toggle required fields
    document.getElementById('student_id').required = (role === 'student');
    document.getElementById('year').required = (role === 'student');
    document.getElementById('branch').required = (role === 'student');
    document.getElementById('room_no').required = (role === 'student');
    document.getElementById('warden_block').required = (role === 'warden');

    if (role !== 'student') {
        document.getElementById('student_block').value = "";
    }
    if (role !== 'warden') {
        document.getElementById('warden_block').value = "";
    }
}
</script>

</head>
<body>
    <div class="container">
        <h2>Registration</h2>
        <form method="post">
            <label for="role">Select Role:</label>
            <select name="role" id="role" required onchange="toggleFields()">
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="admin">Admin</option>
                <option value="warden">Warden</option>
            </select>

            <label for="student_id">Student ID:</label>
            <input type="text" id="student_id" name="student_id">

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="mobile">Mobile Number:</label>
            <input type="text" id="mobile" name="mobile" required pattern="[0-9]{10}" title="Enter a valid 10-digit number.">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

           <!-- Student Fields -->
<div id="studentFields" class="hidden">
    <label for="year">Year of Study:</label>
    <input type="text" id="year" name="year">

    <label for="branch">Branch:</label>
    <input type="text" id="branch" name="branch">

    <label for="student_block">Block Name:</label>
    <select name="student_block" id="student_block">
        <option value="Delight">Delight</option>
        <option value="Elite">Elite</option>
        <option value="Priyadarshini">Priyadarshini</option>
    </select>

    <label for="room_no">Room Number:</label>
    <input type="text" id="room_no" name="room_no" required>
</div>

<!-- Warden Fields -->
<div id="wardenFields" class="hidden">
    <label for="warden_block">Assigned Block:</label>
    <select name="warden_block" id="warden_block">
        <option value="Delight">Delight</option>
        <option value="Elite">Elite</option>
        <option value="Priyadarshini">Priyadarshini</option>
    </select>
</div>



            <!-- Admin Fields -->
            <div id="adminFields" class="hidden">
                <p><strong>Note:</strong> Admin registration requires no additional details.</p>
            </div>

            <input type="submit" value="Register" class="button">
        </form>
    </div>
<button onclick="window.location.href='index.php'">🏠 Back to Home</button>

</body>
</html>
