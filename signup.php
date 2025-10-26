<?php
include 'db.php'; // Make sure this connects to kebab_master

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['name']); // matches your HTML input
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    
    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $message = "Email is already registered!";
    } else {
        // Insert new user
        $stmt_insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("sss", $username, $email, $hashed_password);
        if ($stmt_insert->execute()) {
            $message = "Account created successfully! <a href='login.php'></a>";
        } else {
            $message = "Error: " . $conn->error;
        }
        $stmt_insert->close();
    }
    
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kebab Master - Sign Up</title>
  <link rel="stylesheet" href="signup.css">
</head>
<body>
  <div class="signup-container">
    <!-- Logo -->
    <div class="logo">
      <img src="Images/kebabmasterlogo.png" alt="Kebab Master Logo">
    </div>

    <h1 class="title">Create Account</h1>
    <p class="subtitle">Join Kebab Master today</p>

    <!-- Status message -->
    <?php if (!empty($message)): ?>
      <p style="color:red; text-align:center;"><?php echo $message; ?></p>
    <?php endif; ?>

    <!-- Sign Up Form -->
    <form action="signup.php" method="POST" class="signup-form">
      <!-- Full Name -->
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" placeholder="Enter your name" required>

      <!-- Email -->
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="Enter your email" required>

      <!-- Password -->
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Create a password" required>

      <!-- Sign Up -->
      <button type="submit" class="btn">Sign Up</button>
    </form>

    <!-- Back to login -->
    <p class="login-link">
      Already have an account?
      <a href="login.php">Log In</a>
    </p>
  </div>
</body>
</html>
