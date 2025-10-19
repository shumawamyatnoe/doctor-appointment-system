<?php
session_start();  
include("db.php");

$selected_speciality = $_GET['speciality'] ?? '';
$specialities = $conn->query("SELECT * FROM specialities");
$sql = "SELECT d.*, s.speciality FROM doctor d 
        LEFT JOIN specialities s ON d.s_id = s.s_id";


if (!empty($selected_speciality)) {
    $sql .= " WHERE s.s_id = " . intval($selected_speciality);
}
$doctors = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blooming Garden - Healthcare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="css/finddoc.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
</head>
<body>
    <header>
        <nav>
            <div class="bloom-logo">
                <img src="images/clover.png" alt="aaaaa">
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
           <h5 class="text-center mb-5">Our Top Doctors</h5>
           <p class="text-center mb-5">Browse through our list of trusted doctors</p>
           <div class="container mt-5 mb-4">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <form method="GET" class="d-flex justify-content-center align-items-center gap-3">
                <label for="speciality" class="form-label fw-semibold mb-0">Filter by specialization:</label>
                <select name="speciality" id="speciality" onchange="this.form.submit()" class="form-select w-auto">
                    <option value="">All Specialization</option>
                    <?php while ($spec = $specialities->fetch_assoc()): ?>
                        <option value="<?= $spec['s_id'] ?>" <?= ($selected_speciality == $spec['s_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($spec['speciality']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </form>
        </div>
    </div>
</div>
                <div class="row g-4">
                <?php while ($doc = $doctors->fetch_assoc()): 
                $photo = $doc['photo'] ?? 'default-doctor.jpg';   
                $docname = $doc['docname'] ?? 'Unknown Doctor';    
                $speciality = $doc['speciality'] ?? 'Speciality';   
            ?>
        <div class="col-md-3">
        <a href="docdetails.php?docid=<?php echo $doc['docid'];?>" class="card-link">
            <div class="doctor-card shadow-sm">
               <div class="doctor-img-container">
               <img src="uploads/<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($docname) ?>">
               </div><br>
              <div class="card-body text-center">
                  <div class="available-text">
                     <span class="available-dot"></span> Available
                   </div>
                  <h6 class="card-title fw-bold"><?= htmlspecialchars($doc['docname']) ?></h6>
                  <p class="text-muted" style="font-size: 14px; " ><?= htmlspecialchars($doc['speciality'] ?? 'Speciality not available') ?></p>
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