<?php
include('../db.php');

$result = $conn->query("SELECT d.*, s.speciality FROM doctor d LEFT JOIN specialities s ON d.s_id = s.s_id");

$specialtiesList = $conn->query("SELECT * FROM specialities");
$specialtyOptions = "";
while ($spec = $specialtiesList->fetch_assoc()) {
    $specialtyOptions .= "<option value='{$spec['s_id']}'>{$spec['speciality']}</option>";
}

if (isset($_POST['save_doctor'])) {
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $degree = $_POST['degree'] ?? '';
    $description = $_POST['description'] ?? '';
    $s_id = $_POST['speciality'] ?? '';
    $password = $_POST['password'] ?? '';
    $fee = $_POST['appointment_fee'] ?? '';
    $photo_filename = '';

    if (isset($_FILES['doc_photo']) && $_FILES['doc_photo']['error'] === 0) {
        $img_name = $_FILES['doc_photo']['name'];
        $img_tmp = $_FILES['doc_photo']['tmp_name'];
        $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($img_ext, $allowed)) {
            $photo_filename = uniqid('doc_') . "." . $img_ext;
            move_uploaded_file($img_tmp, '../uploads/' . $photo_filename);
        }
    }

    $hashed_password = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : '';
    $password_sql = !empty($password) ? ", docpassword='$hashed_password'" : '';

    // Check if doctor with this email already exists
    $checkQuery = "SELECT * FROM doctor WHERE docemail='$email'";
    $resultCheck = $conn->query($checkQuery);

    if ($resultCheck->num_rows > 0 && empty($id)) {
        echo "<script>alert('Error: Email already exists!');</script>";
    } else {
        if (empty($id)) {
            $insertUser = $conn->prepare("INSERT INTO user (email, password, usertype) VALUES (?, ?, 'd')");
            $insertUser->bind_param("ss", $email, $hashed_password);
            $insertUser->execute();

            $query = "INSERT INTO doctor (docname, docemail, docphone, degree, s_id, docpassword, description, appointment_fee, photo) 
                      VALUES ('$name', '$email', '$phone', '$degree', '$s_id', '$hashed_password', '$description', '$fee', '$photo_filename')";
        } else {
            $updatePhotoSql = $photo_filename ? ", photo='$photo_filename'" : '';
            $query = "UPDATE doctor SET 
                        docname='$name', 
                        docemail='$email', 
                        docphone='$phone', 
                        degree='$degree', 
                        s_id='$s_id', 
                        description='$description', 
                        appointment_fee='$fee'
                        $password_sql
                        $updatePhotoSql 
                      WHERE docid='$id'";

            if (!empty($password)) {
                $updateUser = $conn->prepare("UPDATE user SET password=? WHERE email=? AND usertype='d'");
                $updateUser->bind_param("ss", $hashed_password, $email);
                $updateUser->execute();
            }
        }

        if ($conn->query($query)) {
            echo "<script>alert('Doctor saved successfully!');</script>";
        } else {
            echo "<script>alert('Error: Could not save doctor.');</script>";
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM doctor_availability WHERE docid='$id'");
    $conn->query("DELETE FROM doctor WHERE docid='$id'");
}

$result = $conn->query("SELECT d.*, s.speciality FROM doctor d LEFT JOIN specialities s ON d.s_id = s.s_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin.css">

</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold">All Doctors (<?= $result->num_rows ?>)</h5>
            <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
                <strong>Today's Date:</strong> <?= date('F j, Y') ?>
            </div>
     </div>
    <div class="search-container mb-3">
        <input type="text" id="search" class="form-control" placeholder="Search Doctor name ">
        <button id="search-btn" class="btn btn-primary">Search</button>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <h3>Add new doctor</h3>
        <button class="btn custom-add" onclick="openForm()">+ Add New</button>
    </div>
    <table class="table table-bordered bg-white">
        <thead>
        <tr>
            <th>Photo</th>
            <th>Doctor Name</th>
            <th>Email</th>
            <th>Speciality</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody id="doctor-list">
        <?php
        while ($row = $result->fetch_assoc()) {
            $photo = $row['photo'] ? "../uploads/{$row['photo']}" : "../assets/default-doctor.png";
            echo "<tr><td><img src='$photo' alt='' width='50' height='50' style='object-fit:cover; border-radius:50%;'></td><td>{$row['docname']}</td><td>{$row['docemail']}</td><td>{$row['speciality']}</td>";
            echo "<td><button class='btn btn-warning' onclick='editDoctor({$row['docid']}, \"{$row['docname']}\", \"{$row['docemail']}\", \"{$row['docphone']}\", \"{$row['s_id']}\", \"{$row['degree']}\")'>Edit</button> ";
            echo "<a href='?delete={$row['docid']}' class='btn btn-danger'>Remove</a></td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<script>
    const specialities = `<?= $specialtyOptions ?>`;

    function openForm(id = '', name = '', email = '', phone = '', s_id = '', degree = '',description = '', fee= '', password = '') {
        const formHtml = `
        <div class='modal'>
            <div class='modal-content'>
                <form method='POST' enctype='multipart/form-data'>
                    <input type='hidden' name='id' value='${id}'>
                    <label>Doctor Name:</label>
                    <input name='name' placeholder='Enter doctor name' value='${name}' required>
                    <label>Email:</label>
                    <input name='email' placeholder='Enter email' value='${email}' required>
                    <label>Appointment Fee:</label><input type="number" name="appointment_fee" placeholder="Enter fee (e.g. 50.00)"  value="${fee}"step="0.01" required>
                    <label>Phone:</label>
                    <input name='phone' placeholder='Enter Phone' value='${phone}' required>
                    <label>Degree:</label>
                    <input name='degree' placeholder='Enter doctor degree' value='${degree}' required>
                    <label>Specialty:</label>
                    <select name='speciality'>${specialities}</select>
                    <label>Description:</label>
                    <textarea name='description' placeholder='Enter description'>${description || ''}</textarea>
                    <label>Password:</label>
                    <input type='password' name='password' placeholder='Enter password' value='${password}' required>
                    <label>Photo:</label>
                    <input type='file' name='doc_photo' accept='image/*'>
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

    function editDoctor(id, name, email, phone, s_id, degree, description, fee) {
        openForm(id, name, email, phone, s_id, degree, description, fee);
    }

    document.getElementById('search').addEventListener('input', function () {
        const term = this.value.toLowerCase();
        const rows = document.querySelectorAll('#doctor-list tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    });
</script>
</body>
</html>
