<?php
require_once '../config/db.php';
include '../includes/header.php';

// ✅ Restrict access to admins only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ✅ Get all tickets with user and category info
$sql = "SELECT t.*, u.name AS username, c.name AS category 
        FROM tickets t
        JOIN users u ON t.user_id = u.id
        JOIN categories c ON t.category_id = c.id
        ORDER BY t.updated_at DESC";
$result = $conn->query($sql);
?>

<h2 style="text-align:center;">🎫 All Tickets</h2>

<div style="text-align:center; margin-bottom: 1rem;">
    <a href="../admin/dashboard.php" class="button">← Back to Admin Dashboard</a>
</div>

<table class="styled-table">
    <thead>
        <tr>
            <th>👤 User</th>
            <th>📄 Subject</th>
            <th>📂 Category</th>
            <th>🚦 Status</th>
            <th>🕒 Updated</th>
            <th>🔍 Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['username']); ?></td>
                <td><?= htmlspecialchars($row['subject']); ?></td>
                <td><?= htmlspecialchars($row['category']); ?></td>
                <td class="status-<?= strtolower($row['status']); ?>">
                    <?= htmlspecialchars($row['status']); ?>
                </td>
                <td><?= $row['updated_at']; ?></td>
                <td><a href="view_ticket.php?id=<?= $row['id']; ?>" class="button">View</a></td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
