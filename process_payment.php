<?php
session_start();
include("db.php");
$screenshotName = null;
if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] == 0) {
    $uploadDir = "uploads/";
    $screenshotName = uniqid() . "_" . basename($_FILES["screenshot"]["name"]);
    $targetPath = $uploadDir . $screenshotName;

    if (!move_uploaded_file($_FILES["screenshot"]["tmp_name"], $targetPath)) {
        $screenshotName = null;  
    }
}
$ap_id = isset($_POST['ap_id']) ? (int)$_POST['ap_id'] : 0;
$p_id = isset($_POST['p_id']) ? (int)$_POST['p_id'] : 0;
$amount = isset($_POST['amount']) ? (float)$_POST['amount'] : 0;
$payment_method = trim($_POST['payment_method'] ?? '');


$stmt = $conn->prepare("SELECT pm_type_id FROM payment_type WHERE type_name = ?");
$stmt->bind_param("s", $payment_method);
$stmt->execute();
$typeResult = $stmt->get_result();
$pm_type_id = $typeResult->fetch_assoc()['pm_type_id'] ?? null;


if ($pm_type_id && $ap_id > 0 && $p_id > 0 && $amount > 0) {
    $stmt = $conn->prepare("INSERT INTO payment (ap_id, p_id, pm_type_id, amount, pm_date, pm_status, screenshot) 
                            VALUES (?, ?, ?, ?, NOW(), 'Completed', ?)");
    $stmt->bind_param("iiids", $ap_id, $p_id, $pm_type_id, $amount, $screenshotName);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo <<<HTML
<!DOCTYPE html>
<html>
<head>
    <title>Payment Success</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body>
<script>
Swal.fire({
    icon: 'success',
    title: 'Payment Successful!',
    text: 'Your payment has been recorded successfully.',
    confirmButtonText: 'OK'
}).then(() => {
    window.location.href = 'patient/profile.php';  
});
</script>
</body>
</html>
HTML;
    } else {
        echo "Error inserting payment.";
    }
} else {
    echo "Missing or invalid data. Payment could not be processed.";
}
?>
