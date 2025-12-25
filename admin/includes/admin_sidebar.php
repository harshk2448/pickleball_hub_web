<!-- includes/admin_sidebar.php -->
<div class="col-md-3 col-lg-2 sidebar">
    <h4 class="text-center" style="letter-spacing:2px; margin-bottom:20px;">ADMIN PANEL</h4>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="manage_users.php">👤 Manage Users</a>
    <a href="manage_courts.php">🏟️ Manage Courts</a>
    <a href="manage_bookings.php">📅 Manage Bookings</a>
    <a href="manage_memberships.php">💳 Manage Memberships</a>
</div>

<style>
    .sidebar {
        height: 100vh;
        background: #212529;
        color: white;
        position: fixed;
        top: 80px;
        left: 0;
        width: 220px;
        padding-top: 20px;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: white;
        text-decoration: none;
    }

    .sidebar a:hover {
        background: #343a40;
    }

    .content {
        margin-top: 80px;
        margin-left: 220px;
        padding: 20px;
    }
</style>
