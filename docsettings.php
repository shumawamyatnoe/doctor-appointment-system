<?php
include("../db.php");


 
if (!isset($_SESSION['docid'])) {
    echo "<script>alert('You need to log in first.'); window.location.href = 'login.php';</script>";
    exit();
}

$current_doctor_id = $_SESSION['docid'];  
$query = "SELECT * FROM doctor WHERE docid = '$current_doctor_id'"; 
$result = $conn->query($query);

if (isset($_POST['save_doctor'])) {
  $id = $_POST['id'];
  $name = $_POST['docname'];
  $degree=$_POST['degree'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

 
  $query = "UPDATE doctor SET docname='$name', degree='$degree',docemail='$email', docpassword='$hashed_password' WHERE docid='$id'";

  if ($conn->query($query)) {
      echo "<script>alert('Doctor details updated successfully!');</script>";
  } else {
      echo "<script>alert('Error: Could not update doctor.');</script>";
  }
}
 

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
 
    $conn->query("DELETE FROM doctor_availability WHERE docid='$id'");
    $conn->query("DELETE FROM doctor WHERE docid='$id'");
    if ($conn->query($query)) {
      echo "<script>alert('Doctor account deleted successfully!');</script>";
  } else {
      echo "<script>alert('Error: Could not delete doctor.');</script>";
  }
}

$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class='container mt-4'>
   <h5 class="mb-4" style='font-weight:bold;'><i class="fa-solid fa-gear fa-lg"></i> Doctor Settings</h5>
<h6 class='card-subtitle mb-2 text-muted'>Manage your account</h6>


    
    <a href='#' class='card-link' onclick='openEditModal(<?php echo $row['docid']; ?>, "<?php echo $row['docname']; ?>", "<?php echo $row['degree']; ?>", "<?php echo $row['docemail']; ?>")'>
        <div class='card'>
            <div class='card-body'>
                <h5 class='card-title'></h5>
                <h6 class='card-subtitle mb-2 text-muted'></h6>
                <h6 class='card-text'><strong><i class='fa-solid fa-pen-to-square icon-badge'></i> Edit Your Account</strong></h6>
                <p style='color:gray; font-size:12px;'>Edit your account and change your password</p>
            </div>
        </div>
    </a>
    <a href="?delete=<?php echo $row['docid']; ?>" class="card-link">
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
    function openEditModal(id, name, degree, email) {
        const formHtml = `
        <div class='modal'>
            <div class='modal-content'>
                <form method='POST'>
                    <input type='hidden' name='id' value='${id}'>
                    <label>Name:</label>
                    <input name='docname' placeholder='Entername' value='${name}' required>
                    <label>Degree:</label>
                    <input name='degree' placeholder='Enter degree ' value='${degree}' required>
                    <label>Email:</label>
                    <input name='email' placeholder='Enter email' value='${email}' required>
                    <label>Password:</label>
                    <input type='password' name='password' placeholder='Enter new password'>
                    <button type='submit' name='save_doctor' class='btn custom-save'>Save</button>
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
