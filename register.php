<?php
include("db.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $address = htmlspecialchars($_POST['address']);
    $nic = htmlspecialchars($_POST['nic']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $password_raw = $_POST['password'];

if (strlen($password_raw) < 6) {
    $_SESSION['error'] = "Password must be at least 6 characters";
    header("Location: register.php");
    exit();
}
$password = password_hash($password_raw, PASSWORD_BCRYPT);

    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);  
    
    $checkQuery = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $checkQuery->bind_param("s", $email);
    $checkQuery->execute();
    $result = $checkQuery->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "An account with this email already exists. Please try logging in instead.";
    } else {
        
        if (strpos($email, '@admin.com') !== false) {
            $usertype = 'a';   
        } else {
            $usertype = 'p';  
        }

        $query = $conn->prepare("INSERT INTO user (email, password, usertype) VALUES (?, ?, ?)");
        $query->bind_param("sss", $email,$password, $usertype);

        if ($query->execute()) {
        
            if ($usertype === 'p') {
                $user_id = $conn->insert_id;
        
                $patientQuery = $conn->prepare("INSERT INTO patient (p_id, p_firstname, p_lastname, gender, p_email, p_password, p_address, p_nic, p_dob) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $patientQuery->bind_param("issssssss", $user_id, $first_name, $last_name, $gender, $email, $password, $address, $nic, $dob);
        
                if ($patientQuery->execute()) {
                    $_SESSION['success'] = "Registration successful! You can now log in.";
                    header("Location: login.php");  
                    exit();
                } 
            }
        } else {
            $_SESSION['error'] = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Blooming Garden</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
<div class="register-container">
    <h2>Let's Get Started</h2>
    <p>Add Your Personal Details to Book an Appointment</p>
    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red;'>" . $_SESSION['error'] . "</p>";
        unset($_SESSION['error']);  
    }

    if (isset($_SESSION['success'])) {
    echo "<script>
            alert('" . $_SESSION['success'] . "');
          </script>";
    unset($_SESSION['success']);
}
    ?>

    <form action="register.php" method="post">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="nic" placeholder="NIC Number" required>
        
        <select name="gender" required>
            <option value="">Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <input type="date" name="dob" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
