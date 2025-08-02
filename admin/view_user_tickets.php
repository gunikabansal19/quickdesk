<?php
require_once '../config/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_GET['user_id'];
$user = $conn->query("SELECT name FROM users WHERE id = $user_id")->fetch_assoc();

$sql = "SELECT t.*, c.name AS category
        FROM tickets t
        JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ?
        ORDER BY t.updated_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tickets = $stmt->get_result();
?>

<h2 style="text-align:center;">🎫 Tickets for <?= htmlspecialchars($user['name']) ?></h2>

<div style="text-align:center;">
    <a class="button" href="dashboard.php">← Back to Dashboard</a>
</div>

<?php if ($tickets->num_rows > 0): ?>
<table class="styled-table">
    <thead>
        <tr>
            <th>📄 Subject</th>
            <th>📂 Category</th>
            <th>🚦 Status</th>
            <th>🕒 Last Updated</th>
            <th>🔍 View</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $tickets->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['subject']); ?></td>
            <td><?= htmlspecialchars($row['category']); ?></td>
            <td><?= htmlspecialchars($row['status']); ?></td>
            <td><?= $row['updated_at']; ?></td>
            <td><a class="button" href="../tickets/view_ticket.php?id=<?= $row['id']; ?>">View</a></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php else: ?>
<p style="text-align:center;">No tickets found for this user.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
