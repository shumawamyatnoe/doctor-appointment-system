<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $subject = $conn->real_escape_string($_POST['subject'] ?? '');
    $message = $conn->real_escape_string($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $sql = "INSERT INTO contact_info (name, email, subject, message)
                VALUES ('$name', '$email', '$subject', '$message')";

        if ($conn->query($sql) === TRUE) {
            $feedback = "✅ Message submitted successfully!";
        } else {
            $feedback = "❌ Error: " . $conn->error;
        }
    } else {
        $feedback = "⚠️ Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Contact Us</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/contactus.css">
</head>
<body>
  <header>
        <nav>
            <div class="bloom-logo">
                <img src="images/clover.png" alt="Bloom Logo">
            </div>
            <h1 class="blooming-garden">BLOOMING <br> GARDEN</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="aboutus.php">About Us</a></li>
                <li><a href="finddoc.php">Find Doctor</a></li>
                <li><a href="treatment.php">Treatments</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
            </ul>
            <div class="nav-buttons">
                <?php if (isset($_SESSION['user'])): ?>
                    <div class="profile-icon">
                        <?php 
                            $username = $_SESSION['user']; 
                            echo strtoupper(substr($username, 0, 1));  
                        ?>
                        <div class="profile-dropdown">
                            <a href="patient/profile.php">My Profile</a>
                            <a href="logout.php">Log Out</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="register.php"><button class="register">Register</button></a>
                    <a href="login.php"><button class="login">Login</button></a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
  <div class="contact-container">
    <div class="contact-form-section">
      <div class="form-card">
        <h2>Contact Us</h2>
        <p>We're happy to hear from you. Send us your message below.</p>

        <?php if (!empty($feedback)) echo "<p style='color:green;'>$feedback</p>"; ?>

        <form method="post" action="">
          <label for="name">Full Name:</label>
          <input type="text" name="name" id="name" required />

          <label for="email">Email Address:</label>
          <input type="email" name="email" id="email" required />

          <label for="subject">Subject:</label>
          <input type="text" name="subject" id="subject" />

          <label for="message">Your Message:</label>
          <textarea name="message" id="message" rows="5" required></textarea>

          <button type="submit" class="submit-button">Send Message</button>
        </form>
      </div>
    </div>
    <div class="contact-image-section"></div>
  </div>
  <footer>
  <div class="footer-content">
    <div class="footer-info">
      <h6><strong>BLOOMING GARDEN</strong></h6>
      <p>500 Berry Freeway Street, CA 94108</p>
      <p>Email: info@bloominggarden.com</p>
      <p>Tel: 123-456-7890</p>
    </div>

    <div class="contact-form">
      <h4><strong>Opening Hours</strong></h4>
      <p>Mon-Fri: 7am - 7pm</p>
      <p>Sat: 8am - 10pm | Sun: Closed</p>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 Blooming Garden. All rights reserved.</p>
  </div>
</footer>
</body>
</html>
