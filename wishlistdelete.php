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
    
    // Prepare the DELETE query to remove the property from the user's wishlist
    $sql = "DELETE FROM wishlist WHERE uid = '$uid' AND pid = '$pid'";
    
    // Execute the DELETE query
    $result = mysqli_query($con, $sql);
    
    // Check if the deletion was successful
    if($result) {
        // Redirect back to the wishlist page with a success message
        $msg = "<p class='alert alert-success'>Property removed from wishlist successfully.</p>";
        header("Location: wishlist_get.php?msg=" . urlencode($msg));
        exit();
    } else {
        // If deletion fails, redirect back to the wishlist page with an error message
        $msg = "<p class='alert alert-danger'>Failed to remove property from wishlist.</p>";
        header("Location: wishlist_get.php?msg=" . urlencode($msg));
        exit();
    }
} else {
    // If PID is not provided in the URL, redirect back to the wishlist page
    header("Location: wishlist_get.php");
    exit();
}

// Close the database connection
// mysqli_close($con);
?>
