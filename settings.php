<?php
include("../db.php");



if (!isset($_SESSION['p_id'])) {
    echo "<script>alert('You need to log in first.'); window.location.href = 'login.php';</script>";
    exit();
}

$current_patient_id = $_SESSION['p_id'];  
$query = "SELECT * FROM patient WHERE p_id = '$current_patient_id'"; 
$result = $conn->query($query);

if (isset($_POST['save_patient'])) {
  $id = $_POST['id'];
  $firstname = $_POST['firstname'];
  $lastname = $_POST['lastname'];
  $email = $_POST['email'];
  $password = $_POST['password'];

 
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);


  $query = "UPDATE patient SET p_firstname='$firstname', p_lastname='$lastname', p_email='$email', p_password='$hashed_password' WHERE p_id='$id'";

  if ($conn->query($query)) {
      echo "<script>alert('Patient details updated successfully!');</script>";
  } else {
      echo "<script>alert('Error: Could not update patient.');</script>";
  }
}

 
if (isset($_GET['delete'])) {
    session_start();
  $id = $_GET['delete'];

  $query = "DELETE FROM patient WHERE p_id='$id'";
  if ($conn->query($query)) {
        session_unset();       
        session_destroy();     

        echo "<script>
                alert('Patient account deleted successfully!');
                window.location.href = '../index.php'; // Redirect to homepage
              </script>";
        exit();
    } else {
        echo "<script>alert('Error: Could not delete patient.');</script>";
    }
}


$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class='col-md-12 mb-12'>
     <h5 class="mt-4" style='font-weight:bold;'> Patient Settings <i class="fa-solid fa-gear fa-lg"></i></h5>
    
    <p class='card-subtitle mb-2 text-muted'>Manage your account</p>

    <a href='#' class='card-link' onclick='openEditModal(<?php echo $row['p_id']; ?>, "<?php echo $row['p_firstname']; ?>", "<?php echo $row['p_lastname']; ?>", "<?php echo $row['p_email']; ?>")'>
        <div class='card'>
            <div class='card-body'>
                <h5 class='card-title'></h5>
                <h6 class='card-subtitle mb-2 text-muted'></h6>
                <h6 class='card-text'><strong><i class='fa-solid fa-pen-to-square icon-badge'></i> Edit Your Account</strong></h6>
                <p style='color:gray; font-size:12px;'>Edit your account and change your password</p>
            </div>
        </div>
    </a>
    <a href="?delete=<?php echo $row['p_id']; ?>" class="card-link">
        <div class='card'>
            <div class='card-body'>
                <h5 class='card-title'></h5>
                <h6 class='card-subtitle mb-2 text-muted'></h6>
                <h6 class='card-text' style="color: #880808;"><strong><i class="fa-solid fa-triangle-exclamation icon-badge"></i> Delete Account</strong></h6>
                <p style="color:gray; font-size:12px;">This will permanently remove your account!</p>
            </div>
        </div>
    </a>
</div>
<script>
    function openEditModal(id, firstname, lastname, email) {
        const formHtml = `
        <div class='modal'>
            <div class='modal-content'>
                <form method='POST'>
                    <input type='hidden' name='id' value='${id}'>
                    <label>First Name:</label>
                    <input name='firstname' placeholder='Enter first name' value='${firstname}' required>
                    <label>Last Name:</label>
                    <input name='lastname' placeholder='Enter last name' value='${lastname}' required>
                    <label>Email:</label>
                    <input name='email' placeholder='Enter email' value='${email}' required>
                    <label>Password:</label>
                    <input type='password' name='password' placeholder='Enter password'>
                    <button type='submit' name='save_patient' class='btn custom-save'>Save</button>
                    <button type='button' onclick='closeForm()' class='btn custom-cancel'>Cancel</button>
                </form>
            </div>
        </div>`;
        document.body.insertAdjacentHTML('beforeend', formHtml);
    }

    function closeForm() {
        document.querySelector('.modal').remove();
    }
</script>

</body>
</html>
