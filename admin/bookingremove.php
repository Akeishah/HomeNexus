<?php
session_start();
require("config.php");

// Check if the user is logged in
if(!isset($_SESSION['auser'])) {
    header("location:index.php");
    exit();
}

// Check if booking ID is provided
if(isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    
    // Perform deletion operation in the database
    $delete_query = "DELETE FROM booking WHERE bid = $booking_id";
    $delete_result = mysqli_query($con, $delete_query);
    
    if($delete_result) {
        // Booking deleted successfully
        $msg = "<p class='alert alert-success'>Booking deleted successfully.</p>";
    } else {
        // Failed to delete booking
        $msg = "<p class='alert alert-warning'>Failed to delete booking.</p>";
    }
} else {
    // Booking ID not provided
    $msg = "<p class='alert alert-danger'>Booking ID not provided.</p>";
}

// Redirect back to the booking view page with the message
header("location:bookingview.php?msg=" . urlencode($msg));
exit();
?>