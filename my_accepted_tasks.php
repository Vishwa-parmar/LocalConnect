<?php
require("includes/db.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch accepted tasks with poster info
$query = "SELECT tasks.*, users.name AS poster_name, users.id AS poster_id
          FROM tasks
          JOIN users ON tasks.user_id = users.id
          WHERE tasks.accepted_by = $user_id
          ORDER BY tasks.id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Accepted Tasks - LocalConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-right-nav">
    <a href="dashboard.php">🏠 Dashboard</a>
</div>

<div class="container">
    <h2>✅ My Accepted Tasks</h2>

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
                <p><strong>Posted by:</strong> U_<?= str_pad($task['poster_id'], 3, '0', STR_PAD_LEFT) ?> (<?= htmlspecialchars($task['poster_name']) ?>)</p>

                <?php if ($task['status'] === 'completed'): ?>
                    <p><strong>Status:</strong> ✅ Completed</p>
                <?php else: ?>
                    <form method="POST" action="complete_task.php" style="display:inline-block; margin-right:10px;">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <input type="submit" class="button-glow" value="Mark as Completed">
                    </form>

                    <form method="POST" action="reject_task.php" style="display:inline-block;">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <input type="submit" class="button-glow" value="Reject Task">
                    </form>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-tasks">You haven’t accepted any tasks yet.</p>
    <?php endif; ?>
</div>

</body>
</html>

