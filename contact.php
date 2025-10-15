<?php
// Include the database connection file
include 'db_config.php';

$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the form data
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $blockName = $_POST['blockName'];
    $roomNumber = $_POST['roomNumber'];
    $queryMessage = $_POST['queryMessage'];

    // Insert the data into the contact table
    $sql = "INSERT INTO contact (name, mobile, email, blockName, roomNumber, queryMessage) 
            VALUES ('$name', '$mobile', '$email', '$blockName', '$roomNumber', '$queryMessage')";

    if ($conn->query($sql) === TRUE) {
        $successMessage = "
            <div class='success-message'>
                <h3>✅ Thank you! We will reach out to you soon.</h3>
                <p><strong>📞 Hostel Contact Number:</strong> 9876543210</p>
                <p><strong>📧 Hostel Email:</strong> vignan@hostel.com</p>
                <p style='color:red; font-weight: bold;'>🚨 If you have an emergency, please contact us immediately!</p>
                <button onclick=\"window.location.href='home.php'\">🏠 Back to Home</button>
            </div>
        ";
    } else {
        $successMessage = "<div class='error-message'>❌ Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
    <style>
        body {
             background: url("bits.jpg") no-repeat center center fixed;
    background-size: cover;
    color: black;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            padding: 40px 30px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            border-radius: 12px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        input[type="text"],
        input[type="tel"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            background: #f9f9f9;
            transition: border-color 0.3s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #007bff;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #007bff;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        .success-message,
        .error-message {
            text-align: center;
            font-size: 16px;
            margin-top: 20px;
            padding: 20px;
            border-radius: 10px;
        }

        .success-message {
            background-color: #e6ffed;
            color: #155724;
            border: 1px solid #28a745;
        }

        .success-message button {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .success-message button:hover {
            background-color: #218838;
        }

        .error-message {
            background-color: #ffe6e6;
            color: #721c24;
            border: 1px solid #dc3545;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Submit a Query or Emergency Message</h2>

    <?php if ($successMessage): ?>
        <?php echo $successMessage; ?>
    <?php else: ?>
        <form method="POST" action="contact.php">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="tel" name="mobile" placeholder="Mobile Number" required pattern="[0-9]{10}" title="Enter a 10-digit mobile number.">
            <input type="email" name="email" placeholder="Email Address" required>

            <select name="blockName" required>
                <option value="">Select Block</option>
                <option value="Delight">Delight</option>
                <option value="Elite">Elite</option>
                <option value="Priyadarshini">Priyadarshini</option>
            </select>

            <input type="text" name="roomNumber" placeholder="Room Number" required>
            <textarea name="queryMessage" placeholder="Your Message" required></textarea>

            <button type="submit">Submit</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
