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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
        <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <header >
        <nav>
            <div class="bloom-logo">
                <img src="./images/clover.png" alt="Bloom Logo">
            </div>
            <h1 class="blooming-garden">BLOOMING <br> GARDEN</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="aboutus.php">About Us </a></li>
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
                  <div class="nav-right">
                    <a href="register.php"><button class="register">Register</button></a>
                    <a href="login.php"><button class="login">Login</button></a>
                  </div>
                <?php endif; ?>
            </div>
        </nav>
    </header>
<div class="wrapper">
    <section class="hero">
        <div class="hero-content">
            <h1>YOUR JOURNEY TO WELLNESS <br>BEGINS HERE</h1>
            <p class="description">Discover a network of experienced doctors dedicated to your health.</p>
          
          <a href="register.php"><button class="appointment-btn">Book Appointment <i class="fa-solid fa-arrow-right"></i></button></a>
        </div>
        <div class="hero-image">
            <img src="images/ llogo.png" alt="Doctors">
        </div>
    </section>

    <!-- about us section -->
    <section id="about" class="about">
        <div class="about-image">
            <img src="images/yay.png" alt="Medical staff">
        </div>
        <div class="about-content">
            <h2>About Us</h2>
            <p style="color:rgb(0, 0, 0); font-size: 15px; text-align: justify;">At Blooming Garden, we strive to revolutionize healthcare booking, making the process seamless, efficient, and stress-free. Our platform connects you with highly qualified doctors, experienced specialists, and top-tier healthcare services, ensuring that your medical needs are met with the utmost care and professionalism. <br><br>Whether you're seeking a routine check-up, expert consultations, or advanced treatments, we prioritize your well-being by providing accessible, reliable, and high-quality healthcare solutions tailored to your needs.</p>
            <a href="aboutus.php"><button class="read-more">Read More</button></a>
        </div>
        
    </section>

    <!-- doctor -->
    <section id="find-doctor" class="find-doctor py-5">
  <div class="container">
    <h2 style="text-align: center; color:#4773b1; padding-bottom:10px;" class="mb-3">Check out our doctors</h2>
    <div class="doctor-grid">
      <?php
        $previewDoctors = $conn->query("SELECT * FROM doctor LIMIT 6");
        while ($doc = $previewDoctors->fetch_assoc()):
          $photo = $doc['photo'] ?? 'default-doctor.jpg';   
          $docname = $doc['docname'] ?? 'Unknown Doctor';    
          $speciality = $doc['speciality'] ?? 'Speciality';
      ?>
      <a href="docdetails.php?docid=<?= $doc['docid'] ?>" class="doctor-card">
        <div class="doctor-img-container">
          <img src="uploads/<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($docname) ?>" />
        </div>
        <div class="card-body">
          <div class="available-text">
            <span class="available-dot"></span> Available
          </div>
          <h6 class="card-title"><?= htmlspecialchars($docname) ?></h6>
          <p class="card-speciality"><?= htmlspecialchars($speciality) ?></p>
        </div>
      </a>
      <?php endwhile; ?>
    </div>
    <div class="button-container">
      <a href="finddoc.php"><button class="find-doctor-btn">See More</button></a>
    </div>
  </div>
</section>

   <section class="services">
  <div class="service-card">
    <div class="service-content">
      <h2>Book Appointment<br>With 100+ Trusted Doctors</h2>
      <a href="register.php">
        <button class="book-now">Create account</button>
      </a>
    </div>
    <div class="doctor-image">
      <img src="uploads/684019ce22338_appointment_img.png" alt="Doctor Image">
    </div>
  </div>
</section>
    <!-- treatments -->
    <section id="treatments" class="treatments">
        <div class="treatment-images">
            <img src="images/lin.jpeg" alt="Facial Therapy">
            <img src="images/imgg.png" alt="Massage Therapy">
        </div>
         <a href="treatment.php" style="text-decoration: none;"><button class="see-treatments">See All Treatments 
            <i class="fa-solid fa-arrow-right"></i></button></a>
    </section>
 <!-- review -->
    <section id="reviews" class="reviews-section">
  <div class="container">
    <h2 class="section-title">What Our Patients Say</h2>
    <div class="review-header">
      <button id="writeReviewBtn" class="write-review-btn">Write a Review</button>
    </div>

    <!-- Review Submission Form -->
    <div id="reviewFormOverlay" class="hidden">
      <form id="reviewForm" class="review-card" method="POST" action="submit_review.php">
        <div class="form-group">
          <label for="rating">Your Rating:</label>
          <div class="star-rating" style="display: inline-block; margin-left: 10px;">
            <input type="radio" name="rating" id="star5" value="5" required><label for="star5">&#9733;</label>
            <input type="radio" name="rating" id="star4" value="4"><label for="star4">&#9733;</label>
            <input type="radio" name="rating" id="star3" value="3"><label for="star3">&#9733;</label>
            <input type="radio" name="rating" id="star2" value="2"><label for="star2">&#9733;</label>
            <input type="radio" name="rating" id="star1" value="1"><label for="star1">&#9733;</label>
          </div>
        </div>

        <div class="form-group">
          <label for="reviewerName">Your Name:</label>
          <input type="text" id="reviewerName" name="reviewer_name" placeholder="Enter your name" required>
        </div>

        <div class="form-group">
          <label for="reviewText">Your Review:</label>
          <textarea id="reviewText" name="review_text" rows="4" placeholder="Write your review here..." required></textarea>
        </div>

        <div class="form-group" style="margin-top: 15px;">
          <button type="submit" class="btn submit-review-btn">Submit Review</button>
          <button type="button" class="btn cancel-review-btn" onclick="toggleReviewForm()">Cancel</button>
        </div>
      </form>
    </div>


<!-- reveiws -->
<div class="reviews-grid">
  <?php
    $query = "SELECT name, review_text, stars FROM feedback ORDER BY feedback_id DESC";
    $result = $conn->query($query);
    $reviews = [];
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
  ?>

  <?php foreach ($reviews as $index => $row):
    $hiddenClass = $index >= 3 ? 'hidden-review' : '';
  ?>
    <div class="review-card <?= $hiddenClass ?>">
      <div class="review-person">
        <img src="images/user.png" alt="User Photo" class="review-avatar">
        <div>
          <p class="person-name"><?= htmlspecialchars($row['name']) ?></p>
          <p class="text-warning mb-0">
            <?php for ($i = 0; $i < $row['stars']; $i++): ?>
              <i class="fa-solid fa-star"></i>
            <?php endfor; ?>
            <?php for ($i = $row['stars']; $i < 5; $i++): ?>
              <i class="fa-regular fa-star"></i>
            <?php endfor; ?>
          </p>
        </div>
      </div>
      <p class="review-text">"<?= htmlspecialchars($row['review_text']) ?>"</p>
    </div>
  <?php endforeach; ?>
</div>

<?php if (count($reviews) > 3): ?>
  <div class="text-center mt-4">
    <button class="btn btn-outline-primary" id="showMoreBtn">Load More</button>
  </div>
<?php endif; ?>
</section>
</div>
   <footer>
  <div class="footer-content">
    <div class="footer-info">
      <h3>BLOOMING GARDEN</h3>
      <p>500 Berry Freeway Street, CA 94108</p>
      <p>Email: info@bloominggarden.com</p>
      <p>Tel: 123-456-7890</p>
    </div>

    <div class="contact-form">
      <h4>Opening Hours</h4>
      <p>Mon-Fri: 7am - 7pm</p>
      <p>Sat: 8am - 10pm | Sun: Closed</p>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 Blooming Garden. All rights reserved.</p>
  </div>
</footer>


    <style>
  .hidden-review {
    display: none;
  }
</style>

<script>
  const showMoreBtn = document.getElementById('showMoreBtn');
  if (showMoreBtn) {
    showMoreBtn.addEventListener('click', () => {
      document.querySelectorAll('.hidden-review').forEach(el => {
        el.classList.remove('hidden-review');
      });
      showMoreBtn.style.display = 'none';
    });
  }
  const writeReviewBtn = document.getElementById('writeReviewBtn');
  const reviewFormOverlay = document.getElementById('reviewFormOverlay');

  function toggleReviewForm() {
    if (reviewFormOverlay.classList.contains('hidden')) {
      reviewFormOverlay.classList.remove('hidden');
      writeReviewBtn.style.display = 'none';
    } else {
      reviewFormOverlay.classList.add('hidden');
      writeReviewBtn.style.display = 'inline-block';
    }
  }

  writeReviewBtn.addEventListener('click', toggleReviewForm);
</script>


</body>
</html>
