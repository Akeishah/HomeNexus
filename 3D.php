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
<meta name="robots" content="index, follow">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="language" content="English">

<!-- Meta Tags
==================================================== -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="HomeNexus">
<meta name="keywords" content="">
<meta name="author" content="Unicoder">
<link rel="shortcut icon" href="images/favicon.ico">

<!-- ===========================================-->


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
<link rel="stylesheet" type="text/css" href="css/style.css">
<link rel="stylesheet" href="https://cdn.pannellum.org/2.5/pannellum.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
      a {
        text-decoration: none;
      }

      img.logo {
        max-width: 400px;
        margin-bottom: 10px;
      }

      label {
        display: inline-block;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 1rem;
        color: #000000;
        background-color: #00f3f5;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s;
      }

      label:hover {
        background-color: #3db6a8;
      }

      #viewer {
        width: 700px;
        height: 470px;
        border-radius: 5px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        display: none;
        margin-right: 10px;
      }

      #viewer1 {
        width: 700px;
        height: 470px;
        border-radius: 5px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        display: block;
        margin-right: 10px;
      }

      button {
        display: inline-block;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 1rem;
        color: #000000;
        background-color: #00f3f5;
        border-radius: 4px;
        margin-top: 18px;
        cursor: pointer;
        transition: background-color 0.3s;
      }

      button:hover {
        background-color: #3db6a8;
      }

      #button-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 20px;
      }
    </style>


<!-- ===========================================-->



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
                        <h2 class="page-name float-left text-white text-uppercase mt-1 mb-0"><b>3D View</b></h2>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="breadcrumb" class="float-left float-md-right">
                            <ol class="breadcrumb bg-transparent m-0 p-0">
                                <li class="breadcrumb-item text-white"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">3D View</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
         <!--	Banner   --->

		
        <div class="full-row">
              <div class="container">
                <div class="row">
                <div class="input-container">
                        <?php
                            $id=$_REQUEST['pid']; 
                            $query=mysqli_query($con,"SELECT property.*, user.* FROM `property`,`user` WHERE property.uid=user.uid and pid='$id'");
                            while($row=mysqli_fetch_array($query))
                            {
                                $imageURL = 'admin/property/' . $row['18'];
                        ?>
				  
                    <div class="col-lg-8">

                          <div class="row">
                            <!-- <div class="col-md-12"> -->
                                
                                        
                                     
                            </div>
    <div class="viewer-container">
      <div id="viewer1">
        <img id="file-input" src="<?php echo $imageURL;?>"/>
      </div>
      <div id="viewer"></div>
    </div>
    <button onclick="triggerConversion()">Convert and Display</button>
    <?php } ?>
    
    </div>                                          
                        </div>
                    </div> 
                </div> </div>
            </div> 
        </div>
    <script>
      let viewer;
      let rotationDirection = -6;
      let rotationSpeed = 0.6;

      function createViewer(imageDataURL) {
        if (viewer) {
          viewer.destroy();
          document.getElementById('viewer').style.display = "none";
          document.querySelector('.viewer1').style.display = "block";
        }
        viewer = pannellum.viewer('viewer', {
          type: 'equirectangular',
          panorama: imageDataURL,
          autoLoad: true,
          autoRotate: rotationDirection * rotationSpeed
        });
        if (viewer) {
          document.getElementById('viewer1').style.display = "none";
          document.getElementById('viewer').style.display = "block";
        }
      }

      function toggleRotationDirection() {
        rotationDirection = -rotationDirection;
        createViewer(viewer.getConfig().panorama);
      }

      function convertSrcToFile(imageSrc, callback) {
        // Fetch the image as a blob
        fetch(imageSrc).then(response => response.blob()).then(blob => {
          // Create a File object from the blob
          const fileName = 'image.jpg'; // You can set any desired file name
          const file = new File([blob], fileName, {
            type: 'image/jpeg'
          });
          // Callback function with the File object
          callback(file);
        }).catch(error => {
          console.error('Error fetching image:', error);
          // Handle the error as needed
        });
      }

      function triggerConversion() {
        const imageSrc = document.getElementById('file-input').src;
        convertSrcToFile(imageSrc, function(file) {
          console.log('File:', file);
          if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
              console.log('result', e.target.result);
              createViewer(e.target.result);
            };
            reader.readAsDataURL(file);
          }
        });
      }
    </script>

                            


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
<script src="js/3d.js"></script> 
<script src="https://cdn.pannellum.org/2.5/pannellum.js"></script> 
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