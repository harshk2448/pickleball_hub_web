<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require('admin/includes/db_config.php');

if (!isset($_GET['id'])) {
    die("Invalid court ID.");
}

$court_id = intval($_GET['id']);
$court_query = mysqli_query($conn, "SELECT * FROM courts WHERE id = $court_id");

if (mysqli_num_rows($court_query) == 0) {
    die("Court not found.");
}

$court = mysqli_fetch_assoc($court_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($court['name']) ?> - Court Details</title>
<?php require('includes/links.php'); ?>
</head>
<body>
<?php require('includes/header.php'); ?>

<div class="container mt-5">
    <h2><?= htmlspecialchars($court['name']) ?></h2>
    <p><strong>Location:</strong> <?= htmlspecialchars($court['location']) ?></p>
    <p><strong>Price:</strong> ₹<?= number_format($court['price'],2) ?>/hour</p>
    <?php if(!empty($court['image']) && file_exists("admin/uploads/courts/".$court['image'])): ?>
        <img src="admin/uploads/courts/<?= $court['image'] ?>" style="width:300px;">
    <?php endif; ?>

    <hr>
    <h4>Book this court</h4>

    <form id="bookingForm" method="POST" action="book_court.php">
        <input type="hidden" name="court_id" value="<?= $court['id'] ?>">

        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="booking_date" id="booking_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="mb-3">
            <label>Time Slot</label>
            <select name="timeslot" id="timeslot" class="form-control" required>
                <option value="">Select a date first</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Duration (hours)</label>
            <input type="number" name="duration" class="form-control" min="1" max="5" required>
        </div>

        <button type="submit" class="btn btn-success">Book Now</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#booking_date').on('change', function() {
    var date = $(this).val();
    var court_id = <?= $court['id'] ?>;

    if(date) {
        $.ajax({
            url: 'fetch_timeslots.php',
            type: 'POST',
            data: {date: date, court_id: court_id},
            success: function(response) {
                $('#timeslot').html(response);
            }
        });
    } else {
        $('#timeslot').html('<option value="">Select a date first</option>');
    }
});
</script>
</body>
</html>
