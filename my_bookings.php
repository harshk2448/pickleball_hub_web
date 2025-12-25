<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require('admin/includes/db_config.php');

$user_id = $_SESSION['user_id'];

// Cancel booking (only if pending)
if (isset($_POST['cancel_booking'])) {
    $booking_id = intval($_POST['booking_id']);
    mysqli_query($conn, "UPDATE bookings SET status='Cancelled' WHERE id=$booking_id AND user_id=$user_id AND status='Pending'");
    echo "<script>alert('Booking cancelled successfully!'); window.location='my_bookings.php';</script>";
    exit;
}

// Fetch bookings for this user
$bookings = mysqli_query($conn, "
    SELECT b.id, b.booking_date, b.timeslot, b.duration, b.total_price, b.status,
           c.name AS court_name, c.location AS court_location
    FROM bookings b
    JOIN courts c ON b.court_id = c.id
    WHERE b.user_id = $user_id
    ORDER BY b.booking_date DESC, b.timeslot ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings</title>
<?php require('includes/links.php'); ?>
<style>
.table th, .table td { vertical-align: middle; }
.status-pending { color: orange; font-weight: bold; }
.status-approved { color: green; font-weight: bold; }
.status-cancelled { color: red; font-weight: bold; }
</style>
</head>
<body>
<?php require('includes/header.php'); ?>

<div class="container my-5">
<h2 class="mb-4 text-center">My Bookings</h2>

<div class="table-responsive">
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Court</th>
            <th>Location</th>
            <th>Date</th>
            <th>Time Slot</th>
            <th>Duration</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if(mysqli_num_rows($bookings) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($bookings)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['court_name']) ?></td>
                    <td><?= htmlspecialchars($row['court_location']) ?></td>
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
                        <?php if($row['status']=='Pending'): ?>
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                <button type="submit" name="cancel_booking" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">N/A</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="9" class="text-center">No bookings found</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
</div>

<?php require('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
