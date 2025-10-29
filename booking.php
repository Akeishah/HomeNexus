<?php 
    ini_set('session.cache_limiter','public');
    session_cache_limiter(false);
    session_start();
    include("config.php");	
    $error="";
    $msg="";
    
    // Check if the user is logged in
    if(isset($_SESSION['uid'])) {
        $uid = $_SESSION['uid']; // Get user ID
        
        // Check if the property ID is provided
        if(isset($_GET['pid'])) {
            $pid = $_GET['pid']; // Get property ID
            // Query to fetch property_uid based on pid
    
            $query = "SELECT uid FROM property WHERE pid = '$pid'";
            $result = mysqli_query($con, $query);

            if($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $property_uid = $row['uid'];
            } else {
                // Property not found
                $error = "Error: Property not found!";
            }

            // Check if the form is submitted
            if(isset($_POST['book'])){
                $date=$_POST['date'];
                $time = $_POST['time'];

                // Set session variables
                $_SESSION['pid'] = $pid;

                if(isset($_SESSION['uid']) && isset($_SESSION['pid'])) {
                    $uid = $_SESSION['uid'];
                    $pid = $_SESSION['pid'];

                    // Check if booking already exists
                    $query = "SELECT * FROM booking WHERE booking_uid='$uid' AND property_uid='$property_uid' AND date='$date' AND time='$time'";
                    $res = mysqli_query($con, $query);
                    $num = mysqli_num_rows($res);
                    
                    if($num == 1) {
                        $error = "<p class='alert alert-warning'>Booking already exists</p>";
                    } 
                    else {
                        // Insert booking into database
                        $sql = "INSERT INTO booking (booking_uid, property_uid, pid, time, date, status) VALUES ('$uid', '$property_uid', '$pid', '$time', '$date', 'pending')";
                        $result = mysqli_query($con, $sql);
                        
                        if($result) {
                            $msg = "<p class='alert alert-success'>Booking Successful</p>";
                        } else {
                            $error = "<p class='alert alert-warning'>Booking Unsuccessful</p>";
                        }
                    }
                }else {
                            $error = "<p class='alert alert-warning'>Session variables not set</p>";
                        }
            } 
        }
        else {
            // Property ID not provided
            $error = "Error: Property ID not provided!";
        }
    } else {
        // User is not logged in
        $error = "Error: User not logged in!";
        header("location:login.php");
    }
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta Tags -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" href="images/favicon.ico">

    <!--	Fonts
        ========================================================-->
    <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

    <!--	Css Link
        ========================================================-->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
    <link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
    <link rel="stylesheet" type="text/css" href="css/layerslider.css">
    <link rel="stylesheet" type="text/css" href="css/color.css">
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/login.css">

    <!--	Title
        =========================================================-->
    <title>HomeNexus</title>
    </head>
    <body>

    <!--	Page Loader
    =============================================================
    <div class="page-loader position-fixed z-index-9999 w-100 bg-white vh-100">
        <div class="d-flex justify-content-center y-middle position-relative">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
        </div>
        </div>
    </div>
    --> 


    <div id="page-wrapper">
        <div class="row"> 
            <!--	Header start  -->
            <?php include("include/header.php");?>
            <!--	Header end  -->       
            
            <!--	Banner   --->
            <div class="banner-full-row page-banner" style="background-image:url('images/breadcromb.jpg');">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <h2 class="page-name float-left text-white text-uppercase mt-1 mb-0"><b>Property Booking</b></h2>
                        </div>
                        <div class="col-md-6">
                            <nav aria-label="breadcrumb" class="float-left float-md-right">
                                <ol class="breadcrumb bg-transparent m-0 p-0">
                                    <li class="breadcrumb-item text-white"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active">Property Booking</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <!--	Banner   --->

            <div class="page-wrappers login-body full-row bg-gray">
                <div class="login-wrapper">
                    <div class="container">
                        <div class="loginbox">
                            <div class="login-right">
                                <div class="login-right-wrap">
                                    <h1>Booking</h1>
                                    <?php echo $error; ?><?php echo $msg; ?>

                                    <!-- Form -->
                                    <form method="post" enctype="multipart/form-data" id="bookingForm">
                                    <div class="form-group">
                                        Time: <input type="time" name="time" id="time" class="form-control" placeholder="Your Time*" maxlength="10" required>
                                    </div>

                                    <div class="form-group">
                                        Date:<input type="date" id="date" name="date" class="form-control" maxlength="10" required>
                                    </div>
                                    
                                    <button class="btn btn-success" name="book" value="Book" type="submit">Book</button>
                                </form>
                                <!-- End Form -->

                                <script>
                                document.getElementById('bookingForm').addEventListener('submit', function(event) {
                                    // Get the selected date and time
                                    var selectedDate = new Date(document.getElementById('date').value);
                                    var selectedTime = document.getElementById('time').value;
                                    var selectedDateTime = new Date(selectedDate.toDateString() + ' ' + selectedTime);

                                    // Get the current date and time
                                    var currentDate = new Date();
                                    var currentDateTime = new Date(currentDate.toDateString() + ' ' + currentDate.getHours() + ':' + currentDate.getMinutes());

                                    // Check if the selected date and time are in the past
                                    if (selectedDateTime <= currentDateTime) {
                                        // Display an error message
                                        $msg = "<p class='alert alert-danger'>Please select the future Date or Time</p>";
                                        header("Location: bookinglist.php?msg=" . urlencode($msg));
                                        exit();
                                    }
                                });
                                </script>
                                    
                                    <!-- Social Login -->
                                    <!-- <div class="social-login">
                                        <span>Register with</span>
                                        <a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#" class="google"><i class="fab fa-google"></i></a>
                                        <a href="#" class="facebook"><i class="fab fa-twitter"></i></a>
                                        <a href="#" class="google"><i class="fab fa-instagram"></i></a>
                                    </div> -->
                                    <!-- /Social Login -->
                                    
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!--	login  -->
            
            
            <!--	Footer   start-->
            <?php include("include/footer.php");?>
            <!--	Footer   start-->
            
            <!-- Scroll to top --> 
            <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a> 
            <!-- End Scroll To top --> 
        </div>
    </div>
    <!-- Wrapper End --> 

    <!--	Js Link
    ============================================================--> 
    <script src="js/jquery.min.js"></script> 
    <!--jQuery Layer Slider --> 
    <script src="js/greensock.js"></script> 
    <script src="js/layerslider.transitions.js"></script> 
    <script src="js/layerslider.kreaturamedia.jquery.js"></script> 
    <!--jQuery Layer Slider --> 
    <script src="js/popper.min.js"></script> 
    <script src="js/bootstrap.min.js"></script> 
    <script src="js/owl.carousel.min.js"></script> 
    <script src="js/tmpl.js"></script> 
    <script src="js/jquery.dependClass-0.1.js"></script> 
    <script src="js/draggable-0.1.js"></script> 
    <script src="js/jquery.slider.js"></script> 
    <script src="js/wow.js"></script> 
    <script src="js/custom.js"></script>
    </body>
    </html>