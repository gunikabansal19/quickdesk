<?php
require_once '../config/db.php';
include '../includes/header.php';

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT t.*, c.name AS category 
        FROM tickets t 
        JOIN categories c ON t.category_id = c.id 
        WHERE t.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2 style="text-align:center;">🎫 My Tickets</h2>

<div style="text-align:center;">
    <a href="create_ticket.php" class="button">+ Create New Ticket</a>
</div>

<table>
    <thead>
        <tr>
            <th>📄 Subject</th>
            <th>📂 Category</th>
            <th>🚦 Status</th>
            <th>🕒 Last Updated</th>
            <th>🔍 Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['subject']); ?></td>
            <td><?= htmlspecialchars($row['category']); ?></td>
            <td class="status-<?= str_replace(' ', '\\ ', $row['status']); ?>"><?= htmlspecialchars($row['status']); ?></td>
            <td><?= $row['updated_at']; ?></td>
            <td><a class="button" href="../tickets/view_ticket.php?id=<?= $row['id']; ?>">View</a></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
