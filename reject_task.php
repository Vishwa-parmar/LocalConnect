<?php
require("includes/db.php");
include_once __DIR__ . "/includes/mailer.php";

session_start();

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$task_id = $_POST['task_id'] ?? '';

if ($task_id) {
    $user_id = $_SESSION['user_id'];

    // Unaccept the task
    $query = "UPDATE tasks SET accepted_by = NULL WHERE id = '$task_id' AND accepted_by = '$user_id'";
    if (mysqli_query($conn, $query)) {
        // Fetch task and seeker details
        $task_q = mysqli_query($conn, "SELECT t.title, t.id, u.name AS seeker_name, u.email AS seeker_email
                                       FROM tasks t
                                       JOIN users u ON t.user_id = u.id
                                       WHERE t.id = '$task_id'");
        if (mysqli_num_rows($task_q) === 1) {
            $task = mysqli_fetch_assoc($task_q);

            // Compose mail
            $to = $task['seeker_email'];
            $subject = "❌ Task Rejected – LocalConnect";
            $body = "
                <h3>Hello {$task['seeker_name']},</h3>
                <p>Your task <strong>{$task['title']}</strong> (T_" . str_pad($task['id'], 3, '0', STR_PAD_LEFT) . ") was <b>rejected</b> by the helper.</p>
                <p>It is now visible to other helpers again.</p>
                <br>
                <p style='color:#888;'>– Team LocalConnect</p>
            ";

            sendBroadcastEmail($to, $subject, $body);
        }

        $_SESSION['flash'] = "Task rejected successfully ❌";
    } else {
        $_SESSION['flash'] = "Failed to reject task.";
    }
}

header("Location: my_accepted_tasks.php");
exit;

