<?php
session_start();
include("db.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    
    // Check in the users table
    $query = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];
        $usertype = $row['usertype'];

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user'] = $email;
            $_SESSION['usertype'] = $usertype;
            $_SESSION['u_id'] = $row['u_id'];
            
            if ($usertype == 'p') {
                $patient_query = $conn->prepare("SELECT p_id, p_firstname, p_lastname, p_email FROM patient WHERE p_email = ?");
                $patient_query->bind_param("s", $email);
                $patient_query->execute();
                $patient_result = $patient_query->get_result();

                if ($patient_result->num_rows > 0) {
                    $patient_data = $patient_result->fetch_assoc();
                    $_SESSION['p_id'] = $patient_data['p_id'];
                    $_SESSION['userName'] = $patient_data['p_firstname'] . ' ' . $patient_data['p_lastname'];
                    $_SESSION['userEmail'] = $patient_data['p_email'];
                }

                
                header("Location: patient/profile.php");
                exit();
            }

            if ($usertype == 'd') {
                $stmt = $conn->prepare("SELECT * FROM doctor WHERE docemail = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($res->num_rows > 0) {
                    $data = $res->fetch_assoc();
                    $_SESSION['docid'] = $data['docid'];
                    $_SESSION['userName'] = $data['docname'];
                    $_SESSION['userEmail'] = $data['docemail'];
                }
                header("Location: doctor/index.php");
                exit();
            }
                if ($usertype == 'a') {
                header("Location: admin/index.php");
                exit();
            }

            $error = "Unknown user type!";
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <?php
    if (isset($_SESSION['success'])) {
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '" . $_SESSION['success'] . "',
                    confirmButtonText: 'OK'
                });
            </script>";
        unset($_SESSION['success']);
    }
    ?>
    <div class="login-container">
        <h2>Welcome Back!</h2>
        <p>Login with your email and password</p>

        <?php if (isset($error)) { echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; } ?>

        <form action="login.php" method="post">
            <label for="email">Email:</label>
            <input type="email" name="email" placeholder="Email Address" required>
            <label for="password">Password:</label>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>
