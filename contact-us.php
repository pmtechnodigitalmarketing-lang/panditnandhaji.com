<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<style>
		/* Modern Card Styles */
		.astrology-card {
			background: rgba(255, 255, 255, 0); 
			border-radius: 20px; 
			overflow: hidden; 
			box-shadow: 0 15px 40px rgba(0,0,0,0.15);
		}
		
		/* Contact Form - Mystical Design */
		.mystic-form {
			background: rgba(255, 255, 255, 0.9);
			border-radius: 15px;
			padding: 30px;
			box-shadow: 0 10px 30px rgba(0,0,0,0.1);
			border: 2px solid #FFD700; /* Gold border */
			position: relative;
			overflow: hidden;
			margin-bottom: 30px;
			height: 100%;
		}
		
		.mystic-form:before {
			content: "";
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			height: 8px;
			background: linear-gradient(90deg, #ffab00, #6a1b9a, #4a148c);
		}
		
		/* Map Container - Matching Contact Form Style with Gold Border */
		.mystic-map-container {
			background: rgba(255, 255, 255, 0.9);
			border-radius: 15px;
			padding: 30px;
			box-shadow: 0 10px 30px rgba(0,0,0,0.1);
			border: 2px solid #FFD700; /* Gold border */
			position: relative;
			overflow: hidden;
			margin-bottom: 30px;
			height: 100%;
		}
		
		.mystic-map-container:before {
			content: "";
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			height: 8px;
			background: linear-gradient(90deg, #ffab00, #6a1b9a, #4a148c);
		}
		
		/* Rest of your existing styles... */
		.card-header {
			background: linear-gradient(135deg, #6a1b9a 0%, #4a148c 100%); 
			padding: 30px; 
			text-align: center;
		}
		
		.card-header h2 {
			color: white; 
			font-size: 36px; 
			font-weight: 700; 
			margin: 0; 
			letter-spacing: 1px;
		}
		
		.card-header span {
			display: inline-block; 
			border-bottom: 3px solid #ffab00; 
			padding-bottom: 8px;
		}
		
		.card-header p {
			color: rgba(255,255,255,0.9); 
			font-size: 18px; 
			margin-top: 15px; 
			margin-bottom: 0;
		}
		
		.card-content {
			padding: 30px; 
			background: rgba(255,255,255,0.7);
		}
		
		.highlight-box {
			border-left: 4px solid #6a1b9a; 
			padding-left: 20px; 
			margin-bottom: 25px;
		}
		
		.highlight-box p {
			font-size: 16px; 
			line-height: 1.7; 
			color: #444; 
			margin-bottom: 20px;
		}
		
		.services-box {
			background: rgba(249,249,249,0.8); 
			border-radius: 12px; 
			padding: 20px; 
			margin-top: 20px;
		}
		
		.mystic-form h3,
		.mystic-map-container h3 {
			color: #6a1b9a;
			font-size: 28px;
			text-align: center;
			margin-bottom: 25px;
			font-weight: 700;
			position: relative;
			padding-bottom: 15px;
		}
		
		.mystic-form h3:after,
		.mystic-map-container h3:after {
			content: "";
			position: absolute;
			bottom: 0;
			left: 50%;
			transform: translateX(-50%);
			width: 80px;
			height: 3px;
			background: linear-gradient(90deg, #ffab00, #6a1b9a);
		}
		
		.mystic-input {
			position: relative;
			margin-bottom: 20px;
		}
		
		.mystic-input input,
		.mystic-input textarea,
		.mystic-input select {
			width: 100%;
			padding: 15px 15px 15px 45px;
			border: 1px solid #e0e0e0;
			border-radius: 8px;
			font-size: 14px;
			transition: all 0.3s;
			background-color: rgba(255, 255, 255, 0.8);
		}
		
		.mystic-input input:focus,
		.mystic-input textarea:focus,
		.mystic-input select:focus {
			border-color: #6a1b9a;
			box-shadow: 0 0 0 3px rgba(106, 27, 154, 0.1);
			outline: none;
		}
		
		.mystic-input i {
			position: absolute;
			left: 15px;
			top: 15px;
			color: #6a1b9a;
			font-size: 18px;
		}
		
		.mystic-submit {
			background: linear-gradient(135deg, #6a1b9a 0%, #4a148c 100%);
			color: white;
			border: none;
			padding: 15px;
			border-radius: 8px;
			width: 100%;
			font-size: 16px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.3s;
			box-shadow: 0 5px 15px rgba(106, 27, 154, 0.3);
			position: relative;
			overflow: hidden;
		}
		
		.mystic-submit:hover {
			transform: translateY(-3px);
			box-shadow: 0 8px 20px rgba(106, 27, 154, 0.4);
		}
		
		.mystic-submit:after {
			content: "";
			position: absolute;
			top: -50%;
			left: -60%;
			width: 200%;
			height: 200%;
			background: rgba(255, 255, 255, 0.1);
			transform: rotate(30deg);
			transition: all 0.3s;
		}
		
		.mystic-submit:hover:after {
			left: 100%;
		}
		
		.map-responsive {
			overflow: hidden;
			padding-bottom: 56.25%;
			position: relative;
			height: 0;
			border-radius: 8px;
			border: 1px solid rgba(106, 27, 154, 0.2);
		}
		
		.map-responsive iframe {
			left: 0;
			top: 0;
			height: 100%;
			width: 100%;
			position: absolute;
		}

		/* Purple Placeholder Styling */
		.mystic-input input::placeholder,
		.mystic-input textarea::placeholder {
			color: #6a1b9a;
			opacity: 0.7;
		}

		/* WebKit browsers */
		.mystic-input input::-webkit-input-placeholder,
		.mystic-input textarea::-webkit-input-placeholder {
			border-left: 2px solid #6a1b9a;
			padding-left: 5px;
		}

		/* Firefox */
		.mystic-input input::-moz-placeholder,
		.mystic-input textarea::-moz-placeholder {
			border-left: 2px solid #6a1b9a;
			padding-left: 5px;
		}

		/* Microsoft Edge */
		.mystic-input input::-ms-input-placeholder,
		.mystic-input textarea::-ms-input-placeholder {
			border-left: 2px solid #6a1b9a;
			padding-left: 5px;
		}

		/* For select dropdown placeholder */
		.mystic-input select option[value=""][disabled] {
			color: #6a1b9a;
			opacity: 0.7;
		}

		/* Mobile Responsiveness */
		@media (max-width: 767px) {
			section {
				padding: 30px 0 !important;
				min-height: auto !important;
			}
			
			.container {
				width: 100%;
				max-width: 100%;
				padding-left: 5px;
				padding-right: 5px;
			}
			
			.row {
				margin-left: 0;
				margin-right: 0;
			}
			
			.col-lg-6, .col-md-6, .col-sm-12 {
				padding-left: 5px;
				padding-right: 5px;
				width: 100%;
			}
			
			.mystic-form,
			.mystic-map-container {
				padding: 20px 15px;
				margin-bottom: 20px;
				width: 100%;
				box-sizing: border-box;
			}
			
			.mystic-form h3,
			.mystic-map-container h3 {
				font-size: 26px;
				margin-bottom: 15px;
			}
			
			.map-responsive {
				padding-bottom: 75%;
			}
			
			.mystic-input input,
			.mystic-input textarea,
			.mystic-input select {
				padding: 12px 12px 12px 40px;
				font-size: 14px;
			}
			
			.mystic-input i {
				font-size: 16px;
				top: 12px;
				left: 12px;
			}
			
			.mystic-submit {
				padding: 12px;
				font-size: 15px;
			}
		}
		
		/* Very small devices (phones, 480px and down) */
		@media (max-width: 480px) {
			.container {
				padding-left: 2px;
				padding-right: 2px;
			}
			
			.mystic-form,
			.mystic-map-container {
				padding: 15px 10px;
				border-radius: 12px;
				margin-left: 2px;
				margin-right: 2px;
				width: calc(100% - 4px);
			}
			
			.mystic-form h3,
			.mystic-map-container h3 {
				font-size: 24px;
				padding-bottom: 10px;
			}
			
			.mystic-form h3:after,
			.mystic-map-container h3:after {
				width: 60px;
				height: 2px;
			}
			
			.map-responsive {
				padding-bottom: 90%;
			}
		}
	</style>

	<?php
	include('header.php');
	?>
	
	<!-- service section about matter -->
	<section style="padding: 60px 0; background: linear-gradient(135deg, #1E3E62 50%, #FF6500 100%); min-height: 100vh; display: flex; align-items: center;">
		<div class="container">
			<div class="row">
				<!-- Left Column - Contact Form -->
				<div class="col-lg-5 col-md-6 col-sm-12 mb-4">
				<div class="mystic-form" style="background-color:;">
				<h3 style="font-family: 'Playfair Display', serif;"><i class="fas fa-moon" style="margin-right: 10px; "></i> Divine Consultation</h3>
						<form id="contactForm" method="post" action="submit_form.php">
							<div class="mystic-input">
								<i class="fas fa-user"></i>
								<input type="text" name="name" placeholder="Your Full Name" required>
							</div>
							
							<div class="mystic-input">
								<i class="fas fa-envelope"></i>
								<input type="email" name="email" placeholder="Your Email Address" required>
							</div>
							
							<div class="mystic-input">
                            <i class="fas fa-phone-alt" style="transform:scaleX(-1)"></i>
								<input type="tel" name="phone" placeholder="Contact Number">
							</div>
							
							<div class="mystic-input">
								<i class="fas fa-star-and-crescent"></i>
								<select name="service" required>
									<option value="" disabled selected>Select Your Concern</option>
									<option value="Love">Love & Relationships</option>
									<option value="Marriage">Marriage Problems</option>
									<option value="Career">Career Guidance</option>
									<option value="Finance">Financial Issues</option>
									<option value="Health">Health Problems</option>
									<option value="Spiritual">Spiritual Growth</option>
								</select>
							</div>
							
							<div class="mystic-input">
								<i class="fas fa-comment-dots"></i>
								<textarea name="message" rows="4" placeholder="Describe your situation in detail..." required></textarea>
							</div>
							
							<button type="submit" class="mystic-submit">
								<i class="fas fa-paper-plane" style="margin-right: 8px;"></i> Send Cosmic Request
							</button>
						</form>
					</div>
				</div>
				
				<!-- Right Column - Map -->
				<div class="col-lg-7 col-md-6 col-sm-12 mb-4">
					<div class="mystic-map-container">
						<h3 style="font-family: 'Playfair Display', serif;"><i class="fas fa-map-marker-alt" style="margin-right: 10px;"></i> Our Location</h3>
						<div class="map-responsive">
                        <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2886.682789878946!2d-79.760091684504!3d43.68440597912006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x882b3f9c2e9d0c3f%3A0x8d3a3f3f0b0b0b0b!2s212%20Queen%20St%20E%2C%20Brampton%2C%20ON%20L6V%201B7%2C%20Canada!5e0!3m2!1sen!2sca!4v1610000000000!5m2!1sen!2sca"
                                width="600"
                                height="450"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                        </iframe>

						</div>
						<div style="margin-top: 20px; text-align: center;">
							<p style="color: #6a1b9a; font-weight: 600;"><i class="fas fa-map-pin" style="margin-right: 8px;"></i> 212 Queen St East Brampton On L6V-1B7, Canada.</p>
							<p style="color: #555;"><i class="fas fa-clock" style="margin-right: 8px;"></i> Open: Mon-Sat, 9AM to 7PM</p>
							<p style="color: #555;"><i class="fas fa-phone-alt" style="margin-right: 8px;"></i> +1 (647) 822-9607</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	
	<?php
	include('footer.php');
	?>