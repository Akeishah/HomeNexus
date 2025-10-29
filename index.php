<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
			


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
<link rel="stylesheet" type="text/css" href="css/color.css" id="color-change">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
<link rel="stylesheet" type="text/css" href="css/style.css">

<!--	Title
	=========================================================-->
<title>HomeNexus</title>
</head>
<body>

<!--	Page Loader  -->
<!-- <div class="page-loader position-fixed z-index-9999 w-100 bg-white vh-100">
    <div class="d-flex justify-content-center y-middle position-relative">
        <img src="images/logo/loading.gif" alt="Loading..." width="20%" height="20%">
    </div>
</div>  -->
<!--	Page Loader  -->

<div id="page-wrapper">
    <div class="row"> 
        <!--	Header start  -->
		<?php include("include/header.php");?>
        <!--	Header end  -->
		
        <!--	Banner Start   -->
        <div class="overlay-black w-100 slider-banner1 position-relative" style="background-image: url('images/banner/banner.jpg'); background-size: cover; background-position: center center; background-repeat: no-repeat;">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-lg-12">
                        <div class="text-white">
                            <h1 class="mb-4"><span class="text-success">Let us</span><br>
                            Guide you Home</h1>
                            <form method="post" action="propertygrid.php">
                                <div class="row">
                                    <div class="col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <select class="form-control" name="type">
                                                <option value="">Select Type</option>
												<option value="apartment">Apartment</option>
												<option value="flat">Flat</option>
												<option value="building">Building</option>
												<option value="house">House</option>
												<option value="villa">Villa</option>
												<option value="office">Office</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <select class="form-control" name="stype">
                                                <option value="">Select Status</option>
												<option value="rent">Rent</option>
												<option value="sale">Sale</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="city" placeholder="Enter City" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-lg-2">
                                        <div class="form-group">
                                            <button type="submit" name="filter" class="btn btn-success w-100">Search Property</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--	Banner End  -->
        
        <!--	Text Block One
		======================================================-->
        <div class="full-row bg-gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h2 class="text-secondary double-down-line text-center mb-5">What We Do</h2></div>
                </div>
                <div class="text-box-one">
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="p-4 text-center hover-bg-white hover-shadow rounded mb-4 transation-3s"> 
								<i class="text-success flat-medium" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="-2 -2 49 49" height="49" width="49"><g id="building-office--travel-places-building-office"><path id="Rectangle 57" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="M26.821874999999995 3.2737499999999997a5.034375 5.034375 0 0 1 4.592812499999999 4.6828125C31.638749999999995 11.0690625 31.874999999999996 15.912187499999996 31.874999999999996 22.499999999999996c0 8.0671875 -0.17718749999999997 13.90875 -0.30374999999999996 17.045624999999998A2.7553124999999996 2.7553124999999996 0 0 1 28.801875 42.18749999999999L17.343749999999996 42.18749999999999 5.895 42.18749999999999a2.7637499999999995 2.7637499999999995 0 0 1 -2.7749999999999995 -2.6531249999999997C2.9934374999999998 36.324374999999996 2.8124999999999996 30.3590625 2.8124999999999996 22.499999999999996c0 -6.4293749999999985 0.24187499999999998 -11.326875 0.46874999999999994 -14.500312499999998a5.078437499999999 5.078437499999999 0 0 1 4.624687499999999 -4.729687499999999C10.404375 3.0393749999999997 13.770937499999999 2.8124999999999996 17.343749999999996 2.8124999999999996c3.5915624999999993 0 6.975 0.22874999999999998 9.478124999999999 0.46124999999999994Z" stroke-width="4"></path><path id="Subtract" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="m28.801875 42.18749999999999 10.378124999999999 0a2.7721874999999994 2.7721874999999994 0 0 0 2.7824999999999998 -2.6587499999999995c0.09937499999999999 -2.52 0.22499999999999998 -6.562499999999999 0.22499999999999998 -10.934999999999999 0 -3.3403124999999996 -0.14625 -6.3515625 -0.3046875 -8.626874999999998 -0.17625 -2.55 -2.1524999999999994 -4.554374999999999 -4.7034375 -4.731562499999999a97.38281249999999 97.38281249999999 0 0 0 -5.4140625 -0.22593749999999996" stroke-width="4"></path><path id="Intersect" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="m21.952499999999997 42.18749999999999 0.005625 -0.09843749999999998c0.040312499999999994 -1.03125 0.073125 -2.5096874999999996 0.073125 -4.589062499999999 0 -2.0793749999999998 -0.0328125 -3.5578124999999994 -0.073125 -4.589062499999999 -0.055312499999999994 -1.3949999999999998 -0.8343749999999999 -2.574375 -2.2171875 -2.765625A17.60625 17.60625 0 0 0 17.343749999999996 29.999999999999996a17.60625 17.60625 0 0 0 -2.3971875 0.14531249999999998c-1.3828125 0.19124999999999998 -2.1618749999999998 1.3706249999999998 -2.2171875 2.765625 -0.040312499999999994 1.03125 -0.073125 2.5096874999999996 -0.073125 4.589062499999999a119.0465625 119.0465625 0 0 0 0.07875 4.687499999999999" stroke-width="4"></path><path id="Vector 860" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="M12.187499999999998 11.249999999999998v1.8749999999999998" stroke-width="4"></path><path id="Vector 862" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="M12.187499999999998 21.562499999999996v1.8749999999999998" stroke-width="4"></path><path id="Vector 861" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="M22.499999999999996 11.249999999999998v1.8749999999999998" stroke-width="4"></path><path id="Vector 863" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="M22.499999999999996 21.562499999999996v1.8749999999999998" stroke-width="4"></path></g></svg></i>
                                <h5 class="text-secondary hover-text-success py-3 m-0"><a href="#">Selling Service</a></h5>
                                <p>Simplify selling with our dedicated services. List confidently, navigate effortlessly."</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="p-4 text-center hover-bg-white hover-shadow rounded mb-4 transation-3s"> 
								<i class="text-success flat-medium" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="-1 -1 49 49" height="49" width="49"><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M30.354166666666664 42.104166666666664h-3.9166666666666665v-9.791666666666666h3.9166666666666665" stroke-width="3"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M26.4375 38.1875h3.9166666666666665" stroke-width="3"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M44.0625 42.104166666666664v-9.791666666666666" stroke-width="3"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M42.104166666666664 32.3125h3.9166666666666665" stroke-width="3"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M18.604166666666664 42.104166666666664v-9.791666666666666" stroke-width="3"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M18.604166666666664 32.3125h3.9166666666666665V35.25l-3.9166666666666665 1.9583333333333333" stroke-width="3"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="m22.520833333333332 42.104166666666664 -3.9166666666666665 -4.895833333333333" stroke-width="3"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M34.27083333333333 42.104166666666664v-9.791666666666666l3.9166666666666665 9.791666666666666v-9.791666666666666" stroke-width="3"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M34.27083333333333 26.4375V10.255791666666667" stroke-width="4"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M4.895833333333333 10.255791666666667V34.27083333333333h7.833333333333333" stroke-width="4"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M38.1875 12.729166666666666 19.583333333333332 0.9791666666666666l-18.604166666666664 11.75" stroke-width="4"></path><path stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M22.520833333333332 15.666666666666666 19.583333333333332 17.625 16.645833333333332 15.666666666666666V12.729166666666666l2.9375 -1.9583333333333333 2.9375 1.9583333333333333V15.666666666666666Z" stroke-width="4"></path></svg></i>
                                <h5 class="text-secondary hover-text-success py-3 m-0"><a href="#">Rental Service</a></h5>
                                <p>Simplify your rental search effortlessly - cozy to spacious homes tailored to you. Find your ideal living space with ease.</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="p-4 text-center hover-bg-white hover-shadow rounded mb-4 transation-3s"> 
								<i class="text-success flat-medium" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 49 49" height="49" width="49"><g id="task-list--task-list-work"><path id="Subtract" fill="#188635" fill-rule="evenodd" d="M24.5 1.75C19.712 1.75 15.841 1.8935000000000002 11.833499999999999 2.17a8.4805 8.4805 0 0 0 -7.889 7.9275A230.335 230.335 0 0 0 3.5 24.5c0 4.935 0.154 9.751 0.4445 14.4025a8.4805 8.4805 0 0 0 7.889 7.9275c4.0075 0.2765 7.875 0.42 12.666500000000001 0.42 4.788 0 8.659 -0.14350000000000002 12.666500000000001 -0.42a8.4805 8.4805 0 0 0 7.889 -7.9275 230.31400000000002 230.31400000000002 0 0 0 0.371 -20.334999999999997 8.4385 8.4385 0 0 0 -1.624 -4.7844999999999995c-3.164 -4.3085 -5.726 -7.038500000000001 -9.911999999999999 -10.269A8.323 8.323 0 0 0 28.979999999999997 1.799 204.631 204.631 0 0 0 24.5 1.75Zm-3.1185 10.311a2.1875 2.1875 0 0 1 -0.308 3.08c-1.344 1.099 -2.2155 1.9739999999999998 -2.9225 2.968 -0.714 1.0045 -1.33 2.2295 -2.0545 4.109a2.1875 2.1875 0 0 1 -3.5314999999999994 0.8155l-3.22 -2.996a2.1875 2.1875 0 0 1 2.9785 -3.2025l0.9660000000000001 0.896a17.150000000000002 17.150000000000002 0 0 1 1.295 -2.156c1.015 -1.428 2.205 -2.583 3.717 -3.822a2.1875 2.1875 0 0 1 3.08 0.308ZM21.07 29.2635a2.1875 2.1875 0 0 0 -2.7720000000000002 -3.388c-1.512 1.2389999999999999 -2.702 2.394 -3.717 3.8255a17.1815 17.1815 0 0 0 -1.295 2.1525l-0.9660000000000001 -0.896a2.1875 2.1875 0 1 0 -2.975 3.2025l3.2165 2.996a2.1875 2.1875 0 0 0 3.5314999999999994 -0.8155c0.7244999999999999 -1.8795000000000002 1.3405 -3.101 2.0545 -4.1055 0.7070000000000001 -0.9974999999999999 1.575 -1.8725 2.9225 -2.975Zm4.997999999999999 -10.073c0 -1.2075 0.9800000000000001 -2.1875 2.1875 -2.1875h8.75a2.1875 2.1875 0 1 1 0 4.375h-8.75a2.1875 2.1875 0 0 1 -2.1875 -2.1875Zm2.1875 12.705a2.1875 2.1875 0 1 0 0 4.375h8.75a2.1875 2.1875 0 1 0 0 -4.375h-8.75Z" clip-rule="evenodd" stroke-width="1"></path></g></svg></i>
                                <h5 class="text-secondary hover-text-success py-3 m-0"><a href="#">Property Listing</a></h5>
                                <p>Empower your property showcase with our streamlined listing services.</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="p-4 text-center hover-bg-white hover-shadow rounded mb-4 transation-3s"> 
								<i class="text-success flat-medium" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 49 49" height="49" width="49"><g id="3d-rotate-y-axis"><path id="Union" fill="#188635" fill-rule="evenodd" d="M27.125 3.5a2.625 2.625 0 0 0 -5.25 0v28.8295l0 13.1705a2.625 2.625 0 0 0 5.25 0V34.8845c3.9619999999999997 -0.203 8.302 -0.8574999999999999 11.942 -1.9949999999999999 2.2155 -0.6965 4.3469999999999995 -1.624 5.9745 -2.863 1.6275000000000002 -1.2425 3.0835 -3.073 3.0835 -5.5264999999999995 0 -2.0475 -1.029 -3.6434999999999995 -2.233 -4.774 -1.1795 -1.113 -2.681 -1.939 -4.122999999999999 -2.5585a27.139 27.139 0 0 0 -2.4499999999999997 -0.91 20.895 20.895 0 0 1 0.47250000000000003 -0.672 2.6390000000000002 2.6390000000000002 0 0 0 0.1085 -3.003 2.4675 2.4675 0 0 0 -3.0275 -0.9520000000000001c-2.317 0.9275 -4.6095 2.4219999999999997 -6.23 4.1825a1.75 1.75 0 0 0 -0.4305 1.505c0.434 2.3520000000000003 1.582 4.8335 3.0555 6.8495a2.4675 2.4675 0 0 0 3.0695 0.805 2.6390000000000002 2.6390000000000002 0 0 0 1.505 -2.604 20.8705 20.8705 0 0 1 -0.0525 -1.0885c0.6475 0.21 1.295 0.4445 1.9005 0.7070000000000001 1.169 0.504 2.0509999999999997 1.0394999999999999 2.604 1.561 0.532 0.49699999999999994 0.5810000000000001 0.805 0.5810000000000001 0.9520000000000001 0 0.1715 -0.07350000000000001 0.63 -1.015 1.351 -0.9450000000000001 0.7174999999999999 -2.4255 1.421 -4.361 2.0265 -3.0695 0.9590000000000001 -6.853 1.5505 -10.374 1.75L27.125 3.5ZM7.5809999999999995 19.543999999999997a2.625 2.625 0 0 1 -0.49000000000000005 3.6820000000000004c-0.889 0.6755 -0.9660000000000001 1.106 -0.9660000000000001 1.274 0 0.168 0.07 0.616 0.9800000000000001 1.3195000000000001a2.625 2.625 0 0 1 -3.22 4.151C2.2960000000000003 28.731499999999997 0.875 26.915000000000003 0.875 24.5c0 -2.492 1.505 -4.2875000000000005 3.0275 -5.446a2.625 2.625 0 0 1 3.6784999999999997 0.49000000000000005Zm8.599499999999999 0.546a2.625 2.625 0 0 0 -0.861 -5.18c-0.77 0.1295 -1.7535 0.315 -2.835 0.5740000000000001a2.625 2.625 0 1 0 1.2075 5.109999999999999c0.9520000000000001 -0.2275 1.82 -0.392 2.4884999999999997 -0.504ZM19.95 32.182500000000005a2.625 2.625 0 0 1 -2.9645 2.2365 46.592 46.592 0 0 1 -4.69 -0.8785000000000001 2.625 2.625 0 0 1 1.2355 -5.1065000000000005 41.342 41.342 0 0 0 4.1825 0.784 2.625 2.625 0 0 1 2.2365 2.9645Z" clip-rule="evenodd" stroke-width="1"></path></g></svg></i>
                                <h5 class="text-secondary hover-text-success py-3 m-0"><a href="#">3D View</a></h5>
                                <p>Elevate listings with captivating 3D views, transforming presentations innovatively.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<!-----  Our Services  ---->
		
        <!--	Recent Properties  -->
        <div class="full-row">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="text-secondary double-down-line text-center mb-4">Recent Property</h2>
                    </div>
                    <!--- <div class="col-md-6">
                        <ul class="nav property-btn float-right" id="pills-tab" role="tablist">
                            <li class="nav-item"> <a class="nav-link py-3 active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">New</a> </li>
                            <li class="nav-item"> <a class="nav-link py-3" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Featured</a> </li>
                            <li class="nav-item"> <a class="nav-link py-3" id="pills-contact-tab2" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Top Sale</a> </li>
                            <li class="nav-item"> <a class="nav-link py-3" id="pills-contact-tab3" data-toggle="pill" href="#pills-resturant" role="tab" aria-controls="pills-contact" aria-selected="false">Best Sale</a> </li>
                        </ul>
                    </div> --->
                    <div class="col-md-12">
                        <div class="tab-content mt-4" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home">
                                <div class="row">
								
									<?php 
                                    
                                    $query=mysqli_query($con,"SELECT property.*, user.uname,user.utype,user.uimage FROM `property`,`user` WHERE property.uid=user.uid ORDER BY date DESC LIMIT 9");
										while($row=mysqli_fetch_array($query))
										{
									?>
								
                                    <div class="col-md-6 col-lg-4">
                                        <div class="featured-thumb hover-zoomer mb-4">
                                            <div class="overlay-black overflow-hidden position-relative"> <img src="admin/property/<?php echo $row['18'];?>" alt="pimage">
                                                <div class="featured bg-success text-white">New</div>
                                                <div class="sale bg-success text-white text-capitalize">For <?php echo $row['5'];?></div>
                                                <div class="price text-primary"><b>Rs.<?php echo $row['13'];?> </b><span class="text-white"><?php echo $row['12'];?> Sqft</span></div>
                                            </div>
                                            <div class="featured-thumb-data shadow-one">
                                                <div class="p-3">
                                                <div class="float-right"><button class=" bg-success rounded text-white d-table px-3 py-2" onclick="addToWishlist(<?php echo $row['pid']; ?>)"><i class="fa fa-heart" aria-hidden="true"></i> WishList</button></div>
                                                <script>
                            function addToWishlist(pid) {
                                $.ajax({
                                    url: 'wishlist.php', // PHP script to handle adding to wishlist
                                    method: 'GET',
                                    data: { pid: pid },
                                    success: function(response) {
                                        // Handle success
                                        alert(response); // Display success or error message
                                    },
                                    error: function(xhr, status, error) {
                                        // Handle errors
                                        if(xhr.status == 401) {
                                            // Redirect to login page
                                            window.location.href = 'login.php';
                                        } else {
                                            // Display general error message
                                            console.error(xhr.responseText);
                                        }
                                    }
                                });
                            }
                            </script>
                                                    <h5 class="text-secondary hover-text-success mb-2 text-capitalize"><a href="propertydetail.php?pid=<?php echo $row['0'];?>"><?php echo $row['1'];?></a></h5>
                                                    <span class="location text-capitalize"><i class="fas fa-map-marker-alt text-success"></i> <?php echo $row['14'];?></span> </div>
                                                <div class="bg-gray quantity px-4 pt-4">
                                                    <ul>
                                                        <li><span><?php echo $row['12'];?></span> Sqft</li>
                                                        <li><span><?php echo $row['6'];?></span> Beds</li>
                                                        <li><span><?php echo $row['7'];?></span> Baths</li>
                                                        <li><span><?php echo $row['9'];?></span> Kitchen</li>
                                                        <li><span><?php echo $row['8'];?></span> Balcony</li>
                                                        
                                                    </ul>
                                                </div>
                                                <div class="p-4 d-inline-block w-100">
                                                    <div class="float-left text-capitalize"><i class="fas fa-user text-success mr-1"></i>By : <?php echo $row['uname'];?></div>
                                                    <div class="float-right"><i class="far fa-calendar-alt text-success mr-1"></i> <?php echo date('d-m-Y', strtotime($row['date']));?></div> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									<?php } ?>

                                </div>
                            </div>
                            
                            
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<!--	Recent Properties  -->
        
        <!--	Why Choose Us -->
        <!-- <div class="full-row living bg-one overlay-secondary-half" style="background-image: url('images/01.jpg'); background-size: cover; background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-lg-6">
                        <div class="living-list pr-4">
                            <h3 class="pb-4 mb-3 text-white">Why Choose Us</h3>
                            <ul>
                                <li class="mb-4 text-white d-flex"> 
									<i class="flaticon-reward flat-medium float-left d-table mr-4 text-success" aria-hidden="true"></i>
									<div class="pl-2">
										<h5 class="mb-3">Top Rated</h5>
										<p>This is a dummy text for filling out spaces. This is just a dummy text for filling out blank spaces.</p>
									</div>
                                </li>
                                <li class="mb-4 text-white d-flex"> 
									<i class="flaticon-real-estate flat-medium float-left d-table mr-4 text-success" aria-hidden="true"></i>
									<div class="pl-2">
										<h5 class="mb-3">Experience Quality</h5>
										<p>This is a dummy text for filling out spaces. This is just a dummy text for filling out blank spaces.</p>
									</div>
                                </li>
                                <li class="mb-4 text-white d-flex"> 
									<i class="flaticon-seller flat-medium float-left d-table mr-4 text-success" aria-hidden="true"></i>
									<div class="pl-2">
										<h5 class="mb-3">Experienced Agents</h5>
										<p>This is a dummy text for filling out spaces. This is just a dummy text for filling out blank spaces.</p>
									</div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
		<!--	why choose us -->
		
		<!--	How it work -->
        <div class="full-row bg-gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h2 class="text-secondary double-down-line text-center mb-5">How It Work</h2>
                        </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="icon-thumb-one text-center mb-5">
                            <div class="bg-success text-white rounded-circle position-absolute z-index-9">1</div>
                            <div class="left-arrow"><i class="flat-medium icon-success" aria-hidden="true"><svg viewBox="-1.5 -1.5 49 49" xmlns="http://www.w3.org/2000/svg" height="49" width="49"><path d="M32.34375 6.827166666666666a5.03125 5.03125 0 1 0 10.0625 0 5.03125 5.03125 0 1 0 -10.0625 0Z" fill="none" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path><path d="M33.0625 39.89158333333333a4.3125 4.3125 0 1 0 8.625 0v-7.187499999999999a2.875 2.875 0 0 0 2.875 -2.875v-8.625a5.75 5.75 0 0 0 -5.75 -5.75h-2.875a5.75 5.75 0 0 0 -5.75 5.75v8.625a2.875 2.875 0 0 0 2.875 2.875Z" fill="none" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path><path d="M6.468749999999999 6.827166666666666a5.03125 5.03125 0 1 0 10.0625 0 5.03125 5.03125 0 1 0 -10.0625 0Z" fill="none" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path><path d="M7.187499999999999 39.89158333333333a4.3125 4.3125 0 0 0 8.625 0v-7.187499999999999h5.75l-2.875 -8.625v-2.875a5.75 5.75 0 0 0 -5.75 -5.75h-2.875a5.75 5.75 0 0 0 -5.75 5.75v2.875l-2.875 8.625h5.75Z" fill="none" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path><path d="M19.87775 2.7619166666666666a5.75 5.75 0 0 1 0 8.132416666666666" fill="none" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path><path d="M28.997249999999998 2.7619166666666666a5.75 5.75 0 0 0 0 8.132416666666666" fill="none" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path></svg></i></div>
                            <h5 class="text-secondary mt-5 mb-4">Discussion</h5>
                            <p>Initiate conversations seamlessly through our 'Discussion' feature. Buyers and sellers connect independently, discussing details, ensuring a personalized journey toward acquiring the perfect home.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="icon-thumb-one text-center mb-5">
                            <div class="bg-success text-white rounded-circle position-absolute z-index-9">2</div>
                            <div class="left-arrow"><i class="flat-medium icon-success" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="-0.5 -0.5 49 49" height="49" width="49"><g id="zoom-document--zoom-magnifier-square-area"><path id="Vector 2981" stroke="#188635" d="M10.999999999999998 13.999999999999998H29.999999999999996" stroke-width="1"></path><path id="Vector 2982" stroke="#188635" d="M10.999999999999998 21.999999999999996H23.999999999999996" stroke-width="1"></path><path id="vector" stroke="#188635" d="M31.999999999999996 41.99999999999999a7.999999999999999 7.999999999999999 0 1 0 0 -15.999999999999998 7.999999999999999 7.999999999999999 0 0 0 0 15.999999999999998Z" stroke-width="2"></path><path id="vector_2" stroke="#188635" d="m42.99999999999999 44.99999999999999 -5.341999999999999 -5.343999999999999" stroke-width="3"></path><path id="Rectangle 842" stroke="#188635" d="M39.99999999999999 23.285999999999998V3.9999999999999996H3.9999999999999996v39.99999999999999h17.749999999999996" stroke-width="4"></path></g></svg></i></div>
                            <h5 class="text-secondary mt-5 mb-4">Files Review</h5>
                            <p>Navigate your file review independently at Home Nexus. Buyers take charge, ensuring a personalized and efficient process on their journey to acquiring the perfect home.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="icon-thumb-one text-center mb-5">
                            <div class="bg-success text-white rounded-circle position-absolute z-index-9">3</div>
                            <div><i class="flat-medium icon-success" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="-0.75 -0.75 49 49" height="49" width="49"><g id="business-handshake--deal-contract-business-money-payment-agreement"><path id="Rectangle 8" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="M1.859509642857143 10.466251785714284 9.304842857142857 14.473148214285713l6.645792857142857 -1.1506535714285715c2.2434250000000002 -0.3884142857142857 4.542492857142857 0.2537857142857143 6.259889285714286 1.7485767857142858v0" stroke-width="3"></path><path id="Rectangle 9" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="M38.27889285714286 31.494094642857142 27.752248214285714 38.97001785714286c-2.313928571428572 1.6435 -5.406178571428571 1.6730178571428571 -7.751253571428571 0.07430357142857143L1.8594892857142857 26.67759464285714" stroke-width="3"></path><path id="Vector 1282" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="M45.47208928571428 26.598167857142855 38.02375 31.687826785714286 26.467067857142855 22.35641785714286l-4.250910714285713 3.0938785714285713c-1.7284910714285713 1.2580375 -4.143153571428571 0.9190910714285715 -5.458496428571428 -0.7662089285714285v0c-1.3123232142857144 -1.6814321428571428 -1.0591482142857143 -4.099792857142857 0.5729517857142857 -5.473017857142857l4.426253571428572 -3.724169642857143c2.1214517857142856 -1.784948214285714 4.879233928571429 -2.6272928571428573 7.6359642857142855 -2.3323178571428573l6.898526785714285 0.7380821428571429 9.180732142857144 -4.962426785714285" stroke-width="3"></path><path id="Vector 1289" stroke="#188635" stroke-linecap="round" stroke-linejoin="round" d="M26.46859464285714 22.381185714285714c2.780819642857143 2.4775321428571426 6.724473214285714 1.2135910714285714 8.190798214285714 -0.8088910714285714" stroke-width="2.5"></path></g></svg></i></div>
                            <h5 class="text-secondary mt-5 mb-4">Acquire</h5>
                            <p>Take control of the acquisition process at Home Nexus. Buyers independently drive the final steps for acquiring their dream home, ensuring a personalized and efficient experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!--	How It Work -->
        
        <!--	Achievement
        ============================================================-->
        <div class="full-row overlay-secondary" style="background-image: url('images/breadcromb.jpg'); background-size: cover; background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="fact-counter">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="count wow text-center  mb-sm-50" data-wow-duration="300ms"> <i class="flat-large text-white" aria-hidden="true"><svg id="Light" xmlns="http://www.w3.org/2000/svg" viewBox="-1 -1 65 65" height="65" width="65"><defs></defs><title>real-estate-insurance-house</title><path d="M22.3125 22.393875v11.8125a1.3125 1.3125 0 0 0 1.3125 1.3125h21a1.3125 1.3125 0 0 0 1.3125 -1.3125v-11.8125" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M14.4375 18.456374999999998 33.266625 2.139375a1.3125 1.3125 0 0 1 1.71675 0L53.8125 18.456374999999998" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M42 1.393875h5.25a1.3125 1.3125 0 0 1 1.3125 1.3125v5.25" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M2.625 38.143875h7.875s1.3125 0 1.3125 1.3125v18.375s0 1.3125 -1.3125 1.3125H2.625s-1.3125 0 -1.3125 -1.3125v-18.375s0 -1.3125 1.3125 -1.3125" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M11.8125 55.371750000000006c27.5625 9.1875 18.375 9.1875 49.875 -6.5625a7.23975 7.23975 0 0 0 -7.875 -2.625l-11.3295 3.588375" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M11.8125 40.768875h7.875c6.1766250000000005 0 10.5 5.25 11.8125 5.25h9.1875c2.625 0 2.625 5.25 0 5.25H26.25" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M38.0625 26.331375a1.3125 1.3125 0 0 0 -1.3125 -1.3125h-5.25a1.3125 1.3125 0 0 0 -1.3125 1.3125v9.1875h7.875Z" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></i>
								<?php
										$query=mysqli_query($con,"SELECT count(pid) FROM property");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                <div class="count-num text-success my-4" data-speed="3000" data-stop="<?php 
												$total = $row[0];
												echo $total;?>">0</div>
								<?php } ?>
                                <div class="text-white h5">Property Available</div>
                            </div>
                        </div>
						<div class="col-md-3">
                            <div class="count wow text-center  mb-sm-50" data-wow-duration="300ms"> <i class="flat-large text-white" aria-hidden="true"><svg id="Light" xmlns="http://www.w3.org/2000/svg" viewBox="-1 -1 65 65" height="65" width="65"><defs></defs><title>real-estate-insurance-house</title><path d="M22.3125 22.393875v11.8125a1.3125 1.3125 0 0 0 1.3125 1.3125h21a1.3125 1.3125 0 0 0 1.3125 -1.3125v-11.8125" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M14.4375 18.456374999999998 33.266625 2.139375a1.3125 1.3125 0 0 1 1.71675 0L53.8125 18.456374999999998" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M42 1.393875h5.25a1.3125 1.3125 0 0 1 1.3125 1.3125v5.25" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M2.625 38.143875h7.875s1.3125 0 1.3125 1.3125v18.375s0 1.3125 -1.3125 1.3125H2.625s-1.3125 0 -1.3125 -1.3125v-18.375s0 -1.3125 1.3125 -1.3125" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M11.8125 55.371750000000006c27.5625 9.1875 18.375 9.1875 49.875 -6.5625a7.23975 7.23975 0 0 0 -7.875 -2.625l-11.3295 3.588375" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M11.8125 40.768875h7.875c6.1766250000000005 0 10.5 5.25 11.8125 5.25h9.1875c2.625 0 2.625 5.25 0 5.25H26.25" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M38.0625 26.331375a1.3125 1.3125 0 0 0 -1.3125 -1.3125h-5.25a1.3125 1.3125 0 0 0 -1.3125 1.3125v9.1875h7.875Z" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></i>
								<?php
										$query=mysqli_query($con,"SELECT count(pid) FROM property where stype='sale'");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                <div class="count-num text-success my-4" data-speed="3000" data-stop="<?php 
												$total = $row[0];
												echo $total;?>">0</div>
								<?php } ?>
                                <div class="text-white h5">Sale Property Available</div>
                            </div>
                        </div>
						<div class="col-md-3">
                            <div class="count wow text-center  mb-sm-50" data-wow-duration="300ms"> <i class="flat-large text-white" aria-hidden="true"><svg id="Light" xmlns="http://www.w3.org/2000/svg" viewBox="-1 -1 65 65" height="65" width="65"><defs></defs><title>real-estate-insurance-house</title><path d="M22.3125 22.393875v11.8125a1.3125 1.3125 0 0 0 1.3125 1.3125h21a1.3125 1.3125 0 0 0 1.3125 -1.3125v-11.8125" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M14.4375 18.456374999999998 33.266625 2.139375a1.3125 1.3125 0 0 1 1.71675 0L53.8125 18.456374999999998" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M42 1.393875h5.25a1.3125 1.3125 0 0 1 1.3125 1.3125v5.25" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M2.625 38.143875h7.875s1.3125 0 1.3125 1.3125v18.375s0 1.3125 -1.3125 1.3125H2.625s-1.3125 0 -1.3125 -1.3125v-18.375s0 -1.3125 1.3125 -1.3125" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M11.8125 55.371750000000006c27.5625 9.1875 18.375 9.1875 49.875 -6.5625a7.23975 7.23975 0 0 0 -7.875 -2.625l-11.3295 3.588375" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M11.8125 40.768875h7.875c6.1766250000000005 0 10.5 5.25 11.8125 5.25h9.1875c2.625 0 2.625 5.25 0 5.25H26.25" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M38.0625 26.331375a1.3125 1.3125 0 0 0 -1.3125 -1.3125h-5.25a1.3125 1.3125 0 0 0 -1.3125 1.3125v9.1875h7.875Z" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></i>
								<?php
										$query=mysqli_query($con,"SELECT count(pid) FROM property where stype='rent'");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                <div class="count-num text-success my-4" data-speed="3000" data-stop="<?php 
												$total = $row[0];
												echo $total;?>">0</div>
								<?php } ?>
                                <div class="text-white h5">Rent Property Available</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="count wow text-center  mb-sm-50" data-wow-duration="300ms"> <i class="flat-large text-white" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="-1 -1 60 60" id="User-Full-Body--Streamline-Flex" height="60" width="60"><g id="User-Full-Body--Streamline-Flex"><path id="Union" fill="#000000" d="M28.929571428571425 20.71428571428571C21.157571428571426 20.71428571428571 13.779142857142856 26.307142857142853 14.707142857142854 34.02114285714285c0.07042857142857142 0.6007142857142856 0.15742857142857142 1.2304285714285712 0.25685714285714284 1.8974285714285712 0.2982857142857142 1.9885714285714282 2.03 3.438571428571428 4.047571428571428 3.438571428571428h2.2992857142857144l1.6778571428571427 10.42342857142857a6.077571428571428 6.077571428571428 0 0 0 12.005999999999998 0L36.67257142857142 39.357142857142854h2.332428571428571a4.06 4.06 0 0 0 4.035142857142857 -3.405428571428571c0.09942857142857142 -0.6297142857142857 0.18228571428571425 -1.226285714285714 0.24857142857142853 -1.7979999999999998C44.24571428571428 26.381714285714285 36.763714285714286 20.71428571428571 28.93371428571428 20.71428571428571Z" stroke-width="2"></path><path id="Union_2" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" d="M28.929571428571425 20.71428571428571C21.157571428571426 20.71428571428571 13.779142857142856 26.307142857142853 14.707142857142854 34.02114285714285c0.07042857142857142 0.6007142857142856 0.15742857142857142 1.2304285714285712 0.25685714285714284 1.8974285714285712 0.2982857142857142 1.9885714285714282 2.03 3.438571428571428 4.047571428571428 3.438571428571428h2.2992857142857144l1.6778571428571427 10.42342857142857a6.077571428571428 6.077571428571428 0 0 0 12.005999999999998 0L36.67257142857142 39.357142857142854h2.332428571428571a4.06 4.06 0 0 0 4.035142857142857 -3.405428571428571c0.09942857142857142 -0.6297142857142857 0.18228571428571425 -1.226285714285714 0.24857142857142853 -1.7979999999999998C44.24571428571428 26.381714285714285 36.763714285714286 20.71428571428571 28.93371428571428 20.71428571428571Z" stroke-width="2"></path><path id="Vector" fill="#000000" d="M28.999999999999996 19.678571428571427c5.3028571428571425 0 8.285714285714285 -2.982857142857142 8.285714285714285 -8.285714285714285s-2.982857142857142 -8.285714285714285 -8.285714285714285 -8.285714285714285 -8.285714285714285 2.982857142857142 -8.285714285714285 8.285714285714285 2.982857142857142 8.285714285714285 8.285714285714285 8.285714285714285Z" stroke-width="2"></path><path id="Vector_2" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" d="M28.999999999999996 19.678571428571427c5.3028571428571425 0 8.285714285714285 -2.982857142857142 8.285714285714285 -8.285714285714285s-2.982857142857142 -8.285714285714285 -8.285714285714285 -8.285714285714285 -8.285714285714285 2.982857142857142 -8.285714285714285 8.285714285714285 2.982857142857142 8.285714285714285 8.285714285714285 8.285714285714285Z" stroke-width="2"></path></g></svg></i>
                                <?php
										$query=mysqli_query($con,"SELECT count(uid) FROM user");
                                        
											while($row=mysqli_fetch_array($query))
												{
										?>
                                <div class="count-num text-success my-4" data-speed="3000" data-stop="<?php 
												$total = $row[0];
												echo $total;?>">0</div>
								<?php } ?>
                                <div class="text-white h5">Registered Users</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
         <!--	Achievement
        ============================================================-->
        
        <!--	Popular Place -->
        <!-- <div class="full-row bg-gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h2 class="text-secondary double-down-line text-center mb-5">Popular Places</h2></div>
                </div>
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-md-6 col-lg-3 pb-1">
                            <div class="overflow-hidden position-relative overlay-secondary hover-zoomer mx-n13 z-index-9"> <img src="images/thumbnail4/1.jpg" alt="">
                                <div class="text-white xy-center z-index-9 position-absolute text-center w-100">
									<?php
										$query=mysqli_query($con,"SELECT count(state), property.* FROM property where city='Olisphis'");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                    <h4 class="hover-text-success text-capitalize"><a href="stateproperty.php?id=<?php echo $row['17']?>"><?php echo $row['state'];?></a></h4>
                                    <span><?php 
												$total = $row[0];
												echo $total;?> Properties Listed</span> </div>
									<?php } ?>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 pb-1">
                            <div class="overflow-hidden position-relative overlay-secondary hover-zoomer mx-n13 z-index-9"> <img src="images/thumbnail4/2.jpg" alt="">
                                <div class="text-white xy-center z-index-9 position-absolute text-center w-100">
									<?php
										$query=mysqli_query($con,"SELECT count(state), property.* FROM property where city='Awrerton'");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                    <h4 class="hover-text-success text-capitalize"><a href="stateproperty.php?id=<?php echo $row['17']?>"><?php echo $row['state'];?></a></h4>
                                    <span><?php 
												$total = $row[0];
												echo $total;?> Properties Listed</span> </div>
									<?php } ?>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 pb-1">
                            <div class="overflow-hidden position-relative overlay-secondary hover-zoomer mx-n13 z-index-9"> <img src="images/thumbnail4/3.jpg" alt="">
                                <div class="text-white xy-center z-index-9 position-absolute text-center w-100">
                                    <?php
										$query=mysqli_query($con,"SELECT count(state), property.* FROM property where city='Floson'");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                    <h4 class="hover-text-success text-capitalize"><a href="stateproperty.php?id=<?php echo $row['17']?>"><?php echo $row['state'];?></a></h4>
                                    <span><?php 
												$total = $row[0];
												echo $total;?> Properties Listed</span> </div>
									<?php } ?>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 pb-1">
                            <div class="overflow-hidden position-relative overlay-secondary hover-zoomer mx-n13 z-index-9"> <img src="images/thumbnail4/4.jpg" alt="">
                                <div class="text-white xy-center z-index-9 position-absolute text-center w-100">
                                    <?php
										$query=mysqli_query($con,"SELECT count(state), property.* FROM property where city='Ulmore'");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                    <h4 class="hover-text-success text-capitalize"><a href="stateproperty.php?id=<?php echo $row['17']?>"><?php echo $row['state'];?></a></h4>
                                    <span><?php 
												$total = $row[0];
												echo $total;?> Properties Listed</span> </div>
									<?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!--	Popular Places -->
		
		<!--	Testonomial -->
		<!-- <div class="full-row">
            <div class="container">
                <div class="row">
					<div class="col-lg-12">
						<div class="content-sidebar p-4">
							<div class="mb-3 col-lg-12">
								<h4 class="double-down-line-left text-secondary position-relative pb-4 mb-4">Testimonial</h4>
									<div class="recent-review owl-carousel owl-dots-gray owl-dots-hover-success">
									
										<?php
													
												$query=mysqli_query($con,"select feedback.*, user.* from feedback,user where feedback.uid=user.uid and feedback.status='1'");
												while($row=mysqli_fetch_array($query))
													{
										?>
										<div class="item">
											<div class="p-4 bg-success down-angle-white position-relative">
												<p class="text-white"><i class="fas fa-quote-left mr-2 text-white"></i><?php echo $row['2']; ?>. <i class="fas fa-quote-right mr-2 text-white"></i></p>
											</div>
											<div class="p-2 mt-4">
												<span class="text-success d-table text-capitalize"><?php echo $row['uname']; ?></span> <span class="text-capitalize"><?php echo $row['utype']; ?></span>
											</div>
										</div>
										<?php }  ?>
										
									</div>
							</div>
						 </div>
					</div>
				</div>
			</div>
		</div> -->
		<!--	Testonomial -->
		
		
        <!--	Footer   start-->
		<?php include("include/footer.php");?>
		<!--	Footer   start-->
        
        
        <!-- Scroll to top --> 
        <a href="#" class="bg-success text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a> 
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
<script src="js/YouTubePopUp.jquery.js"></script> 
<script src="js/validate.js"></script> 
<script src="js/jquery.cookie.js"></script> 
<script src="js/custom.js"></script>
</body>

</html>