<?php
session_start();
include("config.php");

if(isset($_SESSION['uid'])) {
    // User is logged in
    $uid = $_SESSION['uid'];
    
    // Check if the property ID is provided
    if(isset($_GET['pid'])) {
        $pid = $_GET['pid'];
        
        // Add the property to the wishlist
        if(addToWishlist($uid, $pid, $con)) {
            // Property added successfully
            echo "Property added successfully!";
        } else {
            // Property already in wishlist
            echo "Property already in wishlist!";
        }
    } else {
        // Property ID not provided
        echo "Error: Property ID not provided!";
    }
} 
else {
    // User is not logged in
    http_response_code(401); // Unauthorized
    echo "Error: User not logged in!";
}

// Function to add property to wishlist
function addToWishlist($uid, $pid, $con) {
    // Check if the property is already in the wishlist for the user
    $stmt_check = $con->prepare("SELECT wid FROM wishlist WHERE uid = ? AND pid = ?");
    $stmt_check->bind_param("ii", $uid, $pid);
    $stmt_check->execute();
    $stmt_check->store_result();
    
    // If the property is not already in the wishlist, add it
    if($stmt_check->num_rows == 0) {
        $stmt_check->close();
        
        // Add the property to the wishlist
        $stmt_add = $con->prepare("INSERT INTO wishlist (uid, pid) VALUES (?, ?)");
        $stmt_add->bind_param("ii", $uid, $pid);
        $stmt_add->execute();
        $stmt_add->close();
        return true;
    } else {
        $stmt_check->close();
        return false;
    }
}

?>