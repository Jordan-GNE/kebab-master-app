<?php
include 'db.php'; // Connect to kebab_master database

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $feedback_text = $conn->real_escape_string($_POST['message']);
    $rating = (int)$_POST['rating'];
    
    $stmt = $conn->prepare("INSERT INTO feedback (name, email, message, rating) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $email, $feedback_text, $rating);
    
    if ($stmt->execute()) {
        $message = "Thank you for your feedback!";
    } else {
        $message = "Error: " . $conn->error;
    }
    
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Kebab Master - Feedback</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
</head>
<body class="sub_page">

  <div class="hero_area">
    <!-- header section -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="index.html">
            <img src="images/whitelogo.png" alt="Kebab Master Logo" class="header-logo">
          </a>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto">
              <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="menu.html">Menu</a></li>
              <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
              <li class="nav-item active"><a class="nav-link" href="feedback.php">Feedback / Location</a></li>
            </ul>
          </div>
        </nav>
      </div>
    </header>
  </div>

  <!-- feedback section -->
  <section class="book_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>Rate your visit</h2>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form_container">
            <!-- Status message -->
            <?php if (!empty($message)): ?>
              <p style="color:green; text-align:center;"><?php echo $message; ?></p>
            <?php endif; ?>

            <form action="feedback.php" method="POST">
              <div>
                <input type="text" class="form-control" name="name" placeholder="Your Name" required />
              </div>
              <div>
                <input type="email" class="form-control" name="email" placeholder="Your Email" required />
              </div>
              <div>
                <textarea class="form-control" name="message" placeholder="Your Message" required></textarea>
              </div>
              <div>
                <select class="form-control nice-select wide" name="rating" required>
                  <option value="" disabled selected>Rate 1-10</option>
                  <?php for ($i=1; $i<=10; $i++): ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                  <?php endfor; ?>
                </select>
              </div>
              <div class="btn_box">
                <button type="submit">Submit</button>
              </div>
            </form>
          </div>
        </div>

        <div class="col-md-6">
          <div class="map_container">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3744.0067429225783!2d57.4667561739378!3d-20.217040847308525!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x217c5bf9e9ad15a7%3A0x27798db59326f5b!2sKebab%20Master!5e0!3m2!1sen!2smu!4v1759856833128!5m2!1sen!2smu" 
              width="100%" 
              height="450" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- footer section -->
  <footer class="footer_section">
    <div class="container">
      <div class="row">
        <div class="col-md-4 footer-col">
          <div class="footer_contact">
            <h4>Contact Us</h4>
            <div class="contact_link_box">
              <a href=""><i class="fa fa-map-marker"></i> 28, Royal Road, Beau-Bassin</a>
              <a href=""><i class="fa fa-phone"></i> Call +230 5731 3073</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <div class="footer_detail">
            <a href="" class="footer-logo">Kebab Master</a>
            <p>Not just fast food, every kebab, burger, wrap, and fry is made to satisfy cravings and bring people together over great taste.</p>
            <div class="footer_social">
              <a href=""><i class="fa fa-facebook"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <h4>Opening Hours</h4>
          <p>Monday - Saturday</p>
          <p>11.00 Am - 21.00 Pm</p>
          <p>Sunday - Closed</p>
        </div>
      </div>
      <div class="footer-info">
        <p>&copy; <span id="displayYear"></span> All Rights Reserved By <a href="https://html.design/">Kebab Master</a></p>
      </div>
    </div>
  </footer>

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <script src="js/custom.js"></script>

</body>
</html>
