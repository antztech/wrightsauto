<?php 
$title = 'Contact Us';
include_once('includes/header.php'); 
?>
	<div class="page-content">
		
		<!-- Breadcrumb Section -->
		<section class="breadcrumb-contact-v1 breadcrumb-section section-box" style="background-image: url(images/contact-v1-bc.jpg)">
			<div class="container">
				<div class="breadcrumb-inner">
					<h1>OUR CONTACT</h1>
					<ul class="breadcrumbs">
						<li><a class="breadcrumbs-1" href="index.html">Home</a></li>
						<li><p class="breadcrumbs-2">Contact</p></li>
					</ul>
				</div>	
			</div>
		</section>
		<!-- End Breadcrumb Section -->
		
		<!-- Map Section -->
		<section class="map-section">
			<div class="google-map-section">
				<div class="map-wrapper js-google-map" data-makericon="images/icons/contact-icon-map.png" data-makers='[["AUservice", "Now that you visited our website,<br> how about checking out our office too?", 37.416047, -122.076849]]'>
		            <div class="map__holder js-map-holder" id="map"></div>
		        </div>
			</div>
		</section>
		<!-- End Map Section -->

		<!-- Contact Section -->
		<section class="contact-v1-section contact-v3-section">
			<div class="container">
				<div class="row">
					<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
						<div class="contact-content">
							<div class="contact-icon">
								<img src="images/icons/contact-icon-1.png" alt="icon-1">
							</div>
							<div class="contact-info contact-info-1">
								<span>1380 Pear Ave, Mountain View, CA 94043</span>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
						<div class="contact-content">
							<div class="contact-icon">
								<img src="images/icons/contact-icon-2.png" alt="icon-2">
							</div>
							<div class="contact-info">
								<span class="tel"><a href="tel:1235268679">+1 23 526 8679</a></span>
								<p class="email">info@example.com</p>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
						<div class="contact-content">
							<div class="contact-icon">
								<img src="images/icons/contact-icon-3.png" alt="icon-3">
							</div>
							<div class="contact-info">
								<p class="date">Weekdays: 8:00am - 6:00pm </p>
								<p class="time">Sat - Sun: 9:00am - 5:00pm </p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End Contact Section -->

		<!-- Contact Form Section -->
		<section class="contact-form-section contact-form-section-v1">
			<div class="container">
				<div class="quote-form">
					<h2 class="special-heading">SEND US A MESSAGE</h2>
					<form class="form-contact js-contact-form" method="POST" action="includes/contact-form.php">
						<div class="row">
							<div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12">
								<div class=" form-input">
									<input type="text" name="name" placeholder="Your Name" required="">
								</div>
								<div class=" form-input">
									<input type="email" required="" pattern="[^@]+@[^@]+.[a-zA-Z]{2,6}" name="email" placeholder="Your Email">
								</div>
								<div class=" form-input">
									<input type="text" name="phone" placeholder="Phone Number" required="">
								</div>
							</div>
							<div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12 form-textarea">
								<textarea name="message" required="" placeholder="Comments"></textarea>
							</div>
							<div class="col-12 form-bottom">
								<input type="submit" class="end-quote-1 au-btn au-btn-green btn-small" name="quote" value="SUBMIT">
							</div>
						</div>
					</form>
				</div>
			</div>
		</section>
		<!-- End Contact Form Section -->

	</div>
	<?php include_once('includes/footer.php') ?>