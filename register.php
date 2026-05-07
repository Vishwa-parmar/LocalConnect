<?php
require("includes/db.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $city = $_POST['city'] ?? '';

    if ($city == 'Other') {
        $city = $_POST['other_city'] ?? '';
    }

    $checkQuery = "SELECT * FROM users WHERE email = '$email'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        $_SESSION['flash'] = "Email already registered ❌";
    } else {
        $query = "INSERT INTO users (name, email, phone, password, role, city)
                  VALUES ('$name', '$email', '$phone', '$password', '$role', '$city')";
        if (mysqli_query($conn, $query)) {
            $_SESSION['flash'] = "Registration successful 🎉 Please login.";
            header("Location: login.php");
            exit;
        } else {
            $_SESSION['flash'] = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - LocalConnect</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function toggleOtherCity(select) {
            const otherInput = document.getElementById('other-city');
            if (select.value === 'Other') {
                otherInput.style.display = 'block';
            } else {
                otherInput.style.display = 'none';
            }
        }
    </script>
</head>
<body>

<div class="container">
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="flash-message">
            <?php echo $_SESSION['flash']; unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <h2>📝 Register for LocalConnect</h2>

    <form method="POST">
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" name="name" id="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address:</label>
            <input type="text" name="email" id="email" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" required>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div class="form-group">
            <label for="role">Role:</label>
            <select name="role" id="role" required>
                <option value="">-- Select Role --</option>
                <option value="Seeker">Seeker</option>
                <option value="Helper">Helper</option>
                <option value="Both">Both</option>
            </select>
        </div>

        <div class="form-group">
            <label for="city">City:</label>
            <select name="city" id="city" onchange="toggleOtherCity(this)" required>
                <option value="">-- Select City --</option>
                <option value="Ahmedabad">Ahmedabad</option>
                <option value="Surat">Surat</option>
                <option value="Rajkot">Rajkot</option>
                <option value="Vadodara">Vadodara</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="form-group" id="other-city" style="display: none;">
            <label for="other_city">Enter City Name:</label>
            <input type="text" name="other_city" id="other_city">
        </div>

        <input type="submit" value="Register">
    </form>
</div>

</body>
</html>
