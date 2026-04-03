<?php
$enquiryMessage = "";
$enquiryStatus = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["enquiry_submit"])) {
  $name = trim($_POST["name"] ?? "");
  $phone = trim($_POST["phone"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $message = trim($_POST["message"] ?? "");

  if ($name === "" || $phone === "" || $message === "") {
    $enquiryStatus = "error";
    $enquiryMessage = "Please fill all required fields before submitting your enquiry.";
  } else {
    $to = "info@zaratoursandtravels.com";
    $subject = "New Enquiry - Zara Tours And Travels";
    $safeName = htmlspecialchars($name, ENT_QUOTES, "UTF-8");
    $safePhone = htmlspecialchars($phone, ENT_QUOTES, "UTF-8");
    $safeEmail = htmlspecialchars($email, ENT_QUOTES, "UTF-8");
    $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, "UTF-8"));

    $body = "New enquiry received from website.\n\n";
    $body .= "Name: " . $safeName . "\n";
    $body .= "Phone: " . $safePhone . "\n";
    $body .= "Email: " . $safeEmail . "\n";
    $body .= "Message: " . str_replace("<br />", "\n", $safeMessage) . "\n";

    $headers = "From: Zara Tours And Travels <no-reply@localhost>\r\n";
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $headers .= "Reply-To: " . $email . "\r\n";
    }

    if (mail($to, $subject, $body, $headers)) {
      $enquiryStatus = "success";
      $enquiryMessage = "Thank you! Your enquiry was sent successfully.";
    } else {
      $enquiryStatus = "error";
      $enquiryMessage = "Enquiry could not be sent right now. Please call or WhatsApp us directly.";
    }
  }
}
?>
<?php include "includes/header.php"; ?>

<main>
  <section class="hero hero--full">
    <div class="hero-slide active" style="background-image: linear-gradient(120deg, rgba(9,71,125,0.86), rgba(76,141,255,0.70)), url('assets/images/banner-1.webp');">
      <div class="container hero__content" data-aos="fade-up">
        <div class="hero__grid">
          <div class="hero__left">
            <p class="hero__eyebrow"><i class="fa-solid fa-location-dot"></i> Diu | Dwarka | Somnath | Gujarat</p>
            <h1>Ride Better With <span class="dual-tone hero-dual">Zara Tours</span></h1>
            <p>Premium AC cars, trusted drivers, and fast booking support for local rides, airport transfers, and outstation journeys.</p>
            <div class="hero__chips">
              <span><i class="fa-solid fa-circle-check"></i> Verified Drivers</span>
              <span><i class="fa-solid fa-circle-check"></i> Clean AC Fleet</span>
              <span><i class="fa-solid fa-circle-check"></i> Transparent Fare</span>
            </div>
            <div class="hero__buttons">
              <a class="btn" href="https://wa.me/917874579300" target="_blank" rel="noopener">Book On WhatsApp</a>
              <a class="btn btn--ghost" href="services.php">Explore Services</a>
            </div>
          </div>
          <aside class="hero__right">
            <div class="hero-side-card">
              <h3>Quick Booking</h3>
              <p>Call now for instant fare and vehicle availability.</p>
              <a class="btn btn--small" href="tel:+917874579300"><i class="fa-solid fa-phone"></i> +91 78745 79300</a>
              <ul>
                <li><i class="fa-solid fa-taxi"></i> Airport Taxi</li>
                <li><i class="fa-solid fa-road"></i> Outstation Rides</li>
                <li><i class="fa-solid fa-van-shuttle"></i> Tempo Traveller</li>
              </ul>
            </div>
          </aside>
        </div>
        <div class="hero__stats">
          <article><strong>10K+</strong><span>Successful Trips</span></article>
          <article><strong>4.8/5</strong><span>Client Rating</span></article>
          <article><strong>24x7</strong><span>Booking Assistance</span></article>
        </div>
      </div>
    </div>
    <div class="hero-slide" style="background-image: linear-gradient(120deg, rgba(65,78,202,0.78), rgba(61,186,196,0.72)), url('assets/images/banner-2.jpeg');">
      <div class="container hero__content">
        <div class="hero__grid">
          <div class="hero__left">
            <p class="hero__eyebrow"><i class="fa-solid fa-car-side"></i> Airport | Intercity | Outstation</p>
            <h1>Comfortable AC Cabs For Every Trip</h1>
            <p>Get on-time pickup, smooth travel, and destination-focused taxi support from Diu to major Gujarat routes.</p>
            <div class="hero__chips">
              <span><i class="fa-solid fa-circle-check"></i> Airport Taxi</span>
              <span><i class="fa-solid fa-circle-check"></i> Tempo Traveller</span>
              <span><i class="fa-solid fa-circle-check"></i> Family Tour Cabs</span>
            </div>
            <div class="hero__buttons">
              <a class="btn" href="tel:+917874579300">Call Now</a>
              <a class="btn btn--ghost" href="contact.php">Get Fare Quote</a>
            </div>
          </div>
          <aside class="hero__right">
            <div class="hero-side-card">
              <h3>Top Routes</h3>
              <p>Most-booked destination rides from Diu.</p>
              <ul>
                <li><i class="fa-solid fa-location-dot"></i> Diu to Dwarka</li>
                <li><i class="fa-solid fa-location-dot"></i> Diu to Somnath</li>
                <li><i class="fa-solid fa-location-dot"></i> Diu to Gujarat Cities</li>
              </ul>
              <a class="btn btn--small" href="https://wa.me/917874579300" target="_blank" rel="noopener">WhatsApp Quote</a>
            </div>
          </aside>
        </div>
        <div class="hero__stats">
          <article><strong>Fast</strong><span>Response Time</span></article>
          <article><strong>Safe</strong><span>Travel Experience</span></article>
          <article><strong>Best</strong><span>Value Rides</span></article>
        </div>
      </div>
    </div>
    <div class="hero-controls">
      <button class="hero-control hero-control--prev" type="button" aria-label="Previous slide"><i class="fa-solid fa-chevron-left"></i></button>
      <div class="hero-dots" aria-label="Hero slide indicators"></div>
      <button class="hero-control hero-control--next" type="button" aria-label="Next slide"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
  </section>

  <section class="section about-home section-theme section-theme--indigo has-shape has-shape--left">
    <div class="container split">
      <div data-aos="fade-right">
        <p class="section-tag">About Zara Tours</p>
        <h2><span class="dual-tone">Trusted Travel</span> Partner In Diu</h2>
        <p>Zara Tours And Travels delivers professional local and outstation transport solutions with car rental, taxi service, and tempo traveller options for families, groups, and business guests.</p>
        <ul class="checks">
          <li>AC car rental for local, airport, and outstation travel</li>
          <li>Toyota and premium cars for comfort-focused rides</li>
          <li>Quick booking support on call and WhatsApp</li>
        </ul>
        <div class="about-home__meta">
          <div><strong>10K+</strong><span>Trips Completed</span></div>
          <div><strong>4.8/5</strong><span>Client Reviews</span></div>
          <div><strong>24x7</strong><span>Booking Support</span></div>
        </div>
        <a class="btn" href="about.php">Read Full About</a>
      </div>
      <div class="image-card about-home__image" data-aos="zoom-in">
        <img src="assets/images/about.jpg" alt="About Zara Tours And Travels team">
      </div>
    </div>
    <img class="section-bg section-bg--left" src="assets/images/banner-3.jpeg" alt="">
  </section>

  <section class="section section-theme section-theme--orange has-shape has-shape--right">
    <div class="container">
      <div class="section-head" data-aos="fade-up">
        <h2><span class="dual-tone">Our Travel</span> Services</h2>
        <p>We provide complete transport support including car rental, airport taxi, outstation tours, Gujarat intercity rides, and tempo traveller bookings.</p>
      </div>
      <div class="grid grid-4">
        <article class="card service-card" data-aos="fade-up">
          <img src="assets/images/car-raintal.png" alt="Car rental service">
          <div class="card-body"><h3>Car Rental</h3><p>Affordable rental cars for city use and long trips with flexible booking slots.</p><a class="btn btn--small" href="https://wa.me/917874579300" target="_blank" rel="noopener">Book Now</a></div>
        </article>
        <article class="card service-card" data-aos="fade-up" data-aos-delay="100">
          <img src="assets/images/taxi-service.png" alt="Taxi services">
          <div class="card-body"><h3>Taxi Services</h3><p>Local and intercity taxi support with trained drivers and clean AC cabs.</p><a class="btn btn--small" href="https://wa.me/917874579300" target="_blank" rel="noopener">Book Now</a></div>
        </article>
        <article class="card service-card" data-aos="fade-up" data-aos-delay="200">
          <img src="assets/images/tourpackage.png" alt="Airport and outstation service">
          <div class="card-body"><h3>Airport & Outstation</h3><p>On-time airport taxi and outstation service for smooth, hassle-free departures.</p><a class="btn btn--small" href="https://wa.me/917874579300" target="_blank" rel="noopener">Book Now</a></div>
        </article>
        <article class="card service-card" data-aos="fade-up" data-aos-delay="300">
          <img src="assets/images/Outstation.png" alt="Tempo traveller on rent">
          <div class="card-body"><h3>Tempo Traveller</h3><p>Comfortable group travel vehicles for family functions, pilgrimages, and tours.</p><a class="btn btn--small" href="https://wa.me/917874579300" target="_blank" rel="noopener">Book Now</a></div>
        </article>
      </div>
    </div>
    <img class="section-bg section-bg--right" src="assets/images/banner4.png" alt="">
  </section>

  <section class="section section-theme section-theme--blue has-shape has-shape--left">
    <div class="container">
      <div class="section-head" data-aos="fade-up">
        <h2><span class="dual-tone">Popular</span> Routes</h2>
        <p>Most booked routes from Diu include pilgrimage circuits, airport transfers, and full-day intercity travel across Gujarat.</p>
      </div>
      <div class="grid grid-3 routes">
        <article class="route route-card" data-aos="fade-up">
          <img src="assets/images/dwarka.webp" alt="Diu to Dwarka route">
          <h3>Diu - Dwarka</h3>
        </article>
        <article class="route route-card" data-aos="fade-up" data-aos-delay="100">
          <img src="assets/images/somnath.jpg" alt="Diu to Somnath route">
          <h3>Diu - Somnath</h3>
        </article>
        <article class="route route-card" data-aos="fade-up" data-aos-delay="200">
          <img src="assets/images/gujarat-intercity.jpg" alt="Diu to Gujarat intercity route">
          <h3>Diu - Gujarat Intercity</h3>
        </article>
      </div>
    </div>
  </section>

  <section class="section section-theme section-theme--soft has-shape has-shape--right">
    <div class="container">
      <div class="section-head" data-aos="fade-up">
        <h2><span class="dual-tone">Travel</span> Destinations</h2>
        <p>Plan your next ride with our destination-focused services for spiritual visits, beach trips, business commutes, and weekend family travel.</p>
      </div>
      <div class="grid grid-4">
        <article class="card feature-card"><span><i class="fa-solid fa-place-of-worship"></i></span><h3>Dwarka</h3><p>Reliable taxi support for temple darshan and same-day return options.</p></article>
        <article class="card feature-card"><span><i class="fa-solid fa-om"></i></span><h3>Somnath</h3><p>Comfortable one-way and round-trip bookings with route assistance.</p></article>
        <article class="card feature-card"><span><i class="fa-solid fa-plane-departure"></i></span><h3>Airport Transfers</h3><p>Timely pickup and drop plans with luggage-friendly vehicle options.</p></article>
        <article class="card feature-card"><span><i class="fa-solid fa-map-location-dot"></i></span><h3>Gujarat Tours</h3><p>Multi-city travel packages for families, corporates, and tourist groups.</p></article>
      </div>
    </div>
  </section>

  <section class="section section-theme section-theme--green has-shape has-shape--left">
    <div class="container">
      <div class="section-head" data-aos="fade-up">
        <h2><span class="dual-tone">Available</span> AC Fleet</h2>
        <p>Choose from sedans, SUVs, Toyota options, and tempo travellers based on group size, route, and comfort preference.</p>
      </div>
      <div class="grid grid-4 cars">
        <article class="car-card" data-aos="zoom-in">
          <img src="assets/images/tatazest.png" alt="AC sedan car rental">
          <a class="btn btn--small" href="https://wa.me/917874579300" target="_blank" rel="noopener">Book Now</a>
        </article>
        <article class="car-card" data-aos="zoom-in" data-aos-delay="100">
          <img src="assets/images/naxon.png" alt="Toyota AC rental car">
          
          <a class="btn btn--small" href="https://wa.me/917874579300" target="_blank" rel="noopener">Book Now</a>
        </article>
        <article class="car-card" data-aos="zoom-in" data-aos-delay="200">
          <img src="assets/images/sierra.png" alt="SUV car rental">
          <a class="btn btn--small" href="https://wa.me/917874579300" target="_blank" rel="noopener">Book Now</a>
        </article>
        <article class="car-card" data-aos="zoom-in" data-aos-delay="300">
          <img src="assets/images/swift.png" alt="Tempo traveller on rent">
        <a class="btn btn--small" href="https://wa.me/917874579300" target="_blank" rel="noopener">Book Now</a>
        </article>
      </div>
    </div>
  </section>

  <section class="section section-theme section-theme--violet has-shape has-shape--right">
    <div class="container">
      <div class="section-head" data-aos="fade-up">
        <h2><span class="dual-tone">Why Choose</span> Zara Tours</h2>
        <p>Our team combines route knowledge, transparent pricing, and comfort-first service so every trip is safe, smooth, and on schedule.</p>
      </div>
      <div class="grid grid-4">
        <article class="card feature-card"><span>01</span><h3>Verified Drivers</h3><p>Experienced and polite drivers for safe city and highway journeys.</p></article>
        <article class="card feature-card"><span>02</span><h3>AC Comfort</h3><p>Clean AC cars maintained regularly for a comfortable travel experience.</p></article>
        <article class="card feature-card"><span>03</span><h3>Route Expertise</h3><p>Local understanding of Diu, Dwarka, Somnath, and key Gujarat routes.</p></article>
        <article class="card feature-card"><span>04</span><h3>Quick Booking</h3><p>Book instantly on call or WhatsApp and receive fast confirmation.</p></article>
      </div>
    </div>
  </section>

  <section class="section section-theme section-theme--orange has-shape has-shape--left">
    <div class="container">
      <div class="section-head" data-aos="fade-up">
        <h2><span class="dual-tone">Easy</span> Booking Process</h2>
        <p>Book your ride in simple steps and get complete support from quote to drop-off.</p>
      </div>
      <div class="grid grid-4">
        <article class="card feature-card"><span>1</span><h3>Share Trip Details</h3><p>Tell us your date, route, pickup location, and vehicle preference.</p></article>
        <article class="card feature-card"><span>2</span><h3>Get Best Quote</h3><p>Receive transparent fare and vehicle options without hidden charges.</p></article>
        <article class="card feature-card"><span>3</span><h3>Confirm Booking</h3><p>Confirm instantly via call or WhatsApp and lock your travel slot.</p></article>
        <article class="card feature-card"><span>4</span><h3>Start Journey</h3><p>Enjoy smooth pickup, comfortable ride, and complete trip assistance.</p></article>
      </div>
    </div>
  </section>

  <section class="section section-theme section-theme--dark">
    <div class="container">
      <div class="section-head section-head--light" data-aos="fade-up">
        <h2><span class="dual-tone light-tone">Client</span> Testimonials</h2>
        <p>Real customer feedback from airport rides, family tours, pilgrimages, and outstation journeys across Diu and Gujarat.</p>
      </div>
      <div class="testimonial-slider" id="testimonialSlider">
        <div class="testimonial-track">
          <article class="testimonial-card"><div class="t-head"><span class="t-quote"><i class="fa-solid fa-quote-left"></i></span><span class="t-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span></div><p>"Excellent service for our Diu to Dwarka trip. Clean car and polite driver."</p><h4>Mahesh Patel</h4></article>
          <article class="testimonial-card"><div class="t-head"><span class="t-quote"><i class="fa-solid fa-quote-left"></i></span><span class="t-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span></div><p>"Airport pickup was on time and booking process was super quick."</p><h4>Riya Shah</h4></article>
          <article class="testimonial-card"><div class="t-head"><span class="t-quote"><i class="fa-solid fa-quote-left"></i></span><span class="t-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span></div><p>"Best choice for family outstation travel in Gujarat. Highly recommended."</p><h4>Nilesh Mehta</h4></article>
          <article class="testimonial-card"><div class="t-head"><span class="t-quote"><i class="fa-solid fa-quote-left"></i></span><span class="t-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span></div><p>"Tempo traveller was neat, spacious, and great for our group journey."</p><h4>Rashmi Trivedi</h4></article>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-theme section-theme--blue has-shape has-shape--right">
    <div class="container">
      <div class="section-head" data-aos="fade-up">
        <h2><span class="dual-tone">Travel</span> Gallery</h2>
        <p>A quick look at our fleet and real travel moments from customer rides and destination trips.</p>
      </div>
      <div class="grid grid-4 gallery-home">
        <article class="gallery-card" data-aos="zoom-in"><img src="assets/images/gallery/1.jpeg" alt="Gallery image 1"></article>
        <article class="gallery-card" data-aos="zoom-in" data-aos-delay="100"><img src="assets/images/gallery/2.jpeg" alt="Gallery image 2"></article>
        <article class="gallery-card" data-aos="zoom-in" data-aos-delay="200"><img src="assets/images/gallery/4.jpeg" alt="Gallery image 3"></article>
        <article class="gallery-card" data-aos="zoom-in" data-aos-delay="300"><img src="assets/images/gallery/5.jpeg" alt="Gallery image 4"></article>
      </div>
      <div class="section-action" data-aos="fade-up">
        <a class="btn" href="gallery.php">View More</a>
      </div>
    </div>
  </section>

  <section class="section section-theme section-theme--soft">
    <div class="container">
      <div class="section-head" data-aos="fade-up">
        <h2><span class="dual-tone">Frequently Asked</span> Questions</h2>
        <p>Clear answers about booking, fares, route coverage, and vehicle availability.</p>
      </div>
      <div class="faq-layout">
        <div class="faq" data-aos="fade-right">
          <details><summary>How can I book a taxi or rental car?</summary><p>You can call us directly on +91 78745 79300 or book on WhatsApp for quick confirmation.</p></details>
          <details><summary>Do you provide airport taxi service?</summary><p>Yes, we offer timely airport pickup and drop with clean AC vehicles.</p></details>
          <details><summary>Can I book a cab for Dwarka and Somnath?</summary><p>Yes, we provide dedicated taxi services for Dwarka, Somnath, and other Gujarat routes.</p></details>
          <details><summary>Do you offer intercity and outstation rides?</summary><p>Yes, one-way and round-trip options are available for intercity and outstation travel.</p></details>
          <details><summary>Is Tempo Traveller available on rent?</summary><p>Yes, tempo travellers are available for group travel, events, and family tours.</p></details>
          <details><summary>Can I get AC Toyota car rental?</summary><p>Yes, AC Toyota and other comfortable cars are available subject to slot availability.</p></details>
        </div>
        <div class="enquiry-card" id="faq-enquiry" data-aos="fade-left">
          <h3>Quick Enquiry Form</h3>
          <p>Share your route, date, and car preference. Our team will call back quickly with best fare options.</p>
          <?php if ($enquiryMessage !== ""): ?>
            <p class="form-alert <?= $enquiryStatus === "success" ? "form-alert--success" : "form-alert--error" ?>">
              <?= $enquiryMessage; ?>
            </p>
          <?php endif; ?>
          <form class="enquiry-form" action="#faq-enquiry" method="post">
            <input type="text" name="name" placeholder="Your Name *" required>
            <input type="tel" name="phone" placeholder="Phone Number *" required>
            <input type="email" name="email" placeholder="Email (optional)">
            <textarea name="message" rows="4" placeholder="Trip details: destination, date, pickup location *" required></textarea>
            <button class="btn" type="submit" name="enquiry_submit">Send Enquiry</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <section class="section cta section-theme section-theme--cta">
    <div class="container cta__box" data-aos="zoom-in">
      <p class="section-tag">Instant Booking</p>
      <h2><span class="dual-tone light-tone">Book Your</span> Next Ride Today</h2>
      <p>Call or WhatsApp us now for quick fare confirmation and instant vehicle availability.</p>
      <div class="cta-points">
        <span><i class="fa-solid fa-circle-check"></i> Quick Response</span>
        <span><i class="fa-solid fa-circle-check"></i> Best Fare</span>
        <span><i class="fa-solid fa-circle-check"></i> Trusted Drivers</span>
      </div>
      <div class="hero__buttons">
        <a class="btn" href="tel:+917874579300"><i class="fa-solid fa-phone"></i> Call Now</a>
        <a class="btn btn--ghost" href="https://wa.me/917874579300" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp Now</a>
      </div>
    </div>
  </section>
</main>

<?php include "includes/footer.php"; ?>
