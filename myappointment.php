<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../db.php");

if (!isset($_SESSION['user']) || $_SESSION['usertype'] !== 'p') {
    header("Location: login.php");   
    exit(); 
}


$p_id = $_SESSION['p_id'];
if (isset($_GET['cancel_ap_id'])) {
    $ap_id = $_GET['cancel_ap_id'];

$deletePayment = $conn->prepare("DELETE FROM payment WHERE ap_id = ?");
$deletePayment->bind_param("i", $ap_id);
$deletePayment->execute();

    $deleteQuery = $conn->prepare("DELETE FROM appointment WHERE ap_id = ? AND p_id = ?");
    $deleteQuery->bind_param("ii", $ap_id, $p_id);
    if ($deleteQuery->execute()) {
        echo "<div class='alert alert-success'>Appointment cancelled successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to cancel the appointment. Please try again.</div>";
    }
}


$query = $conn->prepare("SELECT a.ap_id, a.ap_date,a.ap_time, a.status, d.docid, d.docname, s.speciality 
                         FROM appointment a
                         JOIN doctor d ON a.docid = d.docid
                         JOIN specialities s ON d.s_id = s.s_id
                         WHERE a.p_id = ? 
                         ORDER BY a.ap_date DESC");
$query->bind_param("i", $p_id);
$query->execute();
$result = $query->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="container mt-4">
        <div>
            <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
                <strong>Today’s Date:</strong> <?= date('F j, Y') ?>
            </div>
        </div>
        <h5 class="mb-4" style='font-weight:bold;'>My Appointment History</h5>
        <h6>All Appointments(<?= $result->num_rows ?>)</h6>

        <?php
        if ($result->num_rows > 0) {       
            echo "<div class='row'>";  
            while ($row = $result->fetch_assoc()) {      
                $appointmentID = $row['ap_id'];
                $appointmentDate = date('F j, Y', strtotime($row['ap_date']));
                $appointmentTime = date('g:i A', strtotime($row['ap_time']));
                echo "
                <div class='col-md-12 mb-3'>
                    <div class='card'>
                        <div class='card-body'>   
                            <p class='card-text' style='font-size: 18px;'>
                            <strong> Appointment Number:</strong> $appointmentID
                            </p>            
                            <p class='card-text' style='font-size: 15px;'>
                            <strong><i class='fa-regular fa-calendar-check icon-badge'></i> Appointment Date:</strong> $appointmentDate
                            </p>
                            <p class='card-text' style='font-size: 15px;'>
                            <strong><i class='fa-solid fa-clock-rotate-left icon-badge'></i>Appointment Time:</strong> $appointmentTime 
                            </p>
                            <p class='card-text' style='font-size:15px;'><strong>Doctor:</strong> " . htmlspecialchars($row['docname']) . "</p>
                
                           
                            <p class='card-text' style='font-size:15px;'><strong>Status:</strong> " . htmlspecialchars($row['status']) . "</p>
                
                            <a href='?cancel_ap_id=" . $row['ap_id'] . "' class='btn cancel-btn'>Cancel Appointment</a>
                        </div>
                    </div>
                </div>
                ";
            }

            echo "</div>";
        } else {
            echo "<p>No appointments found.</p>";
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
