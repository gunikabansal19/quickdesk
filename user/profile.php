<?php
require_once '../config/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id'])) exit("Unauthorized");
$uid = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : null;
    if ($password) {
        $stmt = $conn->prepare("UPDATE users SET name=?, password=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $password, $uid);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=? WHERE id=?");
        $stmt->bind_param("si", $name, $uid);
    }
    $stmt->execute();
    echo "✅ Profile updated.";
}
$u = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
?>
<h2>👤 My Profile</h2>
<form method="POST">
    <input type="text" name="name" value="<?= $u['name'] ?>" required><br>
    <input type="password" name="password" placeholder="New password (optional)"><br>
    <button type="submit">Update</button>
</form>
<a href="dashboard.php" class="button">← Back</a>
<?php include '../includes/footer.php'; ?>

