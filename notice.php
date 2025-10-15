<?php
// Include header.php if needed
include('header.php'); 

// Connecting to the database
include('db_config.php');

// Handle form submission for creating a notice
if (isset($_POST['submit_notice'])) {
    $block = $_POST['block'];
    $title = $_POST['title'];
    $message = $_POST['message'];

    // Insert the notice into the database
    $query = "INSERT INTO notices (block, title, message) VALUES ('$block', '$title', '$message')";
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>Notice added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error adding notice: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch notices for a specific block
$block = 'Priyadarshini'; // You can set this dynamically based on the logged-in user
$query = "SELECT * FROM notices WHERE block = '$block' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-4">
    <h2>Send Notice</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="block">Select Block</label>
            <select name="block" id="block" class="form-control" required>
                <option value="Priyadarshini">Priyadarshini</option>
                <option value="Elite">Elite</option>
                <option value="Delight">Delight</option>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" class="form-control" id="title" required>
        </div>
        <div class="form-group">
            <label for="message">Message</label>
            <textarea name="message" class="form-control" id="message" rows="4" required></textarea>
        </div>
        <button type="submit" name="submit_notice" class="btn btn-primary">Submit Notice</button>
    </form>

    <hr>

    <h2>Notices for <?php echo $block; ?> Block</h2>
    <ul class="list-group">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <li class="list-group-item">
                <h5><?php echo $row['title']; ?></h5>
                <p><?php echo $row['message']; ?></p>
                <small>Posted on: <?php echo $row['created_at']; ?></small>
            </li>
        <?php } ?>
    </ul>
</div>

<?php
// Include footer.php if needed
include('footer.php');
?>
