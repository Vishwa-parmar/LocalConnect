<?php
require("includes/db.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_query);
$user_city = $user_data['city'];

$query = "SELECT tasks.*, users.name, users.id as uid
          FROM tasks
          JOIN users ON tasks.user_id = users.id
          WHERE tasks.user_id != $user_id
          AND users.city = '$user_city'
          AND (users.role = 'Seeker' OR users.role = 'Both')
          AND tasks.accepted_by IS NULL
          ORDER BY tasks.id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Tasks - LocalConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-right-nav">
    <a href="dashboard.php">🏠 Dashboard</a>
</div>

<div class="container">
    <h2>📋 Available Tasks in <?= htmlspecialchars($user_city) ?></h2>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="flash-message">
            <?php echo $_SESSION['flash']; unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($task = mysqli_fetch_assoc($result)): ?>
            <div class="task-card">
                <h3>📝 <?= htmlspecialchars($task['title']) ?> (T_<?= str_pad($task['id'], 3, '0', STR_PAD_LEFT) ?>)</h3>
                <p><strong>Description:</strong> <?= htmlspecialchars($task['description']) ?></p>
                <p><strong>Weight:</strong> <?= $task['weight'] ?></p>
                <p><strong>Date:</strong> <?= $task['on_the_date'] ?></p>
                <p><strong>Time:</strong> <?= $task['time_preferred'] ?></p>
                <p><strong>Amount:</strong> ₹<?= $task['amount'] ?></p>
                <p><strong>Pickup:</strong> <?= htmlspecialchars($task['pickup_location']) ?></p>
                <p><strong>Drop:</strong> <?= htmlspecialchars($task['drop_location']) ?></p>
                <p><strong>Posted by:</strong> U_<?= str_pad($task['uid'], 3, '0', STR_PAD_LEFT) ?> (<?= htmlspecialchars($task['name']) ?>)</p>

                <form method="POST" action="accept_task.php">
                    <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                    <input type="submit" class="button-glow" value="Accept Task">
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-tasks">No available tasks in your city at the moment.</p>
    <?php endif; ?>
</div>

</body>
</html>
