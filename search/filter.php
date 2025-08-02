<?php
require_once '../config/db.php';
$keyword = $_GET['q'] ?? '';
$user_id = $_SESSION['user_id'];
$sql = "SELECT t.*, c.name AS category FROM tickets t JOIN categories c ON t.category_id = c.id WHERE t.user_id = ? AND (t.subject LIKE ? OR c.name LIKE ?)";
$stmt = $conn->prepare($sql);
$kw = "%$keyword%";
$stmt->bind_param("iss", $user_id, $kw, $kw);
$stmt->execute();
$result = $stmt->get_result();
?>
<!-- Reuse dashboard UI to display $result -->
