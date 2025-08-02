<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ticket_id = $_POST['ticket_id'];
    $file = $_FILES['attachment'];
    $path = "../uploads/" . basename($file['name']);

    if (move_uploaded_file($file['tmp_name'], $path)) {
        $stmt = $conn->prepare("INSERT INTO attachments (ticket_id, filename, filepath) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $ticket_id, $file['name'], $path);
        $stmt->execute();
    }
    header("Location: ../tickets/view_ticket.php?id=$ticket_id");
}
?>
