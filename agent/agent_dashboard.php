<?php
require_once '../config/db.php';
include '../includes/header.php';

$sql = "SELECT t.*, u.name AS username, c.name AS category FROM tickets t 
        JOIN users u ON t.user_id = u.id 
        JOIN categories c ON t.category_id = c.id";
$result = $conn->query($sql);
?>
<h2>All Tickets</h2>
<table border="1">
<tr><th>User</th><th>Subject</th><th>Category</th><th>Status</th><th>Updated</th><th>Action</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['username']; ?></td>
    <td><?= $row['subject']; ?></td>
    <td><?= $row['category']; ?></td>
    <td><?= $row['status']; ?></td>
    <td><?= $row['updated_at']; ?></td>
    <td><a href="../tickets/update_ticket.php?id=<?= $row['id']; ?>">Update</a></td>
</tr>
<?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
