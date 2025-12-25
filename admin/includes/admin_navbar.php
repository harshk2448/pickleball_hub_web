<!-- includes/admin_navbar.php -->
<div class="container-fluid navbar bg-light p-3 d-flex align-items-center justify-content-between">
    <a href="dashboard.php">
        <img src="../images/logo1.png" alt="Pickleball Hub Logo" class="logo" />
    </a>
    <a href="logout.php" class="btn btn-outline-dark btn-sm">LOG OUT</a>
</div>

<style>
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #ffffff;
        height: 80px;
        padding: 0 30px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
    }

    .logo {
        height: 60px;
        width: auto;
        object-fit: contain;
    }
</style>
