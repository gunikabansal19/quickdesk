<?php
require_once '../config/db.php';
include '../includes/header.php';
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE tickets SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    header("Location: ../agent/agent_dashboard.php");
    exit;
}
$res = $conn->query("SELECT * FROM tickets WHERE id = $id");
$row = $res->fetch_assoc();
?>
<h2>Update Ticket Status</h2>
<form method="POST">
    <select name="status">
        <option value="Open" <?= $row['status'] == 'Open' ? 'selected' : ''; ?>>Open</option>
        <option value="In Progress" <?= $row['status'] == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
        <option value="Resolved" <?= $row['status'] == 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
        <option value="Closed" <?= $row['status'] == 'Closed' ? 'selected' : ''; ?>>Closed</option>
    </select><br>
    <button type="submit">Update</button>
</form>
<?php include '../includes/footer.php'; ?>