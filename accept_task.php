<?php
require_once("includes/db.php");
require_once("includes/mailer.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to perform this action.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['task_id'])) {
    $task_id = intval($_POST['task_id']);
    $current_user_id = $_SESSION['user_id'];

    // Update task as accepted
    $update_query = "UPDATE tasks SET accepted_by = $current_user_id, status = 'In Progress' WHERE id = $task_id AND accepted_by IS NULL";
    if (mysqli_query($conn, $update_query)) {

        // ✅ Fetch seeker info
        $seeker_query = "SELECT u.name, u.email, u.phone, t.title, t.pickup_location, t.drop_location, t.amount
                         FROM tasks t JOIN users u ON t.user_id = u.id
                         WHERE t.id = $task_id";
        $seeker_result = mysqli_query($conn, $seeker_query);
        $seeker = mysqli_fetch_assoc($seeker_result);

        // ✅ Send mail to task owner (seeker)
        $to = [$seeker['email']];
        $subject = "🤝 Your Task Has Been Accepted - LocalConnect";
        $body = "
            <h3>Good News!</h3>
            <p>Your task titled <strong>{$seeker['title']}</strong> has just been accepted by a helper.</p>
            <p><strong>Pickup:</strong> {$seeker['pickup_location']}</p>
            <p><strong>Drop:</strong> {$seeker['drop_location']}</p>
            <p><strong>Amount:</strong> ₹{$seeker['amount']}</p>
            <br>
            You will be contacted shortly.
            <br><br>
            <em>Thank you for using LocalConnect!</em>
        ";

        // ✅ Call mail function
        sendBroadcastEmail($to, $subject, $body);

        $_SESSION['flash'] = "Task accepted successfully ✅ | Mail sent to task owner ✉️";
    } else {
        $_SESSION['flash'] = "Something went wrong. Please try again ❌";
    }

    header("Location: view_tasks.php");
    exit;
} else {
    $_SESSION['flash'] = "No task selected ❌";
    header("Location: view_tasks.php");
    exit;
}
