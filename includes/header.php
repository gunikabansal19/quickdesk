<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>QuickDesk</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header>
    <h1>QuickDesk Help Desk System</h1>
    <nav>
        <a href="/auth/logout.php">Logout</a>
    </nav>
</header>
<hr>
