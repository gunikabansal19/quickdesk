<?php
require_once '../config/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = $_POST['subject'];
    $desc = $_POST['description'];
    $cat = $_POST['category_id'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO tickets (user_id, subject, description, category_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issi", $user_id, $subject, $desc, $cat);

    if ($stmt->execute()) {
        header("Location: dashboard.php?success=1");
        exit;
    } else {
        $message = "<div class='message error'>❌ Error: " . $stmt->error . "</div>";
    }
}
?>

<h2 style="text-align:center;">🆕 Create Support Ticket</h2>

<?= $message; ?>

<form method="POST">
    <label for="subject">📄 Subject:</label>
    <input type="text" name="subject" id="subject" placeholder="Enter ticket subject" required>

    <label for="description">📝 Description:</label>
    <textarea name="description" id="description" placeholder="Describe your issue in detail..." required></textarea>

    <label for="category_id">📂 Category:</label>
    <select name="category_id" id="category_id" required>
        <option value="">-- Select Category --</option>
        <?php 
        $res = $conn->query("SELECT * FROM categories");
        while ($row = $res->fetch_assoc()) {
            echo "<option value='{$row['id']}'>" . htmlspecialchars($row['name']) . "</option>";
        } 
        ?>
    </select>

    <button type="submit">Submit Ticket</button>
    <div style="text-align:center; margin-top: 10px;">
        <a href="dashboard.php" class="button">⬅ Back to Dashboard</a>
    </div>
</form>

<?php include '../includes/footer.php'; ?>
