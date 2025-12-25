<?php
require('includes/essentials.php');
require('includes/db_config.php');
adminLogin();
session_regenerate_id(true);

// Fetch stats
$users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$courts_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM courts"))['total'];
$bookings_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings"))['total'];
$memberships_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM memberships"))['total'];

// Fetch last 5 bookings
$recent_bookings = mysqli_query($conn, "
    SELECT b.id, u.username, c.name AS court_name, b.booking_date, b.status 
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN courts c ON b.court_id = c.id
    ORDER BY b.booking_date DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Dashboard</title>
    <?php require('includes/links.php'); ?>
    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            <?php require('includes/admin_navbar.php'); ?>
            <?php require('includes/admin_sidebar.php'); ?>

            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Welcome, Admin 👋</h3>
                </div>


                <div class="row">
                    <div class="col-md-3">
                        <div class="card shadow-sm text-center p-3">
                            <h5>Users</h5>
                            <h2><?= $users_count ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm text-center p-3">
                            <h5>Courts</h5>
                            <h2><?= $courts_count ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm text-center p-3">
                            <h5>Bookings</h5>
                            <h2><?= $bookings_count ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm text-center p-3">
                            <h5>Memberships</h5>
                            <h2><?= $memberships_count ?></h2>
                        </div>
                    </div>
                </div>


                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-dark text-light">
                        <h5 class="mb-0">Recent Bookings</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Court</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($recent_bookings) > 0) {
                                    $i = 1;
                                    while ($row = mysqli_fetch_assoc($recent_bookings)) {
                                        $status_class = 'secondary';
                                        if ($row['status'] == 'Confirmed') $status_class = 'success';
                                        elseif ($row['status'] == 'Pending') $status_class = 'warning';
                                        elseif ($row['status'] == 'Cancelled') $status_class = 'danger';
                                ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= $row['username'] ?></td>
                                            <td><?= $row['court_name'] ?></td>
                                            <td><?= $row['booking_date'] ?></td>
                                            <td><span class="badge bg-<?= $status_class ?>"><?= $row['status'] ?></span></td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No bookings found</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <?php require('includes/scripts.php'); ?>
</body>

</html>