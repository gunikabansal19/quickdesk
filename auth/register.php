<?php
require_once '../config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        $message = "<div class='message'>✅ Registered successfully! <a href='login.php'>Login here</a></div>";
    } else {
        $message = "<div class='message error'>❌ Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - QuickDesk</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<h2 style="text-align:center; margin-top: 40px;">📝 Register for QuickDesk</h2>

<?php if (!empty($message)) echo $message; ?>

<form method="POST">
    <label for="name">👤 Full Name:</label>
    <input type="text" name="name" id="name" placeholder="Your Name" required>

    <label for="email">📧 Email:</label>
    <input type="email" name="email" id="email" placeholder="Email Address" required>

    <label for="password">🔐 Password:</label>
    <input type="password" name="password" id="password" placeholder="Create Password" required>

    <button type="submit">Register</button>

    <p style="text-align:center;">Already have an account? <a href="login.php">Login here</a></p>
</form>

</body>
</html>
