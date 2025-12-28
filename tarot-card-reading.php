<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<?php
	include('header.php');
	?>
	
	<!-- Tarot Card Reading Section -->
	<section style="padding: 60px 0; background: linear-gradient(135deg, #e0e8ff, #f7f7ff); min-height: 100vh; display: flex; align-items: center;">
	  <div class="container">
	    <div class="row justify-content-center">
	      <div class="col-xl-10 col-lg-11 col-md-12">
	        <!-- Modern Card Design -->
	        <div style="background: rgba(255, 255, 255, 0); border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.2);">
	          <!-- Header Section -->
	          <div style="background: linear-gradient(135deg, #6a1b9a 0%, #38006b 100%); padding: 30px; text-align: center;">
	            <h2 style="color: white; font-size: 36px; font-weight: 700; margin: 0; letter-spacing: 1px;">
	              <span style="display: inline-block; border-bottom: 3px solid #ffd600; padding-bottom: 8px; font-family: 'Playfair Display', serif;">Tarot Card Reading</span>
	            </h2>
	          </div>
	          
	          <!-- Content Section -->
	          <div style="padding: 30px; background: rgba(255,255,255,0.85);">
	            <!-- Main Content - Flex row on desktop, column on mobile -->
	            <div style="display: flex; flex-direction: column;">
	              <div style="display: flex; flex-wrap: wrap; gap: 30px;">
	                <!-- Text Content - Left side on desktop -->
	                <div style="flex: 1; min-width: 300px; order: 1;">
	                  <div style="border-left: 4px solid #6a1b9a; padding-left: 20px; margin-bottom: 25px;">
	                    <p style="font-size: 1.75rem; line-height: 1.7; color: #333; margin-bottom: 20px;">
						Seeking divine guidance for your life path? Pandit Nandhaji offers profound tarot card readings that reveal hidden truths, illuminate opportunities, and provide spiritual direction. His intuitive interpretations combine ancient wisdom with psychic insight to help you navigate life's challenges.
	                    </p>
	                    <p style="font-size: 1.75rem; line-height: 1.7; color: #333;">
	                      Through the mystical tarot, he accesses cosmic knowledge to provide clarity on love, career, finances, and spiritual growth. His readings have helped thousands gain perspective, make empowered decisions, and understand their soul's journey.
	                    </p>
	                  </div>
	                  
	                  <!-- Services Highlights -->
	                  <div style="background: rgba(243,229,245,0.9); border-radius: 12px; padding: 20px; margin-top: 20px; border: 1px solid #ce93d8;">
	                    <h4 style="color: #6a1b9a; font-size: 20px; margin-top: 0; margin-bottom: 15px;">
	                      <i class="fas fa-star" style="color: #ffd600; margin-right: 8px;"></i> Reading Types
	                    </h4>
	                    <ul style="padding-left: 20px; margin-bottom: 0;">
	                      <li style="margin-bottom: 8px; font-size: 14px; color: #555;">Celtic Cross (Comprehensive Life Reading)</li>
	                      <li style="margin-bottom: 8px; font-size: 14px; color: #555;">Love & Relationship Spread</li>
	                      <li style="margin-bottom: 8px; font-size: 14px; color: #555;">Career Path & Financial Guidance</li>
	                      <li style="font-size: 14px; color: #555;">Spiritual Growth & Karmic Insight</li>
	                    </ul>
	                  </div>
	                </div>
	                
	                <!-- Image Section - Right side on desktop -->
	                <div style="flex: 1; min-width: 300px; order: 2;">
	                  <div style="height: 100%; display: flex; flex-direction: column; gap: 20px;">
	                    <!-- Main Reader Image -->
	                    <div style="background: rgba(240,240,240,0.8); border-radius: 12px; overflow: hidden; height: 300px; border: 2px solid #6a1b9a;">
	                      <img src="./images/pnt.jpg" alt="Tarot Reader Nandhaji" style="width: 100%; height: 100%; object-fit: cover;">
	                    </div>
	                    
	                    <!-- Tarot Icons Grid -->
	                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
	                      <div style="background: rgba(225,190,231,0.9); border-radius: 8px; padding: 12px; text-align: center; border: 1px solid #ba68c8;">
	                        <i class="fas fa-eye" style="font-size: 20px; color: #6a1b9a; margin-bottom: 5px;"></i>
	                        <p style="font-size: 11px; margin: 0; color: #333;">Insight</p>
	                      </div>
	                      <div style="background: rgba(225,190,231,0.9); border-radius: 8px; padding: 12px; text-align: center; border: 1px solid #ba68c8;">
	                        <i class="fas fa-question" style="font-size: 20px; color: #6a1b9a; margin-bottom: 5px;"></i>
	                        <p style="font-size: 11px; margin: 0; color: #333;">Guidance</p>
	                      </div>
	                      <div style="background: rgba(225,190,231,0.9); border-radius: 8px; padding: 12px; text-align: center; border: 1px solid #ba68c8;">
	                        <i class="fas fa-fist-raised" style="font-size: 20px; color: #6a1b9a; margin-bottom: 5px;"></i>
	                        <p style="font-size: 11px; margin: 0; color: #333;">Empowerment</p>
	                      </div>
	                    </div>
	                  </div>
	                </div>
	              </div>
	              
	              <!-- CTA Button -->
	              <div style="text-align: center; margin-top: 30px; order: 3;">
	                <a href="contact-us.php" style="display: inline-block; background: linear-gradient(135deg, #6a1b9a 0%, #38006b 100%); color: white; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 16px; box-shadow: 0 5px 15px rgba(106,27,154,0.3); transition: all 0.3s;">
	                  Get Your Tarot Reading Now
	                  <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
	                </a>
	              </div>
	            </div>
	          </div>
	        </div>
	      </div>
	    </div>
	  </div>
	</section>

<style>
  /* Default mobile layout (stacked) */
  @media (max-width: 767px) {
    .content-columns {
      flex-direction: column;
    }
    .text-content, .image-content {
      min-width: 100% !important;
      max-width: 100% !important;
    }
    .image-content {
      margin-top: 20px !important;
    }
  }

  /* Tablet and desktop layout (side by side) */
  @media (min-width: 768px) {
    .content-columns {
      flex-direction: row;
    }
    .text-content {
      order: 1 !important;
      padding-right: 15px;
    }
    .image-content {
      order: 2 !important;
      padding-left: 15px;
    }
  }

  /* Larger desktop adjustments */
  @media (min-width: 1200px) {
    .main-card {
      padding: 40px !important;
    }
  }
</style>

<?php
include('testimonials.php');
?>
<?php
include('locations.php');
?>
<?php
include('footer.php');
?>