<?php
include('../db.php');
$query = "SELECT id, name, email, subject, message FROM contact_info";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Message Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-bold">All Messages (<?= $result->num_rows ?>)</h5>
        <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
            <strong>Today's Date:</strong> <?= date('F j, Y') ?>
        </div>
    </div>

    <div class="input-group mb-3">
        <input type="text" id="search" class="form-control" placeholder="Search User name or Email">
        <button id="search-btn" class="btn btn-primary">Search</button>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Events</th>
        </tr>
        </thead>
        <tbody id="patient-list">
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['subject']) ?></td>
                <td><?= htmlspecialchars($row['message']) ?></td>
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

<!-- JavaScript -->
<script>
function viewDetails(patient) {
    const modalHtml = `
    <div class="patient-modal" style="
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background-color: rgba(0,0,0,0.5); display: flex;
        justify-content: center; align-items: center; z-index: 9999;">
        <div class="patient-modal-content bg-white p-4 rounded shadow" style="max-width: 500px; width: 90%;">
            <button class="btn-close float-end" onclick="closeModal()"></button>
            <h5 class="fw-bold mb-3">View Patient Details</h5>
            <p><strong>ID:</strong> ${patient.id}</p>
            <p><strong>Name:</strong> ${patient.name}</p>
            <p><strong>Email:</strong> ${patient.email}</p>
            <p><strong>Subject:</strong> ${patient.subject}</p>
            <p><strong>Message:</strong> ${patient.message}</p>
            <div class="text-end">
                <button class="btn btn-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>`;
    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function closeModal() {
    const modal = document.querySelector('.patient-modal');
    if (modal) modal.remove();
}

document.getElementById('search').addEventListener('input', function () {
    const term = this.value.toLowerCase();
    const rows = document.querySelectorAll('#patient-list tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});

document.getElementById('search-btn').addEventListener('click', function () {
    const term = document.getElementById('search').value.toLowerCase();
    const rows = document.querySelectorAll('#patient-list tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});
</script>
</body>
</html>
