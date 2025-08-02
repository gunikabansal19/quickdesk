<?php
require_once '../config/db.php';
include '../includes/header.php';

// ✅ Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ✅ Fetch Dashboard Stats
$userCount      = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$ticketCount    = $conn->query("SELECT COUNT(*) AS total FROM tickets")->fetch_assoc()['total'];
$categoryCount  = $conn->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc()['total'];
$openTickets    = $conn->query("SELECT COUNT(*) AS total FROM tickets WHERE status = 'Open'")->fetch_assoc()['total'];
?>

<style>
    .admin-dashboard {
        max-width: 1100px;
        margin: 30px auto 60px;
        padding: 20px;
    }

    .dashboard-title {
        text-align: center;
        font-size: 26px;
        color: #2c3e50;
        margin-bottom: 30px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .dashboard-card {
        background-color: white;
        padding: 20px;
        border-left: 6px solid #3498db;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: 0.3s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
    }

    .card-title {
        font-size: 18px;
        margin-bottom: 10px;
        color: #34495e;
    }

    .card-value {
        font-size: 28px;
        color: #27ae60;
        font-weight: bold;
    }

    .card-icon {
        float: right;
        font-size: 24px;
        opacity: 0.2;
    }

    .dashboard-subtitle {
        text-align: center;
        margin: 40px 0 15px;
        font-size: 20px;
        color: #34495e;
    }

    .admin-actions {
        text-align: center;
    }

    .admin-actions .button {
        margin: 10px;
        padding: 12px 20px;
        background-color: #2980b9;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        display: inline-block;
    }

    .admin-actions .button:hover {
        background-color: #21618c;
    }

    footer {
        background-color: #34495e;
        color: white;
        text-align: center;
        padding: 10px;
        position: relative;
        bottom: 0;
        width: 100%;
        margin-top: 50px;
    }
</style>

<div class="admin-dashboard">
    <h2 class="dashboard-title">📊 Admin Dashboard</h2>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <div class="card-title">👥 Total Users</div>
            <div class="card-value"><?= $userCount ?></div>
            <div class="card-icon">👤</div>
        </div>

        <div class="dashboard-card">
            <div class="card-title">🎫 Total Tickets</div>
            <div class="card-value"><?= $ticketCount ?></div>
            <div class="card-icon">📨</div>
        </div>

        <div class="dashboard-card">
            <div class="card-title">📂 Categories</div>
            <div class="card-value"><?= $categoryCount ?></div>
            <div class="card-icon">📁</div>
        </div>

        <div class="dashboard-card">
            <div class="card-title">🟢 Open Tickets</div>
            <div class="card-value"><?= $openTickets ?></div>
            <div class="card-icon">🕒</div>
        </div>
    </div>

    <h3 class="dashboard-subtitle">🔧 Quick Actions</h3>
    <div class="admin-actions">
        <a href="manage_users.php" class="button">👥 Manage Users</a>
        <a href="manage_categories.php" class="button">📂 Manage Categories</a>
        <a href="../tickets/view_all_tickets.php" class="button">🎫 View All Tickets</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
