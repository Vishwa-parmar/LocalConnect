<?php
require("includes/db.php");
include_once("includes/mailer.php");
 // or your correct PHPMailer file
session_start();

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$task_id = $_POST['task_id'] ?? '';
$user_id = $_SESSION['user_id'];

if ($task_id) {
    // 1. Get task & user details
    $task_q = mysqli_query($conn, "SELECT t.*, u.email AS seeker_email, u.name AS seeker_name, u.id AS seeker_id
                                   FROM tasks t
                                   JOIN users u ON t.user_id = u.id
                                   WHERE t.id = '$task_id' AND t.accepted_by = '$user_id'");

    if (mysqli_num_rows($task_q) === 1) {
        $task = mysqli_fetch_assoc($task_q);

        // 2. Mark task completed
        mysqli_query($conn, "UPDATE tasks SET status = 'completed' WHERE id = '$task_id'");

        $_SESSION['flash'] = "Task marked as completed ✅";

        // 3. Fetch acceptor details
        $acceptor_q = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
        $acceptor = mysqli_fetch_assoc($acceptor_q);

        // 4. Send email to both parties
        $to_seeker = $task['seeker_email'];
        $to_helper = $acceptor['email'];

        $subject = "🎉 Task Completed - LocalConnect";
        $body = "
        <h3>Hello {$task['seeker_name']},</h3>
        <p>Your task <strong>{$task['title']}</strong> (T_" . str_pad($task['id'], 3, '0', STR_PAD_LEFT) . ") has been marked as <b>Completed</b> by:</p>
        <ul>
            <li>Name: {$acceptor['name']}</li>
            <li>Email: {$acceptor['email']}</li>
            <li>Phone: {$acceptor['phone']}</li>
            <li>User ID: U_" . str_pad($acceptor['id'], 3, '0', STR_PAD_LEFT) . "</li>
        </ul>
        <p>Please verify and confirm the completion with your helper. 🤝</p>
        <br>
        <p style='color:#999;'>- Team LocalConnect</p>
        ";

        // Send to both users
        sendBroadcastEmail($to_seeker, $subject, $body);
        sendBroadcastEmail($to_helper, $subject, $body);

    }
}

header("Location: my_accepted_tasks.php");
exit;
?>
