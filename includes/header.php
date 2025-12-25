<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    .custom-navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #ffffff;
        height: 100px;
        padding: 0 30px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
    }

    .logo img {
        height: 200px;
        width: auto;
        object-fit: contain;
    }

    .nav-links {
        list-style: none;
        display: flex;
        gap: 25px;
        margin: 0;
    }

    .nav-links li a {
        text-decoration: none;
        color: #1f2937;
        font-weight: 500;
        font-size: 16px;
        transition: color 0.3s ease;
    }

    .nav-links li a:hover {
        color: #22C55E;
    }

    @media (max-width: 768px) {
        .custom-navbar {
            flex-direction: column;
            height: auto;
            padding: 20px;
            align-items: flex-start;
        }

        .nav-links {
            flex-direction: column;
            gap: 10px;
            margin-top: 10px;
        }
    }

    .btn {
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }

    .green {
        background-color: #00b76f;
        color: white;
    }

    .btn.green:hover {
        background-color: #16a34a;
        color: #ffffff;
        transform: scale(1.05);
    }
</style>

<header>
    <nav class="custom-navbar">
        <div class="logo">
            <a href="index.php"><img src="/pickleball_hub/images/logo1.png" alt="Pickleball Hub Logo" /></a>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="court.php">Courts</a></li>
            <li><a href="facilities.php">Facilities</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="about.php">About Us</a></li>

            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="#">👋 Hi, <?= htmlspecialchars($_SESSION['user_name']); ?></a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login/Signup</a></li>
            <?php endif; ?>
        </ul>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="my_bookings.php"><button class="btn green">MY BOOKING</button></a>
        <?php else: ?>
            <a href="login.php"><button class="btn green">Book Now</button></a>
        <?php endif; ?>
    </nav>
</header>
