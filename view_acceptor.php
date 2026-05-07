<?php
require("includes/db.php");
session_start();

if (!isset($_SESSION['user_id']) || !isset($_GET['task_id'])) {
    header("Location: login.php");
    exit;
}

$task_id = $_GET['task_id'];
$user_id = $_SESSION['user_id'];

// Ensure this task belongs to the current user
$check = mysqli_query($conn, "SELECT * FROM tasks WHERE id = '$task_id' AND user_id = '$user_id' AND accepted_by IS NOT NULL");
if (mysqli_num_rows($check) !== 1) {
    $_SESSION['flash'] = "Invalid or unauthorized request.";
    header("Location: my_posted_tasks.php");
    exit;
}

$task = mysqli_fetch_assoc($check);
$acceptor_id = $task['accepted_by'];

// Fetch acceptor details
$acceptor_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$acceptor_id'");
$acceptor = mysqli_fetch_assoc($acceptor_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Acceptor Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-right-nav">
    <a href="my_posted_tasks.php">🔙 Back</a>
</div>

<div class="container">
    <h2>👤 Acceptor Profile</h2>

    <p><strong>User ID:</strong> U_<?= str_pad($acceptor['id'], 3, '0', STR_PAD_LEFT) ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($acceptor['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($acceptor['email']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($acceptor['phone']) ?></p>
    <hr>
    <p><strong>Accepted Task:</strong> <?= htmlspecialchars($task['title']) ?> (T_<?= str_pad($task['id'], 3, '0', STR_PAD_LEFT) ?>)</p>
    <p><strong>Description:</strong> <?= htmlspecialchars($task['description']) ?></p>
</div>

</body>
</html>
