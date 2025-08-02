<?php
require_once '../config/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$ticket_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Insert new comment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = htmlspecialchars($_POST['comment']);
    $stmt = $conn->prepare("INSERT INTO comments (ticket_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $ticket_id, $user_id, $comment);
    $stmt->execute();
}

// Fetch ticket & comments
$t = $conn->query("SELECT subject FROM tickets WHERE id = $ticket_id")->fetch_assoc();
$c = $conn->query("SELECT c.*, u.name FROM comments c JOIN users u ON c.user_id = u.id WHERE c.ticket_id = $ticket_id ORDER BY c.created_at ASC");
?>
<h2>💬 Ticket Comments - <?= htmlspecialchars($t['subject']) ?></h2>
<a href="../user/dashboard.php" class="button">← Back to Dashboard</a>

<div class="comments">
<?php while ($row = $c->fetch_assoc()) { ?>
    <div class="comment-box">
        <strong><?= $row['name'] ?></strong>
        <p><?= nl2br($row['content']) ?></p>
        <small><?= $row['created_at'] ?></small>
    </div>
<?php } ?>
</div>

<form method="POST">
    <textarea name="comment" placeholder="Write your reply..." required></textarea><br>
    <button type="submit">Reply</button>
</form>
<?php include '../includes/footer.php'; ?>