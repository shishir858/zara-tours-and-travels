<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zara Tours And Travels</title>
  <meta name="description" content="Zara Tours And Travels offers car rental, taxi services, airport transfer, outstation rides, and tempo traveller booking in Diu, Dwarka, Somnath, and across Gujarat.">
  <link rel="icon" type="image/png" href="assets/images/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="top-header">
    <div class="container top-header__inner">
      <div class="top-left">
        <p><i class="fa-solid fa-location-dot"></i> Foreign Market, Bandar Chok, At, Diu, Ghoghola, Gujarat 362540</p>
      </div>
      <div class="top-right">
        <a href="tel:+917874579300"><i class="fa-solid fa-phone"></i> +91 78745 79300</a>
        <a href="contact.php"><i class="fa-solid fa-envelope"></i> Quick Enquiry</a>
      </div>
    </div>
  </header>

  <nav class="navbar">
    <div class="container navbar__inner">
      <a href="index.php" class="logo" aria-label="Zara Tours And Travels Home">
        <img src="assets/images/logo.png" alt="Zara Tours And Travels logo">
      </a>
      <button id="menuToggle" class="menu-toggle" aria-label="Open menu">☰</button>
      <ul id="navLinks" class="nav-links">
        <li><a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a></li>
        <li><a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About</a></li>
        <li><a href="services.php" class="<?= $currentPage === 'services.php' ? 'active' : '' ?>">Services</a></li>
        <li><a href="gallery.php" class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>">Gallery</a></li>
        <li><a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact</a></li>
      </ul>
      <a class="btn btn--small nav-cta" href="https://wa.me/917874579300" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
    </div>
  </nav>

  <div class="sticky-contact">
    <a href="tel:+917874579300" aria-label="Call now"><i class="fa-solid fa-phone"></i></a>
    <a href="https://wa.me/917874579300" target="_blank" rel="noopener" aria-label="WhatsApp chat"><i class="fa-brands fa-whatsapp"></i></a>
    <a href="https://maps.google.com/?q=Foreign+Market+Bandar+Chok+Diu+Ghoghola+Gujarat+362540" target="_blank" rel="noopener" aria-label="View location"><i class="fa-solid fa-location-dot"></i></a>
  </div>

  <div class="mobile-quick-contact">
    <a href="tel:+917874579300" aria-label="Call now"><i class="fa-solid fa-phone"></i></a>
    <a href="https://wa.me/917874579300" target="_blank" rel="noopener" aria-label="WhatsApp chat"><i class="fa-brands fa-whatsapp"></i></a>
    <a href="https://maps.google.com/?q=Foreign+Market+Bandar+Chok+Diu+Ghoghola+Gujarat+362540" target="_blank" rel="noopener" aria-label="View location"><i class="fa-solid fa-location-dot"></i></a>
  </div>
