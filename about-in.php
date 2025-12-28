<!-- First Section: Welcome with Video Background -->
<section style="position: relative; height: 400px; overflow: hidden;">
    <video autoplay muted loop playsinline style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
        <source src="./images/pna1.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div style="position: relative; z-index: 2; height: 100%; display: flex; justify-content: center; align-items: center; color: white; text-align: center;">
        <h1 class="welcome-heading" style="font-size: 40px; font-weight: bold; font-family: 'Playfair Display', serif;color:white">Welcome to Astrologer Pandit Nandhaji</h1>

    </div>
</section>


<!-- Second Section: Image on Left, Content on Right -->
<section class="animated-bg">
    <div class="stars"></div>
    <div class="stars2"></div>
    <div class="stars3"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center">
            <!-- Left Side Content -->
            <div class="col-md-6">
                <h2 style="font-size:3.8rem; font-family: 'Playfair Display', serif; color: yellow">Ancient Wisdom Meets Modern Insights</h2>
                <h3 style="color:black;">Discover the Art of Astrology</h3>
                <p align="justify" style="font-size:1.8rem;color:white">
                At <strong>Astro Aura</strong>, Pandit Nandhaji believes astrology is a sacred journey toward self-discovery and spiritual clarity. It’s more than just predicting events—it’s about aligning with cosmic energies, understanding your life’s true purpose, and unlocking your highest potential through the timeless wisdom of Vedic astrology.


                </p>
                <p align="justify" style="font-size:1.8rem; color:white">
                With a blend of ancient Vedic wisdom and intuitive insight, Pandit Nandhaji guides individuals through life’s challenges toward clarity and fulfillment. At Astro Aura, astrology is not just about predicting the future—it’s a profound tool for understanding yourself, making empowered decisions, and living with purpose. Discover the deeper meaning behind your journey and align with the universe’s powerful energies.


                </p>
            </div>

            <!-- Right Side Image -->
            <div class="col-md-6">
           <img src="./images/pna.jpg" alt="Astrology" class="img-fluid rounded shadow"
            style="width: 100%;  border: 4px solid #fff;">
        </div>

        </div>
    </div>
</section>



<style>
@keyframes fadeZoomIn {
  0% {
    opacity: 0;
    transform: scale(0.8);
  }
  100% {
    opacity: 1;
    transform: scale(1);
  }
}

.welcome-heading {
  animation: fadeZoomIn 2s ease-out;
}

@keyframes gradientShift {
  0% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
  100% {
    background-position: 0% 50%;
  }
}

.animated-bg {
  background: linear-gradient(45deg,rgb(167, 4, 4), #6b5bff);
  background-size: 300% 300%;
  animation: gradientShift 10s ease infinite;
  color: white;
  padding: 60px 0;
}

</style>
