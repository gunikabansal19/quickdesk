<?php
require_once '../config/db.php';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $desc);
    $stmt->execute();
}
$res = $conn->query("SELECT * FROM categories");
?>
<h2>Manage Categories</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Category Name" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <button type="submit">Add</button>
</form>
<hr>
<table border="1">
<tr><th>Name</th><th>Description</th></tr>
<?php while ($row = $res->fetch_assoc()) { ?>
<tr>
    <td><?= $row['name']; ?></td>
    <td><?= $row['description']; ?></td>
</tr>
<?php } ?>
</table>
<?php include '../includes/footer.php'; ?>