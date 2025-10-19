<?php
session_start();  
include("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blooming Garden - Healthcare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/aboutus.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <header>
        <nav>
            <div class="bloom-logo">
                <img src="./images/clover.png" alt="Bloom Logo">
            </div>
          <h1 class="blooming-garden">BLOOMING<br>GARDEN</h1>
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
                    <!-- display login/register if not logged in -->
                    <a href="register.php"><button class="register">Register</button></a>
                    <a href="login.php"><button class="login">Login</button></a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    <h2 style="text-align: center;">ABOUT <span>US</span></h2>
    <section id="about" class="about">
        <div class="about-image">
            <img src="images/yay.png" alt="Medical Team">
        </div>
        <div class="about-content">
            <p style="color:rgb(0, 0, 0); font-size: 15px;">At Blooming Garden, we strive to revolutionize healthcare booking, making the process seamless, efficient, and stress-free. Our platform connects you with highly qualified doctors, experienced specialists, and top-tier healthcare services, ensuring that your medical needs are met with the utmost care and professionalism. <br><br>Whether you're seeking a routine check-up, expert consultations, or advanced treatments, we prioritize your well-being by providing accessible, reliable, and high-quality healthcare solutions tailored to your needs.</p>
        </div> 
    </section>
    <section class="why-choose">
  <h3><span>Why </span>Choose Us</h3>
  <div class="features">
    <div class="feature-card fade-in-up">
      <h4>Efficiency</h4>
      <p>Quick and easy appointment booking.</p>
    </div>
    <div class="feature-card fade-in-up" style="animation-delay: 0.1s;">
      <h4>Convenience</h4>
      <p>Access your records anytime, anywhere.</p>
    </div>
    <div class="feature-card fade-in-up" style="animation-delay: 0.2s;">
      <h4>Personalization</h4>
      <p>Healthcare tailored to your needs.</p>
    </div>
  </div>
</section>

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
    <script src="script.js"></script>
</body>
</html>
