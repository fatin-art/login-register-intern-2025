<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <!-- Bootstrap 5 CSS (Joomla templates often include this, but keep here if standalone) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-lg rounded-3">
        <div class="card-body">

        <div class="card-body text-center">
  <img src="https://i.postimg.cc/SQB5WQVf/PNE.png" alt="Logo" class="logo mb-3" style="max-width: 120px;">
 

  <form action="" method="post"></form>
          <h3 class="text-center text-primary mb-4">Login</h3>

          <?php
          $servername = "localhost";
          $db_username = "root";
          $db_password = "";
          $database = "login_signup_tut";

          $conn = new mysqli($servername, $db_username, $db_password, $database);
          if ($conn->connect_error) {
              die("<div class='alert alert-danger'>Database connection failed: " . $conn->connect_error . "</div>");
          }

          // check if redirected from signup
          if (isset($_GET['username'])) {
              echo "<div class='alert alert-success'>Signup successful. Please login with: <b>" . htmlspecialchars($_GET['username']) . "</b></div>";
          }

          // if form submitted
          if ($_SERVER["REQUEST_METHOD"] == "POST") {
              $email = $_POST['email'];
              $password = $_POST['password'];

              $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
              $result = $conn->query($sql);

              if ($result->num_rows > 0) {
                  session_start();
                  $row = $result->fetch_assoc();
                  $_SESSION['email'] = $row['email'];
                  $_SESSION['name']  = $row['name'];
                  header("Location: index.php");
                  exit();
              } else {
                  echo "<div class='alert alert-danger'>Invalid email or password!</div>";
              }
          }
          $conn->close();
          ?>

          <form action="" method="post">
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="********" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
          </form>

          <div class="text-center mt-3">
            <a href="signup.php" class="text-decoration-none">Don’t have an account? Signup</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS (optional, for some interactive components) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
