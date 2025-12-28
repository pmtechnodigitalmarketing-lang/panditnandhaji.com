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
			font-size: 1.75rem; 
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
		
		/* Contact Form - Mystical Design with Gold Border */
		.mystic-form {
			background: rgba(255, 255, 255, 0.9);
			border-radius: 15px;
			padding: 30px;
			box-shadow: 0 10px 30px rgba(0,0,0,0.1);
			border: 2px solid #FFD700; /* Gold border */
			position: relative;
			overflow: hidden;
			margin-bottom: 30px;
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
		
		.mystic-form h3 {
			color: #6a1b9a;
			font-size: 24px;
			text-align: center;
			margin-bottom: 25px;
			font-weight: 700;
			position: relative;
			padding-bottom: 15px;
		}
		
		.mystic-form h3:after {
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
			background: linear-gradient(135deg, #AF2D2D 0%, #AF2D2D 100%);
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
		
		/* Purple Placeholder Borders */
		.mystic-input input::placeholder,
		.mystic-input textarea::placeholder {
			color: #6a1b9a;
			opacity: 0.7;
		}
		
		.mystic-input input::-webkit-input-placeholder,
		.mystic-input textarea::-webkit-input-placeholder {
			border-left: 2px solid #6a1b9a;
			padding-left: 5px;
		}
		
		.mystic-input input::-moz-placeholder,
		.mystic-input textarea::-moz-placeholder {
			border-left: 2px solid #6a1b9a;
			padding-left: 5px;
		}
		
		.mystic-input input:-ms-input-placeholder,
		.mystic-input textarea:-ms-input-placeholder {
			border-left: 2px solid #6a1b9a;
			padding-left: 5px;
		}
		
		.mystic-input input:-moz-placeholder,
		.mystic-input textarea:-moz-placeholder {
			border-left: 2px solid #6a1b9a;
			padding-left: 5px;
		}
		
		/* For select dropdown placeholder */
		.mystic-input select option[value=""][disabled] {
			color: #6a1b9a;
			opacity: 0.7;
		}
		
		/* Map Container */
		.mystic-map {
			background: rgba(255, 255, 255, 0.9);
			border-radius: 15px;
			padding: 25px;
			box-shadow: 0 10px 30px rgba(0,0,0,0.1);
			border: 1px solid rgba(106, 27, 154, 0.2);
		}
		
		.mystic-map h4 {
			color: #6a1b9a;
			font-size: 20px;
			text-align: center;
			margin-bottom: 20px;
			font-weight: 600;
			position: relative;
			padding-bottom: 10px;
		}
		
		.mystic-map h4:after {
			content: "";
			position: absolute;
			bottom: 0;
			left: 50%;
			transform: translateX(-50%);
			width: 60px;
			height: 2px;
			background: linear-gradient(90deg, #ffab00, #6a1b9a);
		}
	</style>

	<?php
	include('header.php');
	?>
	
	<!-- service section about matter -->
	<section style="padding: 60px 0; background: linear-gradient(135deg, #e0e8ff, #f7f7ff); min-height: 100vh; display: flex; align-items: center;">
		<div class="container">
			<div class="row">
				<!-- Left Content Column -->
				<div class="col-lg-8 col-md-7 col-sm-12 mb-4">
					<div class="astrology-card">
						<!-- Header Section -->
						<div class="card-header">
							<h2 style="font-family: 'Playfair Display', serif;">
								<span>Best Indian Astrologer In British Columbia</span>
							</h2>
							
						</div>
						
						<!-- Content Section -->
						<div class="card-content">
							<div class="highlight-box">
								<p>
								Pandit Nandhaji, the <b>Famous astrologer in British Columbia</b>, provides a wide range of astrology services like Love Compatibility, Birth Chart Reading, Palmistry, Energy Cleansing, Marriage Solutions, Vaastu Shastra, and Name Numerology. His trusted consultations have helped people from across Canada, United States, United Kingdom, India and Australia overcome life's toughest challenges.

								</p>
								<p>
								Pandit Nandhaji, a renowned astrologer, blends ancient Vedic wisdom with precise horoscope reading to resolve issues in love, marriage, career, business, education, health, politics, progeny, dosha remedies, and negative energy removal. Trusted throughout British Columbia, his personalized guidance brings clarity, healing, and positive transformation to countless lives.

								</p>
							</div>
							
							<h3 style="color: #6a1b9a; font-size: 22px; margin-bottom: 15px;">Pandit Nandhaji - Indian Astrologer in British Columbia</h3>
							
							<div class="highlight-box">
								<p>
								He has guided thousands in British Columbia with his divine wisdom and spiritual insight. A devoted follower of Lord Shiva, he considers astrology a sacred path to help others, rooted in faith and service. His dedication, humility, and accurate predictions have earned him immense respect and a loyal following across British Columbia and beyond.

								</p>
								
							</div>
						</div>
					</div>
				</div>
				
				<!-- Right Contact Form Column -->
				<div class="col-lg-4 col-md-5 col-sm-12">
					<div class="mystic-form" style="background-color:#6a1b9a;">
					<h3 style="font-family: 'Playfair Display', serif;color:yellow"><i class="fas fa-moon" style="margin-right: 10px;color:yellow"></i> Divine Consultation</h3>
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
									<option value="">Select Your Concern</option>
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
			</div>
		</div>
	</section>

	<?php
	include('testimonials.php');
	?>
	<?php
	include('locations.php');
	?>
	<?php
	include('footer.php');
	?>