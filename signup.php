<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup</title>
  <!-- Load Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-lg rounded-3">
        <div class="card-body">

        <div class="card-body text-center">
          <img src="https://i.postimg.cc/SQB5WQVf/PNE.png" alt="Logo" class="logo mb-3" style="max-width: 120px;">
          <h3 class="text-center text-primary mb-4">Signup</h3>

          <form action="" method="post">
            
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="John Joe " required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="********" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Signup</button>
          </form>

          <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none">Already have an account? Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php
$servername = "localhost";
$db_username = "root";
$db_password = "";
$database = "login_signup_tut";

// connect to database
$conn = new mysqli($servername, $db_username, $db_password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];  
    $name = $_POST['name'];

    // check if user exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        // insert new user
        $sql_insert = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        if ($conn->query($sql_insert) === TRUE) {
            $redirect_username = urlencode($email);
            header("Location: login.php?username=$redirect_username");
            exit();
        } else {
            echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning mt-3'>User already exists!</div>";
    }
}
$conn->close();
?>
</body>
</html>
