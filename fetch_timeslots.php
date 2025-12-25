<?php
session_start();
require('admin/includes/db_config.php');

if(isset($_POST['date']) && isset($_POST['court_id'])) {
    $date = $_POST['date'];
    $court_id = intval($_POST['court_id']);

    // Define available slots (example)
    $all_slots = ["10:00","11:00","12:00","13:00","14:00","15:00","16:00","17:00","18:00","19:00"];

    // Fetch booked slots for this date (exclude cancelled bookings)
    $stmt = mysqli_prepare($conn, "SELECT timeslot FROM bookings WHERE court_id=? AND booking_date=? AND status!='Cancelled'");
    mysqli_stmt_bind_param($stmt, "is", $court_id, $date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $booked_slots = [];
    while($row = mysqli_fetch_assoc($result)) {
        $booked_slots[] = $row['timeslot'];
    }
    mysqli_stmt_close($stmt);

    // Show only available slots
    foreach($all_slots as $slot) {
        if(!in_array($slot, $booked_slots)) {
            echo "<option value='" . htmlspecialchars($slot) . "'>" . htmlspecialchars($slot) . "</option>";
        }
    }
}
?>
