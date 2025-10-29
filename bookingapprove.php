<?php
session_start(); // Start the session

include("config.php");


// Check if the user is logged in
if(!isset($_SESSION['uid'])) {
    // Redirect the user to the login page if not logged in
    header("location:login.php");
    exit(); // Ensure that no further code is executed after redirection
}

// Check if the PID (Property ID) is provided in the URL
if(isset($_GET['pid'])) {
    // Sanitize and store the PID
    $pid = mysqli_real_escape_string($con, $_GET['pid']);
    
    // Get the UID (User ID) from the session
    $uid = $_SESSION['uid'];
    
    // Prepare the SELECT query to check the booking status
    $check_sql = "SELECT status FROM booking WHERE booking_uid = '$uid' AND pid = '$pid'";
    
    // Execute the SELECT query
    $check_result = mysqli_query($con, $check_sql);
    
    // Check if the query was successful
    if($check_result) {
        // Check if there is a row returned
        if(mysqli_num_rows($check_result) > 0) {
            // Fetch the row
            $row = mysqli_fetch_assoc($check_result);
            // Check if the status is already 'accepted'
            if($row['status'] == 'Accepted') {
                $msg = "<p class='alert alert-warning'>Booking is already approved successfully.</p>";
                // Redirect the user to the booking request page or any other appropriate page
                header("Location: bookingrequest.php?msg=" . urlencode($msg));
                exit();
            } else {
                $msg = "<p class='alert alert-info'>Booking status is not 'accepted'. Status in database: ".$row['status']."</p>";
                // For debugging purposes, display the status retrieved from the database
                echo $msg;
            }
        } else {
            $msg = "<p class='alert alert-danger'>Booking does not exist.</p>";
            // Redirect the user to the booking request page or any other appropriate page
            header("Location: bookingrequest.php?msg=" . urlencode($msg));
            exit();
        }
    } else {
        // If the query fails, handle the error appropriately
        // For example, display an error message or redirect to another page
        header("Location: bookingrequest.php");
        exit();
    }
    
    // Prepare the UPDATE query to approve the booking
    $sql = "UPDATE booking SET status = 'accepted' WHERE booking_uid = '$uid' AND pid = '$pid'";
    
    // Execute the UPDATE query
    $result = mysqli_query($con, $sql);
    
    // Check if the update was successful
    if($result) {
        // If successful, display a success message
        $msg = "<p class='alert alert-success'>Booking is approved successfully.</p>";
        // Redirect the user to the booking approve page with the success message
        header("Location: bookingrequest.php?msg=" . urlencode($msg));
        exit();
    } else {
        // If update fails, display an error message
        $msg = "<p class='alert alert-danger'>Failed to approve booking.</p>";
        // Redirect the user to the booking request page with the error message
        header("Location: bookingrequest.php?msg=" . urlencode($msg));
        exit();
    }
}

// Close the database connection (if needed)
// mysqli_close($con);
?>
