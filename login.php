<?php
require("includes/db.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['flash'] = "Login successful 🎉";
        header("Location: dashboard.php");
        exit;
    } else {
        $_SESSION['flash'] = "Invalid email or password ❌";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - LocalConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="flash-message">
            <?php echo $_SESSION['flash']; unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <h2>🔐 Login to LocalConnect</h2>

    <form method="POST">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="text" name="email" id="email" placeholder="Enter Email" required>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter Password" required>
        </div>

        <input type="submit" value="Login">
    </form>
</div>

</body>
</html>

