<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../db.php");

$docid = $_SESSION['docid'];  

if (isset($_POST['add_slot'])) {
    $date = $_POST['slot_date'];
    $time = $_POST['slot_time'];

    $stmt = $conn->prepare("INSERT INTO doctor_availability (docid, slot_date, slot_time) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $docid, $date, $time);
    $stmt->execute();
}
if (isset($_GET['delete'])) {
    $slot_id = $_GET['delete'];
     
    $conn->query("DELETE FROM doctor_availability WHERE slot_id = $slot_id AND docid = $docid");
}

 
$availability = $conn->query("
    SELECT slot_id, slot_date, slot_time 
    FROM doctor_availability 
    WHERE docid = $docid 
    ORDER BY slot_date, slot_time
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Availability</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
     <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="container mt-5">
    <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
        <strong>Today's Date:</strong> <?= date('F j, Y') ?>
    </div>
     <h5 class="mb-4" style="font-weight:bold;">Available Time Slots</h5>
    <button class="btn custom-add mb-3" onclick="openForm()">+ Add Availability</button>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Available Date</th>
            <th>Available Time</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $availability->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['slot_date']) ?></td>
                <td><?= htmlspecialchars($row['slot_time']) ?></td>
                <td><a href="?delete=<?= $row['slot_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this slot?')">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
    function openForm() {
        const formHTML = `
        <div class="modal" id="formModal">
            <div class="modal-content">
                <form method="POST">
                    <label>Date:</label>
                    <input type="date" name="slot_date" class="form-control" required>
                    <label>Time:</label>
                    <input type="time" name="slot_time" class="form-control" required>
                    <button type="submit" name="add_slot" class="btn custom-save mt-2">Save Slot</button>
                    <button type="button" onclick="closeForm()" class="btn custom-cancel mt-2">Cancel</button>
                </form>
            </div>
        </div>`;
        document.body.insertAdjacentHTML('beforeend', formHTML);
    }

    function closeForm() {
        const modal = document.getElementById('formModal');
        if (modal) modal.remove();
    }
</script>
</body>
</html>
