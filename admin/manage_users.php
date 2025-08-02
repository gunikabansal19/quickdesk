<?php
require_once '../config/db.php';
include '../includes/header.php';

// ✅ Only allow admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<h2 class="dashboard-title">👥 Manage Users</h2>

<div class="text-center">
    <a href="dashboard.php" class="button">← Back to Admin Dashboard</a>
</div>

<table class="styled-table admin-table">
    <thead>
        <tr>
            <th>👤 Name</th>
            <th>📧 Email</th>
            <th>🔐 Role</th>
            <th>📅 Created At</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars(ucfirst($row['role'])) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
