<?php
include('../db.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $apid = $_POST['appointment_id'];   
    $remark = $_POST['remark'];

    $stmt = $conn->prepare("UPDATE appointment SET doctor_remark = ? WHERE ap_id = ?");
    $stmt->bind_param("si", $remark, $apid);   

    if ($stmt->execute()) {
        echo "<script>alert('Remark saved successfully!'); window.location.href='index.php?page=docpatient.php';</script>";
    } else {
        echo "<script>alert('Failed to save remark.'); history.back();</script>";
    }
}
?>
