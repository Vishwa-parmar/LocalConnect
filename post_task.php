<?php
session_start();
require("includes/db.php");
require_once("includes/mailer.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Get user details for city and name
$get_user_sql = "SELECT name, email, city FROM users WHERE id = '$user_id'";
$get_user_result = mysqli_query($conn, $get_user_sql);
$user_data = mysqli_fetch_assoc($get_user_result);
$user_city = $user_data['city'];
$poster_name = $user_data['name'];
$poster_email = $user_data['email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $pickup_location = $_POST['pickup_location'];
    $drop_location = $_POST['drop_location'];
    $on_the_date = $_POST['on_the_date'];
    $time_preferred = $_POST['time_preferred'];
    $weight = $_POST['weight'];
    $amount = $_POST['amount'];

    // Insert into tasks table
    $insert_sql = "INSERT INTO tasks (title, description, pickup_location, drop_location, on_the_date, time_preferred, weight, amount, user_id, status)
                   VALUES ('$title', '$description', '$pickup_location', '$drop_location', '$on_the_date', '$time_preferred', '$weight', '$amount', '$user_id', 'Available')";
    if (mysqli_query($conn, $insert_sql)) {
    $task_id = mysqli_insert_id($conn);
    $formatted_task_id = "T_" . str_pad($task_id, 3, "0", STR_PAD_LEFT);

    // Get users in the same city (except self)
    $user_sql = "SELECT email FROM users WHERE city='$user_city' AND id != '$user_id'";
    $result = mysqli_query($conn, $user_sql);
    $emails = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $emails[] = $row['email'];
    }

    // Prepare email
    $subject = "📮 New Task Posted in Your City";
    $body = "
    <h3>Hello from LocalConnect!</h3>
    <p>A new task <strong>$title</strong> has been posted in your city <strong>$user_city</strong>.</p>
    <ul>
        <li><strong>Task ID:</strong> $formatted_task_id</li>
        <li><strong>Pickup:</strong> $pickup_location</li>
        <li><strong>Drop:</strong> $drop_location</li>
        <li><strong>Date:</strong> $on_the_date</li>
        <li><strong>Time Preferred:</strong> $time_preferred</li>
        <li><strong>Amount:</strong> ₹$amount</li>
    </ul>
    <p>If you're available, please log in to accept it now.</p>
    <br><i>– Team LocalConnect</i>";

    if (count($emails) > 0) {
        sendBroadcastEmail($emails, $subject, $body);
    }

    $_SESSION['flash'] = "✅ Task posted successfully & notification sent to helpers in $user_city!";
    header("Location: dashboard.php");
    exit();
} else {
    $_SESSION['flash'] = "❌ Error posting task: " . mysqli_error($conn);
    header("Location: dashboard.php");
    }
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post a Task - LocalConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-right-nav">
    <a href="dashboard.php">🏠 Dashboard</a>
</div>

<div class="container">
        <?php if (!empty($flashMessage)) : ?>
  <div id="flashMsg" class="flash-message"><?= $flashMessage ?></div>
<?php endif; ?>

    <h2>📮 Post a New Task</h2>

    <form method="POST">
        <div class="form-group">
            <label for="title">Task Title:</label>
            <input type="text" name="title" id="title" required>
        </div>

        <div class="form-group">
            <label for="description">Task Description (within 30 characters):</label>
            <textarea name="description" id="description" maxlength="30" required></textarea>
        </div>

        <div class="form-group">
            <label for="weight">Weight:</label>
            <select name="weight" id="weight" required>
                <option value="">-- Select Weight --</option>
                <option value="Light (0-1 kg)">Light (0–1 kg)</option>
                <option value="Medium (1-3 kg)">Medium (1–3 kg)</option>
                <option value="Heavy (3+ kg)">Heavy (3+ kg)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="on_the_date">Preferred Date:</label>
            <input type="date" name="on_the_date" id="on_the_date" required>
        </div>

        <div class="form-group">
            <label for="time_preferred">Preferred Time:</label>
            <input type="text" name="time_preferred" id="time_preferred" placeholder="e.g. 10am to 2pm" required>
        </div>

        <div class="form-group">
            <label for="pickup_location">Pickup Location:</label>
            <input type="text" name="pickup_location" id="pickup_location" required>
        </div>

        <div class="form-group">
            <label for="drop_location">Drop Location:</label>
            <input type="text" name="drop_location" id="drop_location" required>
        </div>

        <div class="form-group">
            <label for="amount">Offered Amount (₹):</label>
            <input type="number" name="amount" id="amount" required>
        </div>

        <input type="submit" value="Post Task">
    </form>
	<?php include("footer.php"); ?>
</div>

<script>
  const msg = document.getElementById('flashMsg');
  if (msg) {
    setTimeout(() => {
      msg.classList.add('hide');
      setTimeout(() => msg.remove(), 500);
    }, 3000);
  }
</script>

</body>
</html>
