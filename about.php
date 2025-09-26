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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Quality Assurance Solutions</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- Custom CSS -->
  <style>
    :root {
      --primary: #00526d;
      --secondary: #2c3e50;
      --light: #f8f9fa;
      --dark: #343a40;
      --accent: #0683b1;
      
    }
    body {
      font-family: 'Playfair Display', serif;
      color: var(--dark);
      line-height: 1.8;
    }
   /* Navbar - Standardized */
.navbar {
  background: linear-gradient(90deg, #0059b1, #032343);
  min-height: 70px;
  padding-top: 10px;
  padding-bottom: 10px;
}
    .navbar-brand {
      font-weight: 700;
      font-size:1.7rem;
      color: #fff !important;
    }
    .nav-link {
      color: rgba(255, 255, 255, 0.9) !important;
      font-weight: 500;
      margin: 0 0.5rem;
      transition: color 0.3s ease;
    }
    .nav-link:hover,
    .nav-link.active {
      color: var(--accent) !important;
    }
    .dropdown-menu {
      border: none;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .dropdown-item:hover {
      background-color: rgba(93, 173, 226, 0.1);
    }
    /* Section title */
    .section-title {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      color: var(--secondary);
      position: relative;
      display: inline-block;
      margin-bottom: 2rem;
    }
    .section-title::after {
      content: '';
      position: absolute;
      width: 50px;
      height: 4px;
      background-color: var(--accent);
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
    }
    /* Mission & Vision */
    .bg-light-custom {
      background-color: rgba(248, 249, 250, 0.9);
    }
    .shadow-custom {
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    .rounded-custom {
      border-radius: 10px;
    }
    .mission-vision-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .mission-vision-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
    .icon-box {
      width: 60px;
      height: 60px;
      background-color: var(--accent);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      color: white;
      font-size: 1.7rem;
    }
    /* Footer */
    footer {
      background-color: var(--secondary);
      color: #fff;
      padding: 1.5rem 0;
      margin-top: 3rem;
    }
    footer p, footer small {
      margin: 0;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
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
          <li class="nav-item"><a class="nav-link active" href="about.php">About </a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- About Section -->
  <section class="py-5 bg-light mt-5">
    <div class="container py-5">
      <div class="text-center mb-5">
        <h1 class="section-title">About Us</h1>
        <p class="lead text-muted">
          Delivering precision and reliability through Quality Assurance.
        </p>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <p class="fs-5 mb-4">
            We are dedicated to ensuring that every product meets the highest standards of performance, safety, and reliability. Our team combines advanced inspection techniques with proven testing methods to detect issues, reduce risks, and deliver consistent results.
          </p>
          <p class="fs-5 mb-4">
            Quality is not just a requirement for us—it is a commitment to reliability, consistency, and trust.
          </p>
        </div>
      </div>
      <!-- Mission & Vision -->
      <div class="row mt-5 g-4 justify-content-center">
        <div class="col-lg-5 col-md-6">
          <div class="p-4 bg-light-custom rounded-custom shadow-custom h-100 mission-vision-card">
            <div class="icon-box">
              <i class="fas fa-bullseye"></i>
            </div>
            <h3 class="text-center mb-3" style="color: var(--primary);">Our Mission</h3>
            <p class="text-muted text-center">
              To deliver precise and reliable QA solutions that ensure every product meets the highest standards of safety, performance, and reliability. We strive to detect issues, reduce risks, and provide our clients with confidence in every solution.
            </p>
          </div>
        </div>
        <div class="col-lg-5 col-md-6">
          <div class="p-4 bg-light-custom rounded-custom shadow-custom h-100 mission-vision-card">
            <div class="icon-box">
              <i class="fas fa-eye"></i>
            </div>
            <h3 class="text-center mb-3" style="color: var(--primary);">Our Vision</h3>
            <p class="text-muted text-center">
              To be a trusted leader in QA excellence, recognized for innovation, integrity, and commitment to uncompromising quality that empowers industries.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="text-center">
    <div class="container">
      <p class="mb-1">&copy; 2025 Quality Assurance Solutions. All rights reserved.</p>
      <small>📍 PNE Electric Sdn Bhd, Johor Bahru, Malaysia</small>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>