<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - QA Services</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto:wght@300;400;500&family=Georgia&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">QUALITY ASSURANCE</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Services</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="index.php#services">Manual Testing</a></li>
              <li><a class="dropdown-item" href="index.php#services">Automation</a></li>
              <li><a class="dropdown-item" href="index.php#services">Performance Testing</a></li>
              <li><a class="dropdown-item" href="index.php#services">Compliance Audits</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="about.php">About </a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contact Section -->
  <section class="contact-section py-5 mt-5">
    <div class="container">
      <h1 class="section-title text-center">Contact Us</h1>
      <div class="contact-content">
        <div class="contact-image">
          <img src="https://i.postimg.cc/8cCMtsvR/pne-name.jpg" alt="Contact Us">
        </div>
      </div>
      <div class="contact-info mt-4">
        <div class="info-box">
          <i class="fas fa-map-marker-alt"></i>
          <h3>Address</h3>
          <p>NO 23 Jalan Firma 1, Kawasan Perindustrian Tebrau 1, 81100 Johor Baharu, Johor, Malaysia.</p>
        </div>
        <div class="info-box">
          <i class="fas fa-phone-alt"></i>
          <h3>Phone</h3>
          <p><a href="tel:+6073544999">+607-354 4999 (6 lines)</a></p>
        </div>
        <div class="info-box">
          <i class="fas fa-envelope"></i>
          <h3>Email</h3>
          <p><a href="mailto:info@yourbrand.com">info@yourbrand.com</a></p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="text-center">
    <p class="mb-1">&copy; 2025 Quality Assurance Solutions. All rights reserved.</p>
    <small>📍 PNE Electric Sdn Bhd, Johor Bahru, Malaysia</small>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
