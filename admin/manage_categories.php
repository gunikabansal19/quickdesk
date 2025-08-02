<?php
require_once '../config/db.php';
include '../includes/header.php';

// ✅ Ensure only admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $desc);
        $stmt->execute();
        $success = true;
    }
}

$res = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<h2 class="dashboard-title">📂 Manage Categories</h2>

<div class="text-center">
    <a href="dashboard.php" class="button">← Back to Admin Dashboard</a>
</div>

<?php if ($success): ?>
    <p style="color: green; text-align:center;">✅ Category added successfully!</p>
<?php endif; ?>

<div style="max-width: 600px; margin: auto;">
    <form method="POST" class="form-box">
        <label>Category Name:</label>
        <input type="text" name="name" placeholder="e.g., Technical Issue" required>

        <label>Description (optional):</label>
        <textarea name="description" placeholder="Describe the category..." rows="3"></textarea>

        <button type="submit" class="button">➕ Add Category</button>
    </form>
</div>

<hr style="margin: 30px 0;">

<h3 style="text-align:center;">📋 Existing Categories</h3>
<table class="styled-table admin-table">
    <thead>
        <tr>
            <th>📂 Name</th>
            <th>📝 Description</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $res->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
