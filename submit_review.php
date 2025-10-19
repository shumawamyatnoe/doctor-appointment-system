<?php
include("db.php");
session_start();

if (!isset($_SESSION['p_id'])) {
    echo "<script>alert('You must be logged in as a patient to write a review.'); window.location.href='login.php';</script>";
    exit();
}
$name = $_POST['reviewer_name'] ?? '';  
$review = $_POST['review_text'] ?? '';
$stars = $_POST['rating'] ?? null;  
$patient_id = $_SESSION['p_id'];

$name_esc = $conn->real_escape_string($name);
$review_esc = $conn->real_escape_string($review);
$stars_esc = (int)$stars;  
$query = "INSERT INTO feedback (p_id, name, review_text, stars) VALUES ('$patient_id', '$name_esc', '$review_esc', '$stars_esc')";

if ($conn->query($query)) {
    echo "<script>alert('Thank you for your review!'); window.location.href='index.php#reviews';</script>";
} else {
    echo "<script>alert('Error: Could not submit review.'); window.location.href='index.php#reviews';</script>";
}
?>
