<?php
session_start(); // Start the session

include 'db_config.php';

// Check if the user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    // If not logged in, redirect to login
    header("Location: login.php");
    exit();
}

// Only allow wardens to access this page
if ($_SESSION['role'] !== 'warden') {
    echo "<h3 style='color: red; text-align: center;'>Access Denied: Only wardens can mark attendance.</h3>";
    exit();
}

// Fetch blocks dynamically
$query = "SELECT DISTINCT block FROM users";
$result = mysqli_query($conn, $query);
$blocks = [];
while ($row = mysqli_fetch_assoc($result)) {
    $blocks[] = $row['block'];
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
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

    <script>
        function fetchRooms(block) {
            if (block) {
                fetch('get_rooms.php?block=' + block)
                    .then(response => response.json())
                    .then(data => {
                        let roomSelect = document.getElementById('roomSelect');
                        roomSelect.innerHTML = '<option value="">Select Room</option>';
                        data.forEach(room => {
                            roomSelect.innerHTML += `<option value="${room.room_no}">Room ${room.room_no}</option>`;
                        });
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
    <button onclick="window.location.href='home.php'">🏠 Back to Home</button>

</body>
</html>
