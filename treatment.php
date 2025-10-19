<?php
session_start();  
include("db.php");

$treatments = $conn->query("SELECT * FROM treatment");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blooming Garden - Healthcare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <link rel="stylesheet" href="css/finddoc.css">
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

    <div class="container my-5">
           <h5 class="text-center mb-5">Treatments Our Clinic offers</h5>
           <p class="text-center mb-5">Browse through our list of treatments</p>
                <div class="row g-4">
                <?php while ($treat= $treatments->fetch_assoc()): 
                $treament_photo = $treat['t_photo']? "../uploads/{$treat['t_photo']}" : "assets/default-treatment.png";  
                $treatment_name = $treat['t_name'] ?? 'Unknown Treatment';    
                $treatment_description = $treat['t_description'] ?? 'Treatment';   
            ?>
        <div class="col-md-4">
            <div class="treatment-card shadow-sm">
               <div class="treatment-img-container">
               <img src="uploads/<?= htmlspecialchars($treament_photo) ?>" alt="<?= htmlspecialchars($treatment_name) ?>">
               </div><br>
              <div class="card-body text-center">
                  <h6 class="card-title fw-bold" style="margin-bottom: 10px;"><?= htmlspecialchars($treat['t_name']) ?></h6>
                  <p class="text-muted" style="font-size: 14px; margin-top: 0;text-align:justify; padding: 0 10px;" ><?= htmlspecialchars($treat['t_description'] ?? 'treatment') ?></p>
               </div>
            </div>
                </a>
        </div>
        <?php endwhile;?>
  </div>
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

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>