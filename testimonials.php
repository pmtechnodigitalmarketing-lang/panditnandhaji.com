<!-- testimonials start -->
<section style="background: linear-gradient(135deg, #1E3E62 0%, #FF6500 100%); padding: 80px 0; position: relative; overflow: hidden;">
  
  <!-- Floating cosmic elements -->
  <div style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; z-index: 0;">
    <div style="position: absolute; top: 20%; left: 10%; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,101,0,0.1); animation: float 6s infinite ease-in-out;"></div>
    <div style="position: absolute; top: 60%; left: 80%; width: 30px; height: 30px; border-radius: 50%; background: rgba(30,62,98,0.1); animation: float 8s infinite ease-in-out 2s;"></div>
    <div style="position: absolute; top: 30%; left: 70%; width: 25px; height: 25px; border-radius: 50%; background: rgba(255,101,0,0.1); animation: float 7s infinite ease-in-out 1s;"></div>
  </div>

  <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px; position: relative; z-index: 1;">
    <div class="row" style="display: flex; flex-wrap: wrap; align-items: center;">
      
      <!-- Headline with rotating circular image -->
      <div style="text-align: center; margin-bottom: 50px; z-index: 1; position: relative; width: 100%;">
        <h2 style="
          font-family: 'Playfair Display', serif;
          font-size: 42px;
          color: white;
          animation: fadeInUp 1s ease-out;
          display: inline-flex;
          align-items: center;
          gap: 15px;
        ">
          <!-- Rotating Circle Image -->
		<img src="./images/map.png" alt="Rating" style="
  		width: 100px;   /* Default width for larger screens */
  		height: 100px;  /* Default height for larger screens */
  		border-radius: 50%;  /* Makes the image round */
  		animation: rotate 8s linear infinite;  /* Rotating animation */
  		border: 2px solid #ffffff;
  		box-shadow: 0 0 10px rgba(255,255,255,0.5);
  		max-width: 100%;  /* Ensures the image is responsive */
  		height: auto;  /* Maintains the aspect ratio */
		">
		Find Us


      </div>
      
      <!-- Left: Map with Border -->
      <div class="col-md-7" style="flex: 0 0 58.3333%; max-width: 58.3333%; padding: 0;">
        <div style="position: relative; padding-top: 7px; border-radius: 15px; overflow: hidden; border: 5px solid #FFA725; box-shadow: 0 15px 40px rgba(0,0,0,0.1);">
		<iframe 
         src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2886.682789878946!2d-79.760091684504!3d43.68440597912006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x882b3f9c2e9d0c3f%3A0x8d3a3f3f0b0b0b0b!2s212%20Queen%20St%20E%2C%20Brampton%2C%20ON%20L6V%201B7%2C%20Canada!5e0!3m2!1sen!2sca!4v1610000000000!5m2!1sen!2sca" 
           width="100%" 
           height="450" 
           style="border:0; border-radius: 0;" 
           allowfullscreen="" 
           loading="lazy" 
          referrerpolicy="no-referrer-when-downgrade">
     </iframe>

        </div>
      </div>

      <!-- Right: Image Box -->
      <div class="col-md-5" style="flex: 0 0 41.6667%; max-width: 41.6667%; padding: 0 15px; animation: fadeInRight 1s ease-out 0.3s both;">
        <div style="position: relative; padding-top: 20px;">
          <img src="./images/city.jpg" alt="Pandit Nandhaji" style="width: 100%; border-radius: 15px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); position: relative; z-index: 1;">
          <div style="position: absolute; top: 0; left: -20px; width: 100%; height: 100%; border: 2px dashed white; border-radius: 15px; animation: pulseBorder 3s infinite ease-in-out; z-index: 0;"></div>
          <!-- <div style="position: absolute; bottom: -20px; right: -20px; width: 80px; height: 80px; background: url('images/astrology-symbol.png') center/contain no-repeat; opacity: 0.2; z-index: 0; animation: rotate 20s linear infinite;"></div> -->
        </div>
      </div>

    </div>
  </div>

  <!-- Animation Styles -->
  <style>
    @keyframes fadeInLeft {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes fadeInRight {
      from { opacity: 0; transform: translateX(30px); }
      to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideIn {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-20px); }
    }
    
    @keyframes pulseBorder {
      0%, 100% { transform: translate(0, 0); opacity: 0.5; }
      50% { transform: translate(10px, 10px); opacity: 0.8; }
    }
    
    @keyframes rotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    
    @keyframes textGlow {
      from { text-shadow: 0 0 5px rgba(255,255,255,0.3); }
      to { text-shadow: 0 0 15px rgba(255,255,255,0.6); }
    }
    
    @keyframes underlineGrow {
      from { transform: scaleX(0); }
      to { transform: scaleX(1); }
    }
    
    @keyframes highlight {
      from { width: 0; }
      to { width: 100%; }
    }
    
    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(255,101,0,0.4);
    }
    
    .btn:hover span:last-child {
      opacity: 1;
    }
    
    @media (max-width: 991px) {
      .col-md-7, .col-md-5 {
        flex: 0 0 100% !important;
        max-width: 100% !important;
      }
      
      .col-md-5 {
        margin-top: 50px;
      }
    }

    @media (max-width: 600px) {
      h2 img {
        width: 40px;
        height: 40px;
      }

      h2 {
        font-size: 28px;
      }
    }


	 /* Adjust image size for smaller screens */
	 img[alt="Rating"] {
      width: 50px;  /* Smaller size for mobile */
      height: 50px;
    }
    
    h2 {
      font-size: 28px; /* Adjust heading size on smaller screens */
    }
  
  
  </style>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</section>




<section style="font-family: 'Poppins', sans-serif; background:rgb(214, 58, 15); color: #fff; padding: 80px 0; position: relative; overflow: hidden; background-attachment: fixed; background-blend-mode: overlay; background-color: #03045E;">

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
	<h2 style="text-align: center; margin-bottom: 60px; font-family: 'Playfair Display', serif; font-size: 3.2rem; color:yellow; position: relative; display: inline-block; left: 50%; transform: translateX(-50%);">
		Client Testimonials
		<span style="content: ''; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 80px; height: 3px; background: linear-gradient(90deg, #9c27b0, #673ab7); border-radius: 3px;"></span>
	</h2>
	
	<div style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 30px;">
		<!-- Testimonial 1 -->
		<div style="background: linear-gradient(135deg, #1E3E62 50%, #FF6500 100%); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; width: 350px; transition: all 0.5s ease; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); position: relative; overflow: hidden; border: 1px solid rgba(156, 39, 176, 0.3);">
			<div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg,rgb(233, 214, 13), #673ab7);"></div>
			<i class="fas fa-quote-left" style="font-size: 2rem; color: #FCD900; opacity: 0.5; margin-bottom: 15px; display: block;"></i>
			<div style="display: flex; align-items: center; margin-bottom: 20px;">
				<img src="./images/pnt1.jpg" alt="Somiya" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #FCD900; margin-right: 15px;">
				<div>
					<h3 style="font-size: 1.8rem; font-weight: 600; margin-bottom: 5px; color: #e0c7ff;">Catren</h3>
					<p style="font-size: 1.3rem; color: #b39ddb; margin-bottom: 8px;">Ontario </p>
					<div style="color: #ffc107; font-size: 0.9rem;">
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
					</div>
				</div>
			</div>
			<p style=" line-height: 1.6; margin-bottom: 20px; color: #d1c4e9; font-size:1.75rem">
				"Pandit Nandhaji reunited me with my partner after months apart. His guidance and remedies truly worked. I'm forever grateful for his powerful love astrology help!"
			</p>
			<span style="display: inline-flex; align-items: center; background: rgba(9, 7, 71, 0.97); color:rgb(223, 219, 232); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem;">
				<i class="fas fa-check-circle" style="margin-right: 5px; color:rgb(235, 205, 11);"></i> Verified Client
			</span>
		</div>

		<!-- Testimonial 2 -->
		<div style="background: linear-gradient(135deg, #1E3E62 50%, #FF6500 100%); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; width: 350px; transition: all 0.5s ease; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); position: relative; overflow: hidden; border: 1px solid rgba(156, 39, 176, 0.3);">
			<div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg,rgb(233, 214, 13), #673ab7);"></div>
			<i class="fas fa-quote-left" style="font-size: 2rem; color: #FCD900; opacity: 0.5; margin-bottom: 15px; display: block;"></i>
			<div style="display: flex; align-items: center; margin-bottom: 20px;">
				<img src="./images/pnt2.jpg" alt="Aliza" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #FCD900; margin-right: 15px;">
				<div>
					<h3 style="font-size: 1.8rem; font-weight: 600; margin-bottom: 5px; color: #e0c7ff;">Maverick </h3>
					<p style="font-size: 1.3rem; color: #b39ddb; margin-bottom: 8px;">Montreal</p>
					<div style="color: #ffc107; font-size: 0.9rem;">
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
					</div>
				</div>
			</div>
			<p style="font-style: italic; line-height: 1.6; margin-bottom: 20px; color: #d1c4e9; font-size:1.75rem">
				"We were constantly fighting, but after consulting Pandit Nandhaji, our marriage transformed. His advice brought peace and restored harmony in our relationship."
			</p>
			<span style="display: inline-flex; align-items: center; background: rgba(9, 7, 71, 0.97); color:rgb(223, 219, 232); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem;">
				<i class="fas fa-check-circle" style="margin-right: 5px; color:rgb(235, 205, 11);"></i> Verified Client
			</span>
		</div>

		<!-- Testimonial 3 -->
		<div style="background: linear-gradient(135deg, #1E3E62 50%, #FF6500 100%); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; width: 350px; transition: all 0.5s ease; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); position: relative; overflow: hidden; border: 1px solid rgba(156, 39, 176, 0.3);">
			<div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg,rgb(233, 214, 13), #673ab7);"></div>
			<i class="fas fa-quote-left" style="font-size: 2rem; color: #FCD900; opacity: 0.5; margin-bottom: 15px; display: block;"></i>
			<div style="display: flex; align-items: center; margin-bottom: 20px;">
				<img src="./images/pnt3.jpg" alt="Anderson" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #FCD900; margin-right: 15px;">
				<div>
					<h3 style="font-size: 1.8rem; font-weight: 600; margin-bottom: 5px; color: #e0c7ff;">Aria</h3>
					<p style="font-size: 1.3rem; color: #b39ddb; margin-bottom: 8px;">Toronto </p>
					<div style="color: #ffc107; font-size: 0.9rem;">
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
					</div>
				</div>
			</div>
			<p style="font-style: italic; line-height: 1.6; margin-bottom: 20px; color: #d1c4e9; font-size:1.75rem">
				"My business was failing until I met Pandit Nandhaji. His astrological remedies helped boost my profits and brought stability. Truly a gifted spiritual advisor!"
			</p>
			<span style="display: inline-flex; align-items: center; background: rgba(9, 7, 71, 0.97); color:rgb(223, 219, 232); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem;">
				<i class="fas fa-check-circle" style="margin-right: 5px; color:rgb(235, 205, 11);"></i> Verified Client
			</span>
		</div>

		<!-- Testimonial 4 -->
		<div style="background: linear-gradient(135deg, #1E3E62 50%, #FF6500 100%); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; width: 350px; transition: all 0.5s ease; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); position: relative; overflow: hidden; border: 1px solid rgba(156, 39, 176, 0.3);">
			<div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg,rgb(233, 214, 13), #673ab7);"></div>
			<i class="fas fa-quote-left" style="font-size: 2rem; color: #FCD900; opacity: 0.5; margin-bottom: 15px; display: block;"></i>
			<div style="display: flex; align-items: center; margin-bottom: 20px;">
				<img src="./images/pnt4.jpg" alt="Priya" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #FCD900; margin-right: 15px;">
				<div>
					<h3 style="font-size: 1.8rem; font-weight: 600; margin-bottom: 5px; color: #e0c7ff;">Miles</h3>
					<p style="font-size: 1.3rem; color: #b39ddb; margin-bottom: 8px;">Toronto</p>
					<div style="color: #ffc107; font-size: 0.9rem;">
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
					</div>
				</div>
			</div>
			<p style="font-style: italic; line-height: 1.6; margin-bottom: 20px; color: #d1c4e9; font-size:1.75rem">
				"I felt stuck and drained for months. Pandit Nandhaji performed powerful black magic removal, and I finally feel free and full of energy. He's a true spiritual protector!"
			</p>
			<span style="display: inline-flex; align-items: center; background: rgba(9, 7, 71, 0.97); color:rgb(223, 219, 232); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem;">
				<i class="fas fa-check-circle" style="margin-right: 5px; color:rgb(235, 205, 11);"></i> Verified Client
			</span>
		</div>

		<!-- Testimonial 5 -->
		<div style="background: linear-gradient(135deg, #1E3E62 50%, #FF6500 100%); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; width: 350px; transition: all 0.5s ease; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); position: relative; overflow: hidden; border: 1px solid rgba(156, 39, 176, 0.3);">
			<div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg,rgb(233, 214, 13), #673ab7);"></div>
			<i class="fas fa-quote-left" style="font-size: 2rem; color: #FCD900; opacity: 0.5; margin-bottom: 15px; display: block;"></i>
			<div style="display: flex; align-items: center; margin-bottom: 20px;">
				<img src="./images/pnt5.jpg" alt="Priya" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #FCD900; margin-right: 15px;">
				<div>
					<h3 style="font-size: 1.8rem; font-weight: 600; margin-bottom: 5px; color: #e0c7ff;">Livia</h3>
					<p style="font-size: 1.3rem; color: #b39ddb; margin-bottom: 8px;">Ontario</p>
					<div style="color: #ffc107; font-size: 0.9rem;">
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
					</div>
				</div>
			</div>
			<p style="font-style: italic; line-height: 1.6; margin-bottom: 20px; color: #d1c4e9; font-size:1.75rem">
				"Pandit Nandhaji’s palm reading was so accurate—it revealed things only I knew. His insight into my future gave me clarity and confidence. Highly recommend his palmistry skills!"
			</p>
			<span style="display: inline-flex; align-items: center; background: rgba(9, 7, 71, 0.97); color:rgb(223, 219, 232); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem;">
				<i class="fas fa-check-circle" style="margin-right: 5px; color:rgb(235, 205, 11);"></i> Verified Client
			</span>
		</div>

		<!-- Testimonial 6 -->
		<div style="background: linear-gradient(135deg, #1E3E62 50%, #FF6500 100%); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; width: 350px; transition: all 0.5s ease; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); position: relative; overflow: hidden; border: 1px solid rgba(156, 39, 176, 0.3);">
			<div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg,rgb(233, 214, 13), #673ab7);"></div>
			<i class="fas fa-quote-left" style="font-size: 2rem; color: #FCD900; opacity: 0.5; margin-bottom: 15px; display: block;"></i>
			<div style="display: flex; align-items: center; margin-bottom: 20px;">
				<img src="./images/pnt6.jpg" alt="Priya" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #FCD900; margin-right: 15px;">
				<div>
					<h3 style="font-size: 1.8rem; font-weight: 600; margin-bottom: 5px; color: #e0c7ff;">Nolan</h3>
					<p style="font-size: 1.3rem; color: #b39ddb; margin-bottom: 8px;">Vancouver</p>
					<div style="color: #ffc107; font-size: 0.9rem;">
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
						<i class="fas fa-star"></i>
					</div>
				</div>
			</div>
			<p style="font-style: italic; line-height: 1.6; margin-bottom: 20px; color: #d1c4e9; font-size:1.75rem">
				"I was feeling lost and emotionally heavy. Pandit Nandhaji’s spiritual healing sessions brought peace, positivity, and balance back into my life. He’s a true divine guide."
			</p>
			<span style="display: inline-flex; align-items: center; background: rgba(9, 7, 71, 0.97); color:rgb(223, 219, 232); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem;">
				<i class="fas fa-check-circle" style="margin-right: 5px; color:rgb(235, 205, 11);"></i> Verified Client
			</span>
		</div>
	</div>
</div>

<style>
	@media (max-width: 768px) {
		.testimonial-card {
			width: 100% !important;
		}
		.section-title {
			font-size: 2.2rem !important;
		}
	}
</style>
</section>