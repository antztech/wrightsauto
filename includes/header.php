<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Needs
  ================================================== -->
	<meta charset="utf-8">
	<title><?php echo $title; ?> | Wright's Auto</title>
	<meta name="description" content="">
	<meta name="author" content="">
	<!-- Mobile Specific Metas
  ================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<!-- Favicon
  ================================================== -->	
  	<link rel="shortcut icon" href="favicon.png" />
	<!-- Font
  ================================================== -->
  	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-5/css/fontawesome-all.min.css">
	<link rel="stylesheet" type="text/css" href="fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="css/opensans-font.css">
	<link rel="stylesheet" type="text/css" href="css/lato-font.css">
	<link rel="stylesheet" type="text/css" href="css/source-sans-pro-font.css">
	<!-- CSS   
  ================================================== -->
	<!-- Bootrap -->
	<link rel="stylesheet" href="vendor/bootrap/css/bootstrap.min.css"/>
	<!-- Owl Carousel 2 -->
	<link rel="stylesheet" href="vendor/owl/css/owl.carousel.min.css">
	<link rel="stylesheet" href="vendor/owl/css/owl.theme.default.min.css">
	<!-- Slider Revolution CSS Files -->
    <link rel="stylesheet" type="text/css" href="vendor/revolution/css/settings.css">
    <link rel="stylesheet" type="text/css" href="vendor/revolution/css/layers.css">
    <link rel="stylesheet" type="text/css" href="vendor/revolution/css/navigation.css">
    <!-- noUiSlider Library -->
    <link rel="stylesheet" type="text/css" href="vendor/nouislider/css/nouislider.css">
    <!-- fancybox-master Library -->
    <link rel="stylesheet" type="text/css" href="vendor/fancybox-master/css/jquery.fancybox.min.css">
    <!-- Main Style Css -->
    <link rel="stylesheet" href="css/style.css"/>
</head>
<body class="homepages-1">
	<!-- Images Loader -->
	<div class="images-preloader">
	    <div id="preloader_1" class="rectangle-bounce">
	        <span></span>
	        <span></span>
	        <span></span>
	        <span></span>
	        <span></span>
	    </div>
	</div>
	<header class="header">
		<!-- Show Desktop Header -->
		<div class="show-desktop-header header-hp-1">
			<div class="top-header">
				<div class="container">
					<div class="top-header-inner">
						<span><a href="/customer/">My Account</a> | <a href="/customer/register.php">Register</a></span>
						<div class="header-socials">
							<span>Follow Us:</span>
							<a href="#"><i class="fab fa-facebook-f"></i></a>
							<a href="#"><i class="fab fa-whatsapp"></i></a>
							<a href="#"><i class="fab fa-twitter"></i></a>
							<a href="#"><i class="fab fa-behance"></i></a>
						</div>
					</div>
				</div>
			</div>
			<div id="js-navbar-fixed" class="menu-desktop">
				<div class="container menu-desktop-inner">
					<!-- Logo -->
					<div class="logo">
						<a href="index.php"><img src="images/icons/logo-black.pn" alt="logo"></a>
					</div>
					<!-- Main Menu -->
					<nav class="main-menu">
						<ul>
							<li class="menu-item">
								<a href="index.php">Home</a> 
							</li>
							<li class="menu-item">
								<a href="about-us.php">About Us</a>
							</li>
							<li class="menu-item">
								<a href="#">
								Our Services
								<span class="icon-down"><i class="la la-angle-down"></i></span>
								</a> 
								<ul class="menu-dropdown">
									<li><a href="clean-service.php">Clean Service</a></li>
									<li><a href="repair-part-service.php">Repair Part Service</a></li>
									<li><a href="engine-repair-service.php">Engine Repair Service</a></li>
									<li><a href="painting-service.php">Painting Service</a></li>
									<li><a href="tire-service.php">Tire Service</a></li>
									<li><a href="oil-change-service.php">Oil Change Service</a></li>
									<li><a href="battery-car-service.php">Battery Car Service</a></li>
								</ul>
							</li>
							<li class="menu-item">
								<a href="contact-v1.php">
								Appointment
								<span class="icon-down"><i class="la la-angle-down"></i></span>
								</a>
								<ul class="menu-dropdown">
									<li><a href="make-appointment.php">Make Appointment</a></li>
									<li><a href="/customer/" target="_blank">View Appointment</a></li>
								</ul>
							</li>
							<li class="menu-item">
								<a href="contact-us.php">Contact</a>
							</li>
						</ul>
					</nav>
					<div class="search-button">
						<form class="search-form" method="get" role="search">
							<input type="search" name="search" class="search-field" placeholder="Search">
							<span class="search-submit search-icon">
								<i class="fas fa-search"></i>
							</span>
						</form>
					</div>
				</div>
			</div>
		</div>
		<!-- Show Mobile Header -->
		<div class="show-mobile-header">
			<!-- Logo And Hamburger Button -->
			<div class="mobile-top-header">
				<div class="logo-mobile">
					<a href="index.php"><img src="images/icons/logo-black.png" alt="logo"></a>
				</div>
				<button class="hamburger hamburger--spin hidden-tablet-landscape-up" id="toggle-icon">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
				</button>
			</div>
			<!-- Au Navbar Menu -->
			<div class="au-navbar-mobile navbar-mobile-1">
				<div class="au-navbar-menu">
					<ul>
						<li class="drop">							
							<a href="index.php">HOME</a> 
						</li>
						<li class="drop">							
							<a href="about-us.php">ABOUT US</a>
						</li>
						<li class="drop">
							<a class="drop-link" href="#">
							OUR SERVICES
								<span class="arrow">
									<i class="la la-angle-down"></i>
								</span>
							</a>							
							<ul class="drop-menu bottom-right">
								<li><a href="clean-service.php">Clean Service</a></li>
								<li><a href="repair-part-service.php">Repair Part Service</a></li>
								<li><a href="engine-repair-service.php">Engine Repair Service</a></li>
								<li><a href="painting-service.php">Painting Service</a></li>
								<li><a href="tire-service.php">Tire Service</a></li>
								<li><a href="oil-change-service.php">Oil Change Service</a></li>
								<li><a href="battery-car-service.php">Battery Car Service</a></li>
							</ul>
						</li>
						<li class="drop">							
							<a class="drop-link" href="#">
							APPOINTMENT
								<span class="arrow">
									<i class="la la-angle-down"></i>
								</span>
							</a>							
							<ul class="drop-menu bottom-right">
								<li><a href="make-appointment.php">Make Appointment</a></li>
								<li><a href="view-appointment.php">View Appointment</a></li>
							</ul>
						</li>
						<li class="drop">							
							<a href="contact-us.php">Contact</a>
						</li>
					</ul>
				</div>				
			</div>
		</div>
	</header>