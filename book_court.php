<?php
session_start();
require('admin/includes/db_config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $user_id = $_SESSION['user_id'];
    $court_id = intval($_POST['court_id']);
    $booking_date = $_POST['booking_date'];
    $timeslot = $_POST['timeslot'];
    $duration = floatval($_POST['duration']); // allow decimal duration

    // Validate inputs
    if(empty($booking_date) || empty($timeslot) || $duration <= 0){
        echo "<script>alert('Please fill all fields correctly.'); history.back();</script>";
        exit;
    }

    // Fetch court price
    $stmt = mysqli_prepare($conn, "SELECT price FROM courts WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $court_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $court_price);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if(!$court_price){
        echo "<script>alert('Invalid court selected.'); history.back();</script>";
        exit;
    }

    $total_price = $court_price * $duration;

    // Check if slot already booked
    $stmt = mysqli_prepare($conn, "SELECT id FROM bookings WHERE court_id=? AND booking_date=? AND timeslot=? AND status!='Cancelled'");
    mysqli_stmt_bind_param($stmt, "iss", $court_id, $booking_date, $timeslot);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) > 0){
        mysqli_stmt_close($stmt);
        echo "<script>alert('This slot is already booked. Please select another.'); history.back();</script>";
        exit;
    }
    mysqli_stmt_close($stmt);

    // Insert booking
    $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, court_id, booking_date, timeslot, duration, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
    mysqli_stmt_bind_param($stmt, "iissid", $user_id, $court_id, $booking_date, $timeslot, $duration, $total_price);
    $exec = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if($exec){
        echo "<script>alert('Booking successful!'); window.location='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Booking failed. Please try again.'); history.back();</script>";
    }
}
?>
