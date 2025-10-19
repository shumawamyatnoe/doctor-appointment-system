<?php
session_start();

if (isset($_GET['ap_id']) && (int)$_GET['ap_id'] > 0) {
    $ap_id = (int)$_GET['ap_id'];
    $_SESSION['ap_id'] = $ap_id; 
} else if (isset($_SESSION['ap_id']) && $_SESSION['ap_id'] > 0) {
    $ap_id = $_SESSION['ap_id'];
} else {
     
    die('No appointment ID specified.');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Successful</title>
   <meta http-equiv="refresh" content="5;url=payment.php?ap_id=<?= $ap_id ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .success-card {
            max-width: 500px;
            margin: 100px auto;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 16px;
        }
        .success-icon {
            font-size: 60px;
            color:rgb(23, 51, 23);
        }
        .profile-btn{
            background-color:#a0c8ee;
            color:white;
        }
        .profile-btn:hover{
            background-color:#a0c8ee;
            color:white;
        }
    </style>
</head>
<body>

    <div class="card success-card text-center">
        <div class="card-body p-5">
            <div class="success-icon mb-3">✅</div>
            <h3 class="card-title mb-3" style="font-weight:bold;">Appointment Booked Successfully!</h3>
            <p>You’ll be redirected to payment shortly.</p>
   <a href="payment.php?ap_id=<?= $ap_id ?>" class="btn profile-btn mt-4">Go to Payment Now</a>

        </div>
    </div>

</body>
</html>
