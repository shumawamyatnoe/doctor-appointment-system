<?php
include('../db.php');
$query = "SELECT p_id, p_firstname, p_lastname, CONCAT(p_firstname, ' ', p_lastname) AS full_name, gender, p_email, p_nic, p_address, p_dob FROM patient";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="container mt-4">
   <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold">All Patients(<?= $result->num_rows ?>)</h5>
            <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
                <strong>Today's Date:</strong> <?= date('F j, Y') ?>
            </div>
     </div>
    <div class="search-container mb-3">
        <input type="text" id="search" class="form-control" placeholder="Search Patient name or Email">
        <button id="search-btn" class="btn btn-primary">Search</button>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
        <tr>
            <th>Name</th>
            <th>Gender</th>
            <th>DOB</th>
            <th>Email</th>
            <th>Events</th>
        </tr>
        </thead>
        <tbody id="patient-list">
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['gender']) ?></td>
                <td><?= htmlspecialchars($row['p_dob']) ?></td>
                <td><?= htmlspecialchars($row['p_email']) ?></td>
                <td>
                    <button class="btn view-btn" onclick='viewDetails(<?= json_encode($row) ?>)'>
                        <i class="fa-regular fa-eye"></i> View
                    </button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<script>
function viewDetails(patient) {
    const modalHtml = `
    <div class="patient-modal">
        <div class="patient-modal-content">
            <button class="patient-close-btn" onclick="closeModal()">×</button>
            <h6 class="fw-bold">View Patient Details</h6>
            <p><strong>Patient ID:</strong> ${patient.p_id}</p>
            <p><strong>Full Name:</strong> ${patient.full_name}</p>
            <p><strong>Gender:</strong> ${patient.gender}</p>
            <p><strong>Email:</strong> ${patient.p_email}</p>
            <p><strong>NIC:</strong> ${patient.p_nic}</p>
            <p><strong>Address:</strong> ${patient.p_address}</p>
            <p><strong>DOB:</strong> ${patient.p_dob}</p>
            <button class="btn btn-custom" onclick="closeModal()">Close</button>
        </div>
    </div>`;
    
    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function closeModal() {
    const modal = document.querySelector('.patient-modal');
    if (modal) modal.remove();
} document.getElementById('search').addEventListener('input', function () {
        const term = this.value.toLowerCase();
        const rows = document.querySelectorAll('#patient-list tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    });
</script>
</body>
</html>
