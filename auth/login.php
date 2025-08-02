<?php
session_start();
require_once '../config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            header("Location: ../" . $user['role'] . "/dashboard.php");
            exit;
        } else {
            $message = "<div class='message error'>❌ Invalid password.</div>";
        }
    } else {
        $message = "<div class='message error'>❌ No user found with that email.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - QuickDesk</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<h2 style="text-align:center; margin-top: 40px;">🔐 Login to QuickDesk</h2>

<?php if (!empty($message)) echo $message; ?>

<form method="POST">
    <label for="email">📧 Email:</label>
    <input type="email" name="email" id="email" placeholder="Email" required>

    <label for="password">🔒 Password:</label>
    <input type="password" name="password" id="password" placeholder="Password" required>

    <button type="submit">Login</button>

    <p style="text-align:center;">Don't have an account? <a href="register.php">Register here</a></p>
</form>

</body>
</html>
