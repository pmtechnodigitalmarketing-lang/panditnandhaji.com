	
<section style="background: radial-gradient(circle at top left, #e0e8ff, #f7f7ff); padding: 80px 20px;">
  <div class="container" style="max-width: 1200px; margin: auto;">
    <div style="text-align: center; margin-bottom: 50px;">
      <h2 style="font-size: 3.4rem; color: #2e2e50; font-family: 'Playfair Display', serif;">Astrology FAQ's</h2>
      <p style="color: #555; font-size: 1.6rem;">Insights from <strong>Pandit Nandhaji</strong></p>
    </div>

    <div class="faq-grid">
      <!-- Left Column -->
      <div class="faq-column">
        <div class="faq-item active">
          <div class="faq-question">🔮 How do astrologers help?</div>
          <div class="faq-answer">
          Astrologers interpret birth charts to reveal your strengths, life purpose, personality traits, and the timing of key events, helping you make informed decisions and align with your destiny.

          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">🌠 How does astrology work?</div>
          <div class="faq-answer">
          Astrology connects planetary positions to personality traits and life patterns, offering deep spiritual insights, guidance, and the perfect timing for important life decisions and events.

          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">💍 Can astrology predict marriage?</div>
          <div class="faq-answer">
          Astrology predicts timing and compatibility through the 7th house, Venus, Jupiter, and marriage yogas, revealing ideal partners and the best time for love and long-term relationships.

          </div>
        </div>
      </div>

      <!-- Right Column -->
      <div class="faq-column">
        <div class="faq-item">
          <div class="faq-question">📊 How accurate are Pandit Nandhaji's readings?</div>
          <div class="faq-answer">
          Pandit Nandhaji is trusted by over 5000 clients across Canada for his intuitive and accurate readings, offering deep insights through astrology, palmistry, and spiritual guidance.

          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">🌎 Is Nandhaji popular in Canada?</div>
          <div class="faq-answer">
          Many clients in Canada praise Pandit Nandhaji for his powerful results, compassionate approach, and accurate readings in love, career, marriage, and spiritual guidance.

          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">⚛️ What makes him different?</div>
          <div class="faq-answer">
          Pandit Nandhaji combines Vedic astrology and deep intuition to create personalized solutions for love, career, marriage, and spiritual issues, trusted by thousands for accurate guidance.

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.faq-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 30px;
}

.faq-column {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.faq-item {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.08);
  overflow: hidden;
  transition: 0.3s ease;
}

.faq-question {
  padding: 20px 24px;
  font-size: 2rem;
  font-weight: bold;
  color: #161179;
  background: #f9f9ff;
  cursor: pointer;
  display: flex;
  align-items: center;
  background-Color:#FFB200;
}

.faq-answer {
  padding: 0 24px;
  max-height: 0;
  overflow: hidden;
  color: #444;
  font-size: 1.75rem;
  line-height: 1.6;
  transition: max-height 0.4s ease, padding 0.3s ease;
}

/* Show active answer */
.faq-item.active .faq-answer {
  max-height: 500px;
  padding: 18px 24px 24px;
}

/* Responsive */
@media (max-width: 768px) {
  h2 {
    font-size: 2.2rem;
  }
  .faq-question {
    font-size: 2rem;
  }
  .faq-answer {
    font-size: 1.75rem;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    item.querySelector('.faq-question').addEventListener('click', () => {
      faqItems.forEach(i => i.classList.remove('active')); // Close all
      item.classList.add('active'); // Open clicked
    });
  });
});
</script>
