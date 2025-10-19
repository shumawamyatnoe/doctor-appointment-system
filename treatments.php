<?php
include('../db.php');

$query = "SELECT * FROM treatment";
$result = $conn->query($query);


if (isset($_POST['add_treatment'])) {
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $name = $_POST['name'];
    $description = $_POST['description'];
    $photo_filename = '';


    if (isset($_FILES['treatment_photo']) && $_FILES['treatment_photo']['error'] == 0) {
        $img_name = $_FILES['treatment_photo']['name'];
        $img_tmp = $_FILES['treatment_photo']['tmp_name'];
        $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($img_ext, $allowed)) {
            $photo_filename = uniqid('treatment_photo') . "." . $img_ext;
            move_uploaded_file($img_tmp, '../uploads/' . $photo_filename);
        }
    }

    if ($id == '') {
        $query = "INSERT INTO treatment (t_name, t_description, t_photo) 
                  VALUES ('$name', '$description', '$photo_filename')";
    } else {
        $updatePhotoSql = $photo_filename ? ", t_photo='$photo_filename'" : '';
        $query = "UPDATE treatment SET t_name='$name', t_description='$description' $updatePhotoSql WHERE t_id='$id'";
    }

    if ($conn->query($query)) {
        echo "<script>alert('Treatment saved successfully!');</script>";
    } else {
        echo "<script>alert('Error: Could not save treatment.');</script>";
    }
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM treatment WHERE t_id='$id'";
    $conn->query($query);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Treatment Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="container mt-4">
 <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold">All Treatments(<?= $result->num_rows ?>)</h5>
            <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
                <strong>Today’s Date:</strong> <?= date('F j, Y') ?>
            </div>
     </div>
    <div class="search-container mb-3">
        <input type="text" id="search" class="form-control" placeholder="Search Treatment">
        <button id="search-btn" class="btn btn-primary">Search</button>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <h3>Add new treatment</h3>
        <button class="btn custom-add" onclick="openForm()">+ Add New</button>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
        <tr>
            <th>Photo</th>
            <th>Treatment</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody id="treatment-list">
        <?php
        while ($row = $result->fetch_assoc()) {
            $photo = $row['t_photo'] ? "../uploads/{$row['t_photo']}" : "../assets/default-treatment.png";
            echo "<tr><td><img src='$photo' alt='' width='50' height='50' style='object-fit:cover; border-radius:50%;'></td>
                  <td>{$row['t_name']}</td><td>{$row['t_description']}</td>
                  <td><button onclick='editTreatment({$row['t_id']}, \"{$row['t_name']}\", \"{$row['t_description']}\")' class='btn btn-warning'>Edit</button>
                  <a href='?delete={$row['t_id']}' class='btn btn-danger'>Remove</a></td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<script>

    function openForm(id = '', name = '', description = '') {
        const formHtml = `
        <div class='modal'>
            <div class='modal-content'>
                <form method='POST' enctype='multipart/form-data'>
                  <label>Photo:</label>
                    <input type='file' name='treatment_photo' accept='image/*'>
                    <input type='hidden' name='id' value='${id}'>
                    <label>Treatment:</label>
                    <input name='name' placeholder='Enter treatment name' value='${name}' required>
                    <label for="description">Description:</label><br>
                    <textarea name="description" id="description" placeholder="Enter description" rows="4" required>${description}</textarea>
                    <div>
                    <button type='submit' name='add_treatment' class='btn custom-save'>Save</button>
                    <button type='button' onclick='closeForm()' class='btn custom-cancel'>Cancel</button>
                    </div>
                </form>
            </div>
        </div>`;
        document.body.insertAdjacentHTML('beforeend', formHtml);
    }

    function closeForm() {
        document.querySelector('.modal').remove();
    }

    function editTreatment(id, name, description) {
        openForm(id, name, description);
    }

    document.getElementById('search').addEventListener('input', function () {
        const term = this.value.toLowerCase();
        const rows = document.querySelectorAll('#treatment-list tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    });
</script>
</body>
</html>
