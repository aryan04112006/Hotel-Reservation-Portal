<?php
session_start();
$flash = $_SESSION['booking_flash'] ?? null;
unset($_SESSION['booking_flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Explore Grand Royale Hotel rooms, dining, facilities and make a booking request.">
  <title>Grand Royale Hotel | Stay Beautifully</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="#home"><span class="brand-mark">GR</span><span>GRAND ROYALE<small>HOTEL & RESORT</small></span></a>
  <button class="menu-toggle" aria-label="Open navigation" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
  <nav class="nav-links">
    <a href="#home">Home</a><a href="#about">About</a><a href="#rooms">Rooms</a>
    <a href="#dining">Dining</a><a href="#facilities">Facilities</a><a href="#gallery">Gallery</a><a href="#contact">Contact</a>
  </nav>
  <a class="header-book" href="#booking">Book a stay <span>↗</span></a>
</header>

<main>
<section class="hero" id="home">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <p class="eyebrow light">WELCOME TO GRAND ROYALE</p>
    <h1>Make room for<br><em>something wonderful.</em></h1>
    <p class="hero-copy">Thoughtful hospitality, beautiful spaces and memorable moments — all in one place.</p>
    <div class="hero-actions"><a class="btn btn-gold" href="#booking">Reserve your stay <span>→</span></a><a class="play-link" href="#about">Discover the hotel <span>↓</span></a></div>
  </div>
  <div class="hero-note"><span>01</span> A STAY TO REMEMBER</div>
</section>

<?php if ($flash): ?>
<div class="notice <?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<section class="quick-facts">
  <div><span class="fact-icon">✦</span><strong>Comfort-led stays</strong><small>Thoughtful rooms & suites</small></div>
  <div><span class="fact-icon">⌂</span><strong>Warm hospitality</strong><small>Here whenever you need us</small></div>
  <div><span class="fact-icon">◷</span><strong>Easy reservations</strong><small>Send a booking request online</small></div>
  <div><span class="fact-icon">◎</span><strong>All in one place</strong><small>Dining, leisure & relaxation</small></div>
</section>

<section class="section about-section" id="about">
  <div class="about-photo"><img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=85" alt="Elegant hotel exterior"></div>
  <div class="about-copy">
    <p class="eyebrow">A LITTLE ABOUT US</p>
    <h2>More than a place<br>to stay.</h2>
    <p class="muted">At Grand Royale, every detail is designed to make your visit feel effortless. From a warm welcome to a restful night, enjoy a comfortable base for business trips, family holidays and special escapes.</p>
    <div class="about-stats"><div><b>24/7</b><span>Guest support</span></div><div><b>3</b><span>Room categories</span></div><div><b>1</b><span>Beautiful stay</span></div></div>
    <a class="under-link" href="#facilities">Explore our facilities <span>↗</span></a>
  </div>
</section>

<section class="section rooms-section" id="rooms">
  <div class="section-top"><div><p class="eyebrow">REST YOUR WAY</p><h2>Rooms & suites</h2></div><p class="section-intro">Find the space that suits your stay, whether it is a quick getaway or a longer visit.</p></div>
  <div class="room-grid">
    <article class="room-card"><div class="room-image"><img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85" alt="Deluxe room"><span>POPULAR CHOICE</span></div><div class="room-info"><div class="room-title"><h3>Deluxe Room</h3><b>₹3,000 <small>/ night</small></b></div><p>A welcoming room with a king bed and a calm, modern feel.</p><div class="room-meta">♧ 2 guests <i>•</i> 1 king bed <i>•</i> Wi-Fi</div><a href="#booking" class="room-link" data-room="Deluxe Room">Choose this room <span>→</span></a></div></article>
    <article class="room-card"><div class="room-image"><img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=85" alt="Executive room"></div><div class="room-info"><div class="room-title"><h3>Executive Room</h3><b>₹4,500 <small>/ night</small></b></div><p>Extra space and considered touches for a more elevated stay.</p><div class="room-meta">♧ 2 guests <i>•</i> 1 king bed <i>•</i> Work desk</div><a href="#booking" class="room-link" data-room="Executive Room">Choose this room <span>→</span></a></div></article>
    <article class="room-card"><div class="room-image"><img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=85" alt="Family suite"></div><div class="room-info"><div class="room-title"><h3>Family Suite</h3><b>₹6,000 <small>/ night</small></b></div><p>A spacious option for families and guests travelling together.</p><div class="room-meta">♧ 4 guests <i>•</i> 2 beds <i>•</i> Lounge area</div><a href="#booking" class="room-link" data-room="Family Suite">Choose this room <span>→</span></a></div></article>
  </div>
  <p class="fine-print">Sample room categories and prices for demonstration. Replace them with your hotel's actual room details and rates. Taxes and availability should be confirmed by the hotel.</p>
</section>

<section class="dining-section" id="dining">
  <div class="dining-image"><img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=85" alt="Restaurant table setting"></div>
  <div class="dining-copy"><p class="eyebrow light">GOOD FOOD, GOOD COMPANY</p><h2>A table worth<br>gathering around.</h2><p>Make time for a relaxed meal in our welcoming dining space. Add your restaurant timings, cuisine, menu highlights and room-service details here.</p><ul><li>Seasonal and multi-cuisine options</li><li>Breakfast and refreshments</li><li>Vegetarian options</li><li>Room service — confirm timings at reception</li></ul><a class="btn btn-outline-light" href="#contact">Ask about dining <span>→</span></a></div>
</section>

<section class="section facilities-section" id="facilities">
  <div class="section-heading"><p class="eyebrow">THE LITTLE EXTRAS</p><h2>Made for your comfort</h2><p>Update this section to show only facilities actually available at your property.</p></div>
  <div class="facility-grid">
    <div class="facility"><span>⌁</span><h3>Complimentary Wi-Fi</h3><p>Stay connected during your visit.</p></div>
    <div class="facility"><span>♨</span><h3>Swimming pool</h3><p>Take a refreshing break and unwind.</p></div>
    <div class="facility"><span>✧</span><h3>Fitness centre</h3><p>Keep up with your fitness routine.</p></div>
    <div class="facility"><span>☕</span><h3>Dining</h3><p>Enjoy meals and refreshments on site.</p></div>
    <div class="facility"><span>♧</span><h3>Parking</h3><p>Ask our team about parking facilities.</p></div>
    <div class="facility"><span>◷</span><h3>Guest assistance</h3><p>Our team is available to help.</p></div>
  </div>
</section>

<section class="gallery-section section" id="gallery">
  <div class="section-top"><div><p class="eyebrow">A CLOSER LOOK</p><h2>Spaces to enjoy</h2></div><p class="section-intro">A glimpse of the spaces and experiences waiting for you.</p></div>
  <div class="gallery-grid">
    <img src="https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=900&q=85" alt="Hotel pool">
    <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85" alt="Hotel bedroom">
    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85" alt="Restaurant">
    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=85" alt="Hotel lounge">
  </div>
</section>

<section class="booking-section" id="booking">
  <div class="booking-intro"><p class="eyebrow light">PLAN YOUR VISIT</p><h2>Your next stay<br>starts here.</h2><p>Share your details and preferred dates. Our team can contact you to confirm availability and the final booking.</p><div class="booking-assurance">✦ &nbsp;Your request is saved securely in the hotel booking database.</div></div>
  <form class="booking-form" action="book.php" method="POST">
    <h3>Request a reservation</h3><p class="form-subtitle">Fill in the details below to send your request.</p>
    <div class="form-grid">
      <label>Full name<input type="text" name="customer_name" placeholder="Your full name" maxlength="100" required></label>
      <label>Email address<input type="email" name="email" placeholder="you@example.com" maxlength="150" required></label>
      <label>Mobile number<input type="tel" name="mobile" placeholder="Your phone number" maxlength="20" required></label>
      <label>Room type<select name="room_type" id="room_type" required><option value="">Select a room</option><option>Deluxe Room</option><option>Executive Room</option><option>Family Suite</option></select></label>
      <label>Check-in<input type="date" name="checkin" id="checkin" required></label>
      <label>Check-out<input type="date" name="checkout" id="checkout" required></label>
      <label>Number of guests<select name="guests" required><option value="">Select guests</option><option value="1">1 guest</option><option value="2">2 guests</option><option value="3">3 guests</option><option value="4">4 guests</option></select></label>
      <label>Payment method<select name="payment_method" required><option value="">Select payment method</option><option value="Cash at Hotel">Cash at Hotel (pay on arrival)</option><option value="UPI">UPI (online payment setup required)</option><option value="Debit/Credit Card">Debit/Credit Card (online payment setup required)</option></select></label>
      <label class="full-field">Special requests <span class="optional">(optional)</span><textarea name="special_requests" rows="3" maxlength="1000" placeholder="Any preferences or requests?"></textarea></label>
    </div>
    <button class="btn btn-gold submit-btn" type="submit">Send booking request <span>→</span></button>
    <p class="form-note">Your selected payment method and estimated room amount will be saved with your booking. Online UPI/card collection is not activated yet; those payments remain Pending until a payment gateway is connected and payment is verified. Cash is payable at the hotel.</p>
  </form>
</section>

<section class="contact-section section" id="contact">
  <div><p class="eyebrow">WE'RE HERE TO HELP</p><h2>Let's make your<br>stay special.</h2><p class="muted">Have a question about rooms, facilities or your reservation? Contact the hotel team.</p></div>
  <div class="contact-details">
    <div><small>ADDRESS</small><p>Replace with your hotel's full address, city and PIN code.</p></div>
    <div><small>PHONE</small><p>+91 XXXXX XXXXX</p></div>
    <div><small>EMAIL</small><p>reservations@example.com</p></div>
    <div><small>CHECK-IN / CHECK-OUT</small><p>Example: 2:00 PM / 11:00 AM — update to actual timings.</p></div>
  </div>
</section>
</main>

<footer class="footer"><a class="brand footer-brand" href="#home"><span class="brand-mark">GR</span><span>GRAND ROYALE<small>HOTEL & RESORT</small></span></a><p>Thoughtful hospitality. Memorable stays.</p><div><a href="#home">Back to top ↑</a><a href="login.php">Staff login</a></div><small>© <?= date('Y') ?> Grand Royale Hotel. Demo website — replace sample details before publishing.</small></footer>

<script>
  const today = new Date().toISOString().split('T')[0];
  const checkin = document.getElementById('checkin');
  const checkout = document.getElementById('checkout');
  checkin.min = today;
  checkin.addEventListener('change', () => {
    checkout.min = checkin.value;
    if (checkout.value && checkout.value <= checkin.value) checkout.value = '';
  });
  document.querySelectorAll('.room-link').forEach(link => {
    link.addEventListener('click', () => {
      document.getElementById('room_type').value = link.dataset.room;
    });
  });
</script>
</body>
</html>
