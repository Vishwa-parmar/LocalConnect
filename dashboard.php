<?php
require("includes/db.php");
session_start();

if (isset($_SESSION['flash'])) {
    echo "<div class='flash-message'>" . $_SESSION['flash'] . "</div>";
    unset($_SESSION['flash']);
}



// Handle logout
if (isset($_GET['logout']) && $_GET['logout'] == "true") {
    session_unset();
    session_destroy();
    session_start(); // restart session to show flash
    $_SESSION['flash'] = "You have been logged out 👋";
    header("Location: login.php");
    exit;
}

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$formatted_id = "U_" . str_pad($user['id'], 3, '0', STR_PAD_LEFT);
$name = htmlspecialchars($user['name']);
$role = htmlspecialchars($user['role']);
$city = htmlspecialchars($user['city']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - LocalConnect</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- 🟢 Flash Message Box -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="flash-message" id="flash-msg">
            <?php echo $_SESSION['flash']; unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <!-- 👋 Welcome Box -->
    <h2>Welcome <?php echo "$name ($formatted_id)"; ?> 👋</h2>
    <p style="margin-bottom: 25px;">Role: <strong><?php echo $role; ?></strong> | City: <strong><?php echo $city; ?></strong></p>

    <!-- 🧭 Navigation Buttons -->
    <div class="button-grid">
        <a href="post_task.php" class="button">📮 Post a Task</a>
        <a href="view_tasks.php" class="button">📋 View Available Tasks</a>
        <a href="my_accepted_tasks.php" class="button">✅ My Accepted Tasks</a>
        <a href="my_posted_tasks.php" class="button">🗂️ My Posted Tasks</a>
    </div>

    <!-- 🚪 Logout -->
    <div style="text-align: center; margin-top: 30px;">
        <a href="dashboard.php?logout=true" class="button logout">🚪 Logout</a>
    </div>
	<?php include("footer.php"); ?>

</div>

<script>
setTimeout(() => {
    const flash = document.querySelector('.flash-message');
    if (flash) {
        flash.style.opacity = '0';
        setTimeout(() => flash.remove(), 500);
    }
}, 3000);
</script>

</body>
</html>
