<section class="abt" style="position: relative; overflow: hidden; padding: 60px 0;">
    <!-- Cosmic Background Elements -->
    <div class="cosmic-bg" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(ellipse at center, #344CB7 0%, #000000 100%); z-index: 0;">
        <!-- Stars -->
        <div class="stars" style="position: absolute; width: 100%; height: 100%; background-image: 
            radial-gradient(1px 1px at 20% 30%, white, rgba(0,0,0,0)),
            radial-gradient(1px 1px at 40% 70%, white, rgba(0,0,0,0)),
            radial-gradient(1px 1px at 60% 20%, white, rgba(0,0,0,0)),
            radial-gradient(1px 1px at 80% 50%, white, rgba(0,0,0,0)),
            radial-gradient(1px 1px at 30% 80%, white, rgba(0,0,0,0));
            background-size: 200px 200px;
            animation: twinkle 8s infinite;"></div>
        
        <!-- Glowing Nebula -->
        <div class="nebula" style="position: absolute; width: 80%; height: 80%; top: 10%; left: 10%; 
            background: radial-gradient(circle at 30% 30%, rgba(138, 43, 226, 0.2) 0%, transparent 40%),
                       radial-gradient(circle at 70% 70%, rgba(75, 0, 130, 0.3) 0%, transparent 50%),
                       radial-gradient(circle at 50% 20%, rgba(255, 215, 0, 0.15) 0%, transparent 30%);
            filter: blur(40px);
            opacity: 0.8;"></div>
        
        <!-- Floating Astral Symbols -->
        
    </div>

    <div class="container-fluid" style="position: relative; z-index: 1;">
        <div class="container">
            <div class="row">
                <!-- Left Column - Content -->
                <div class="col-md-6 col-sm-12 col-xs-12" style="padding: 0 15px;">
                    <div class="about-content" style="background: #FFB200 ; padding: 30px; border-radius: 10px; backdrop-filter: blur(5px); border: 1px solid rgba(255,215,0,0.3); width: 100%;">
                        <!-- Animated Heading -->
                        <div class="psychic-title" style="min-height: 80px; position: relative; margin-bottom: 20px;">
                            <h1 class="mystic-heading" style="font-size: 3.2rem; font-weight: 700; letter-spacing: 2px; font-family: 'Playfair Display', serif; line-height: 1.3;">
                                <span class="chain-word" style="display: inline-block; opacity: 0; transform: translateY(20px) rotateY(90deg); color: white;">Who</span>
                                <span class="chain-word" style="display: inline-block; opacity: 0; transform: translateY(20px) rotateY(90deg); color: white;">is</span>
                                <span class="chain-word" style="display: inline-block; opacity: 0; transform: translateY(20px) rotateY(90deg); color: #C5172E;">Pandit</span>
                                <span class="chain-word" style="display: inline-block; opacity: 0; transform: translateY(20px) rotateY(90deg); color: #C5172E;">Nandhaji?</span>
                            </h1>
                            <div class="content-section" style="margin-bottom: 20px;">
                            <span style="color: #161179; font-weight: bold; display: block; margin-bottom: 10px; font-family: 'Playfair Display', serif; font-size:2.2rem">No.1 Astrologer in Canada</span>
                            <p style="color: black; text-align: justify; font-size:1.9rem; ">Pandit Nandhaji is a highly respected and trusted astrologer in Canada, known for his accurate predictions and deep expertise in Vedic astrology. Born into a family of spiritual healers, he began his journey at a young age and has since helped thousands of clients worldwide with issues related to love, career, marriage, health, and spiritual well-being. His unique approach, compassionate guidance, and powerful remedies make him one of the best astrologers in Canada for those seeking clarity and peace of mind.</p>
                        </div>
                            
                        </div>
                        
                        <!-- Content Sections -->
                        
                    </div>
                </div>
                <br>
              <!-- Right Column - Video -->
                <div class="col-md-6 col-sm-12 col-xs-12" style="margin-top: 30px;">
                    <div class="video-container" style="border: 5px solid #FFB200; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.3); margin-bottom: 30px; overflow: hidden; background: rgba(0,0,0,0.3); position: relative; padding-bottom: 56.25%; height: 0;">
                    <video autoplay muted loop playsinline
                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                    <source src="./images/pnmmm.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                    </video>
                </div>
        </div>


            </div>
        </div>
    </div>
</section>

<style>
    /* Cosmic Background Animations */
    @keyframes twinkle {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 1; }
    }
    
    @keyframes float {
        0% { background-position: 0 0; }
        100% { background-position: 1000px 500px; }
    }
    
    /* Enhanced Glow Effects */
    .about-content {
        box-shadow: 0 0 30px rgba(138, 43, 226, 0.3), 
                    0 0 60px rgba(75, 0, 130, 0.2),
                    0 0 90px rgba(255, 215, 0, 0.1);
        transition: all 0.5s ease;
    }
    
    .about-content:hover {
        box-shadow: 0 0 40px rgba(138, 43, 226, 0.4), 
                    0 0 80px rgba(75, 0, 130, 0.3),
                    0 0 120px rgba(255, 215, 0, 0.2);
        transform: translateY(-3px);
    }
    
    /* Rest of your existing animations remain the same */
    @keyframes chainAppear {
        0% { 
            opacity: 0;
            transform: translateY(20px) rotateY(90deg);
            text-shadow: none;
        }
        50% {
            opacity: 1;
            transform: translateY(0) rotateY(0deg);
            text-shadow: 0 0 5px #FFD700;
        }
        100% {
            opacity: 1;
            transform: translateY(0) rotateY(0deg);
            text-shadow: 0 0 15px #FF8C00, 0 0 30px #FF4500;
        }
    }
    
    @keyframes trailExpand {
        from { width: 0%; }
        to { width: 100%; }
    }
    
    .chain-word {
        animation: chainAppear 1.2s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
    }
    
    .chain-word:nth-child(1) { animation-delay: 0.3s; }
    .chain-word:nth-child(2) { animation-delay: 1.0s; }
    .chain-word:nth-child(3) { animation-delay: 1.7s; }
    .chain-word:nth-child(4) { animation-delay: 2.4s; }
    
    .mystic-trail {
        animation: trailExpand 0.8s cubic-bezier(0.785, 0.135, 0.150, 0.860);
        animation-delay: 3.2s;
    }
    
    .video-container {
        transition: all 0.3s ease;
    }
    
    .video-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.4);
    }

    /* Responsive adjustments for mobile */
    @media (max-width: 767px) {
        .col-xs-12 {
            width: 100%;
            padding: 0 10px;
        }
        .about-content {
            width: 100% !important;
            margin-bottom: 20px;
        }
        .mystic-heading {
            font-size: 3.2rem !important;
        }
        .content-section span {
            font-size: 2.2rem !important;
        }
        .content-section p {
            font-size: 1.8rem !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // After all animations complete, lock final state
        setTimeout(() => {
            const words = document.querySelectorAll('.chain-word');
            words.forEach(word => {
                word.style.animation = 'none';
                word.style.opacity = '1';
                word.style.transform = 'translateY(0) rotateY(0deg)';
                word.style.textShadow = '0 0 15px #FF8C00, 0 0 30px #FF4500';
            });
        }, 4000);
        
        // Add dynamic stars for more cosmic effect
        const starsContainer = document.querySelector('.stars');
        for (let i = 0; i < 100; i++) {
            const star = document.createElement('div');
            star.style.position = 'absolute';
            star.style.width = Math.random() * 3 + 'px';
            star.style.height = star.style.width;
            star.style.backgroundColor = 'white';
            star.style.borderRadius = '50%';
            star.style.top = Math.random() * 100 + '%';
            star.style.left = Math.random() * 100 + '%';
            star.style.opacity = Math.random();
            star.style.animation = `twinkle ${5 + Math.random() * 10}s infinite alternate`;
            starsContainer.appendChild(star);
        }
    });
</script>