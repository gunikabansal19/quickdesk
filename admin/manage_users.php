<?php
require_once '../config/db.php';
include '../includes/header.php';
$result = $conn->query("SELECT * FROM users");
?>
<h2>Manage Users</h2>
<table border="1">
<tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['role']; ?></td>
    <td><?= $row['created_at']; ?></td>
</tr>
<?php } ?>
</table>
<?php include '../includes/footer.php'; ?>