<?php
require_once '../config/db.php';
include '../includes/header.php';

// Validate and sanitize ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "<div class='message error'>Invalid ticket ID.</div>";
    include '../includes/footer.php';
    exit;
}

$res = $conn->query("SELECT t.*, c.name AS category FROM tickets t JOIN categories c ON t.category_id = c.id WHERE t.id = $id");

if ($res->num_rows === 0) {
    echo "<div class='message error'>Ticket not found.</div>";
    include '../includes/footer.php';
    exit;
}

$row = $res->fetch_assoc();
?>

<h2 style="text-align:center;">📝 <?= htmlspecialchars($row['subject']); ?> <span class="status-<?= strtolower(str_replace(' ', '-', $row['status'])); ?>">(<?= htmlspecialchars($row['status']); ?>)</span></h2>

<div style="width: 80%; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    <p><strong>📂 Category:</strong> <?= htmlspecialchars($row['category']); ?></p>
    <p><strong>📝 Description:</strong></p>
    <p><?= nl2br(htmlspecialchars($row['description'])); ?></p>
    <p><small>📅 Created: <?= $row['created_at']; ?> | 🕒 Updated: <?= $row['updated_at']; ?></small></p>

    <div style="margin-top: 20px;">
        <a href="../user/dashboard.php" class="button">⬅ Back to Dashboard</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
