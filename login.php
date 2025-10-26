<?php
session_start();
include 'db.php';

$message = ''; // To display login status

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();
  $stmt->bind_result($id, $username, $hashed_password);

  if ($stmt->num_rows > 0) {
    $stmt->fetch();
    if (password_verify($password, $hashed_password)) {
      $_SESSION['user_id'] = $id;
      $_SESSION['username'] = $username;
      $message = "Login successful! Redirecting...";
      header("refresh:2;url=index.html"); // Redirect to homepage after 2 seconds
    } else {
      $message = "Incorrect password.";
    }
  } else {
    $message = "Email not found.";
  }
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kebab Master - Login</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="login-container">
    <!-- Logo -->
    <div class="logo">
      <img src="Images/kebabmasterlogo.png" alt="Kebab Master Logo">
    </div>

    <h1 class="title">Welcome Back</h1>
    <p class="subtitle">Sign in to continue</p>

    <!-- Status message -->
    <?php if ($message != ''): ?>
      <p style="color:red; text-align:center;"><?php echo $message; ?></p>
    <?php endif; ?>

    <!-- Login Form -->
    <form action="login.php" method="POST" class="login-form">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="Enter your email" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Enter your password" required>

      <div class="forgot-password">
        <a href="#">Forgot Password?</a>
      </div>

      <button type="submit" class="btn">Log In</button>
    </form>

    <p class="signup">
      Don’t have an account?
      <a href="signup.php">Create Account</a>
    </p>
  </div>
</body>
</html>
