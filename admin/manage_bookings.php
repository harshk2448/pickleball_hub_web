<?php
require('includes/essentials.php');
require('includes/db_config.php');
adminLogin();
session_regenerate_id(true);

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'], $_POST['booking_id'])) {
        $id = intval($_POST['booking_id']);
        $action = $_POST['action'];

        if ($action === 'approve') {
            mysqli_query($conn, "UPDATE bookings SET status='Approved' WHERE id=$id");
            echo "<script>alert('Booking approved successfully'); window.location='manage_bookings.php';</script>";
            exit;
        }

        if ($action === 'cancel') {
            mysqli_query($conn, "UPDATE bookings SET status='Cancelled' WHERE id=$id");
            echo "<script>alert('Booking cancelled successfully'); window.location='manage_bookings.php';</script>";
            exit;
        }

        if ($action === 'delete') {
            mysqli_query($conn, "DELETE FROM bookings WHERE id=$id");
            echo "<script>alert('Booking deleted successfully'); window.location='manage_bookings.php';</script>";
            exit;
        }
    }
}

// Fetch bookings
$bookings = mysqli_query($conn, "
    SELECT b.id, b.booking_date, b.timeslot, b.duration, b.total_price, b.status,
           u.username AS user_name, u.email AS user_email,
           c.name AS court_name, c.location AS court_location
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN courts c ON b.court_id = c.id
    ORDER BY b.booking_date DESC, b.timeslot ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Bookings</title>
<?php require('includes/links.php'); ?>
<style>
.table th, .table td { vertical-align: middle; }
.status-pending { color: orange; font-weight: bold; }
.status-approved { color: green; font-weight: bold; }
.status-cancelled { color: red; font-weight: bold; }
</style>
</head>
<body>
<?php require('includes/admin_navbar.php'); ?>
<?php require('includes/admin_sidebar.php'); ?>

<div class="col-md-9 col-lg-10 content">
<h3 class="mb-4">Manage Bookings 📅</h3>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-light">📋 All Bookings</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Court</th>
                    <th>Date</th>
                    <th>Time Slot</th>
                    <th>Duration</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if(mysqli_num_rows($bookings) > 0):
                while($row = mysqli_fetch_assoc($bookings)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['user_name']) ?><br><small><?= htmlspecialchars($row['user_email']) ?></small></td>
                        <td><?= htmlspecialchars($row['court_name']) ?><br><small><?= htmlspecialchars($row['court_location']) ?></small></td>
                        <td><?= htmlspecialchars($row['booking_date']) ?></td>
                        <td><?= htmlspecialchars($row['timeslot']) ?></td>
                        <td><?= htmlspecialchars($row['duration']) ?> hr(s)</td>
                        <td>₹<?= number_format($row['total_price'],2) ?></td>
                        <td>
                            <?php
                            $status_class = '';
                            if($row['status']=='Pending') $status_class='status-pending';
                            elseif($row['status']=='Approved') $status_class='status-approved';
                            elseif($row['status']=='Cancelled') $status_class='status-cancelled';
                            ?>
                            <span class="<?= $status_class ?>"><?= htmlspecialchars($row['status']) ?></span>
                        </td>
                        <td>
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                <?php if($row['status']!='Approved'): ?>
                                    <button type="submit" name="action" value="approve" class="btn btn-sm btn-success mb-1">Approve</button>
                                <?php endif; ?>
                                <?php if($row['status']!='Cancelled'): ?>
                                    <button type="submit" name="action" value="cancel" class="btn btn-sm btn-warning mb-1">Cancel</button>
                                <?php endif; ?>
                                <button type="submit" name="action" value="delete" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile;
            else: ?>
                <tr><td colspan="9" class="text-center">No bookings found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<?php require('includes/scripts.php'); ?>
</body>
</html>
