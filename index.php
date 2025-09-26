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
  <title>QA Services Website</title>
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
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Services</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="http://192.168.0.30/QA_OQA/">OQA</a></li>
              <li><a class="dropdown-item" href="http://192.168.0.30/QA_COC/">COC</a></li>
          
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero d-flex">
    <div class="hero-content text-white">
      <h1>Quality Assurance You Can Trust</h1>
      <p>Ensuring reliability, compliance and customer satisfaction.</p>
      <a href="#services" class="btn btn-explore btn-lg mt-3 shadow">Explore Services</a>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="services py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-5">Our Services</h2>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="card p-4 shadow-sm h-100">
            <h5 class="card-title">Manual Testing</h5>
            <p class="card-text">Comprehensive manual testing to ensure requirements are met.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card p-4 shadow-sm h-100">
            <h5 class="card-title">Automation</h5>
            <p class="card-text">Robust automation frameworks to speed up testing and reduce errors.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card p-4 shadow-sm h-100">
            <h5 class="card-title">Performance Testing</h5>
            <p class="card-text">Load, stress and scalability testing for reliable systems.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card p-4 shadow-sm h-100">
            <h5 class="card-title">Compliance Audits</h5>
            <p class="card-text">Checking products against industry standards and regulations.</p>
          </div>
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
