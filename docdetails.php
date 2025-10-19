<?php
session_start();   
include("db.php");

if (isset($_GET['docid'])) {
    $docid = intval($_GET['docid']);
} else {
    echo "Doctor not found.";
    exit;
}


$doctorQuery = "SELECT d.*, s.speciality FROM doctor d LEFT JOIN specialities s ON d.s_id = s.s_id WHERE d.docid = $docid";
$doctorResult = $conn->query($doctorQuery);

if ($doctorResult && $doctorResult->num_rows > 0) {
    $doctor = $doctorResult->fetch_assoc();
} else {
    echo "Doctor not found.";
    exit;
}


$slotsQuery = "SELECT slot_id, slot_date, slot_time FROM doctor_availability WHERE docid = $docid AND status = 'available' ORDER BY slot_date, slot_time";
$slotsResult = $conn->query($slotsQuery);

$groupedSlots = [];
if ($slotsResult && $slotsResult->num_rows > 0) {
    while ($slot = $slotsResult->fetch_assoc()) {
        $groupedSlots[$slot['slot_date']][] = $slot;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['slot_id'])) {
    if (!isset($_SESSION['p_id'])) {
       
        echo "Please log in to book an appointment.";
        exit;
    } else {
        
        $patient_id = $_SESSION['u_id'];
        $slot_id = intval($_POST['slot_id']);
        $selected_date = $_POST['selected_date'];   
        $selected_time = $_POST['selected_time'];  

        
        $checkAvailabilityQuery = "
            SELECT * FROM doctor_availability 
            WHERE docid = $docid 
            AND slot_date = '$selected_date' 
            AND slot_time = '$selected_time' 
            AND status = 'available'
        ";
        $result = $conn->query($checkAvailabilityQuery);

        if ($result->num_rows > 0) {
            
            $insert = "
                INSERT INTO appointment (p_id, docid, slot_id, status, ap_date, ap_time)
                VALUES ($patient_id, $docid, $slot_id, 'pending', '$selected_date', '$selected_time')
            ";
            if ($conn->query($insert)) {
                $ap_id = $conn->insert_id; 
                $conn->query("UPDATE doctor_availability SET status = 'booked' WHERE slot_id = $slot_id");
                unset($_SESSION['selected_slot']); 
               header("Location: appointmentsuccess.php?ap_id=$ap_id");
            exit;

            } else {
                echo "Failed to book appointment.";
            }
        } else {
            echo "The selected slot is not available.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blooming Garden - Healthcare</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="css/docdetails.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .time-slot.selected {
            background-color: rgb(161, 200, 238);
            color: white;
        }
    </style>
</head>
<body>
<header>
    <nav>
        <div class="bloom-logo">
            <img src="./images/clover.png" alt="Bloom Logo">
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
<div class="container">
    <div class="doctor-header">
        <div class="doctor-photo">
            <img src="uploads/<?php echo htmlspecialchars($doctor['photo']); ?>" alt="Doctor Photo">
        </div>
        <div class="doctor-info">
            <h2><?php echo htmlspecialchars($doctor['docname']); ?></h2>
            <p><?php echo htmlspecialchars($doctor['speciality'] ?? 'Speciality not available'); ?></p>
            <p><?php echo htmlspecialchars($doctor['degree'] ?? 'Degree not available'); ?></p>
            <p><strong>About </strong><i class="fa-solid fa-circle-exclamation"></i><br><br><?php echo htmlspecialchars($doctor['description'] ?? 'Description not available'); ?></p>
            <p style="margin-top: 15px;"><strong>Appointment fee:</strong> $<?php echo $doctor['appointment_fee']; ?></p>
        </div>
    </div>
    <div class="slots-section">
        <h3>Booking slots</h3>

        <div class="dates-row" id="datesRow">
            <?php 
            $dateIndex = 0;
            foreach ($groupedSlots as $date => $slots): 
                $dateObj = new DateTime($date);
            ?>
                <div class="date-circle <?php echo $dateIndex === 0 ? 'active' : ''; ?>" data-date="<?php echo $date; ?>">
                    <div><?php echo strtoupper($dateObj->format('D')); ?></div>
                    <div><?php echo $dateObj->format('j'); ?></div>
                </div>
            <?php 
            $dateIndex++;
            endforeach; 
            ?>
        </div>

        <?php foreach ($groupedSlots as $date => $slots): ?>
            <div class="times-row time-group" data-date="<?php echo $date; ?>" style="<?php echo $date === array_key_first($groupedSlots) ? '' : 'display:none'; ?>">
                <?php foreach ($slots as $slot): ?>
                    <button 
                        class="time-slot <?php echo (isset($_SESSION['selected_slot']) && $_SESSION['selected_slot'] == $slot['slot_id']) ? 'selected' : ''; ?>" 
                        data-slot-id="<?php echo $slot['slot_id']; ?>"
                        data-time="<?php echo $slot['slot_time']; ?>"
                        data-date="<?php echo $slot['slot_date']; ?>">
                        <?php echo htmlspecialchars($slot['slot_time']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <form method="POST" id="bookingForm">
            <input type="hidden" name="slot_id" id="slot_id" value="">
            <input type="hidden" name="selected_date" id="selected_date" value="">
            <input type="hidden" name="selected_time" id="selected_time" value="">
            <button type="submit" class="book-btn">
                <?php echo isset($_SESSION['p_id']) ? "Book Appointment" : "Book Appointment"; ?>
            </button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.time-slot').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.time-slot').forEach(btn => btn.classList.remove('selected'));
        button.classList.add('selected');

        document.getElementById('slot_id').value = button.getAttribute('data-slot-id');
        document.getElementById('selected_date').value = button.getAttribute('data-date');
        document.getElementById('selected_time').value = button.getAttribute('data-time');
    });
});


window.addEventListener('DOMContentLoaded', () => {
    const selectedBtn = document.querySelector('.time-slot.selected');
    if (selectedBtn) {
        document.getElementById('slot_id').value = selectedBtn.getAttribute('data-slot-id');
        document.getElementById('selected_date').value = selectedBtn.getAttribute('data-date');
        document.getElementById('selected_time').value = selectedBtn.getAttribute('data-time');
    }
});

const isLoggedIn = <?php echo isset($_SESSION['p_id']) ? 'true' : 'false'; ?>;

    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        const slotId = document.getElementById('slot_id').value;

        if (slotId === '') {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'No Slot Selected',
                text: 'Please select a time slot before booking!',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        if (!isLoggedIn) {
            e.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Login Required',
                text: 'You need to log in to book an appointment!',
                confirmButtonText: 'Okay',
                confirmButtonColor: '#3085d6'
            });
        }
    });
document.querySelectorAll('.date-circle').forEach(dateCircle => {
    dateCircle.addEventListener('click', () => {
         
        document.querySelectorAll('.date-circle').forEach(dc => dc.classList.remove('active'));
        dateCircle.classList.add('active');
        const selectedDate = dateCircle.getAttribute('data-date');
        document.querySelectorAll('.time-group').forEach(group => {
            group.style.display = 'none';
        });
        
        const activeGroup = document.querySelector(`.time-group[data-date="${selectedDate}"]`);
        if (activeGroup) {
            activeGroup.style.display = '';
        }
    });
});
</script>

<footer>
    <div class="footer-info">
        <h3>BLOOMING GARDEN</h3>
        <p>500 Berry Freeway Street, CA 94108</p>
        <p>Email: info@bloominggarden.com</p>
        <p>Tel: 123-456-7890</p>
        <h4>Opening Hours</h4>
        <p>Mon-Fri: 7am - 7pm</p>
        <p>Sat: 8am - 10pm | Sun: Closed</p>
    </div>
    <div class="contact-form">
        <h3>Contact Us</h3>
        <form>
            <input type="text" placeholder="First Name" required>
            <input type="text" placeholder="Last Name" required>
            <input type="email" placeholder="Email" required>
            <textarea placeholder="Type your message here" required></textarea>
            <button type="submit">Submit</button>
        </form>
    </div>
</footer>
</body>
</html>
