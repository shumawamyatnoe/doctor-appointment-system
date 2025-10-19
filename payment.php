<?php
session_start();
if (isset($_GET['ap_id']) && (int)$_GET['ap_id'] > 0) {
    $ap_id = (int)$_GET['ap_id'];
    $_SESSION['ap_id'] = $ap_id;
} else if (isset($_SESSION['ap_id']) && $_SESSION['ap_id'] > 0) {
    $ap_id = $_SESSION['ap_id'];
} else {
    die('Invalid appointment ID.');
}

include("db.php");

$ap_id = isset($_GET['ap_id']) ? (int)$_GET['ap_id'] : 0;
if ($ap_id <= 0) {
    die('Invalid appointment ID.');
}

$sql = "SELECT a.ap_id, a.ap_date, a.ap_time, a.status, a.docid, p.p_id, 
               CONCAT(p.p_firstname, ' ', p.p_lastname) AS full_name,
               d.appointment_fee
        FROM appointment a
        JOIN patient p ON a.p_id = p.p_id
        JOIN doctor d ON a.docid = d.docid
        WHERE a.ap_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $ap_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Appointment not found.');
}
$appointment = $result->fetch_assoc();


$paymentTypes = [];
$res = $conn->query("SELECT pm_type_id, type_name FROM payment_type");
while ($row = $res->fetch_assoc()) {
    $paymentTypes[] = $row;
}

$fee = (float) $appointment['appointment_fee'];
$vat = $fee * 0.20;
$total = $fee + $vat;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Payment</title>
    <link rel="stylesheet" href="css/payment.css">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
</style>
</head>
<body>
<div class="checkout-container">
    <div class="checkout-header">
        <h2>Secure Checkout</h2>
        <p>Step 2 of 3 – Review & Pay</p>
    </div>

    <div class="payment-box">
        <div class="payment-form">
            <form action="process_payment.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="ap_id" value="<?= $appointment['ap_id'] ?>">
                <input type="hidden" name="p_id" value="<?= $appointment['p_id'] ?>">
                <input type="hidden" name="amount" value="<?= $total ?>">

                <h3>Payment Details</h3>
                <label for="payment_method">Select Payment Method:</label>
                <select name="payment_method" id="payment_method" required>
                    <option value="">-- Please choose --</option>
                    <?php foreach ($paymentTypes as $type): ?>
                        <option value="<?= htmlspecialchars($type['type_name']) ?>">
                            <?= htmlspecialchars($type['type_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select><br><br>

                <label>Upload Payment Screenshot (optional):</label>
                <input type="file" name="screenshot" accept="image/*"><br><br>

                <button type="submit" class="pay-button">Submit Payment Info</button>
            </form>
        </div>

        <div class="appointment-summary">
            <h3>Appointment Booking Summary</h3>
            <p><strong>Appointment:</strong> <?= htmlspecialchars($appointment['ap_id']) ?></p>
            <p><strong>Name:</strong> <?= htmlspecialchars($appointment['full_name']) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($appointment['ap_date']) ?></p>
            <p><strong>Time:</strong> <?= htmlspecialchars($appointment['ap_time']) ?></p>

            <hr>
            <p>Subtotal: <strong>$<?= number_format($fee, 2) ?></strong></p>
            <p>VAT (20%): <strong>$<?= number_format($vat, 2) ?></strong></p>
            <p>Total: <strong>$<?= number_format($total, 2) ?></strong></p>
        </div>
    </div>
</div>

<script>
document.getElementById('payment_method').addEventListener('change', function () {
    var cardFields = document.getElementById('credit-card-fields');
    if (this.value === 'credit_card') {
        cardFields?.style.display = 'block';
    } else {
        cardFields?.style.display = 'none';
    }
});
</script>
</body>
</html>
