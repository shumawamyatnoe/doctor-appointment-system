<?php
include('../db.php');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$doctor_id = $_SESSION['docid'];
$query = "
    SELECT 
        a.ap_id,
        p.p_id,
        CONCAT(p.p_firstname, ' ', p.p_lastname) AS full_name,
        p.gender,
        p.p_dob,
        a.doctor_remark
    FROM 
        appointment a
    JOIN 
        patient p ON a.p_id = p.p_id
    WHERE 
        a.docid = ?
    GROUP BY 
        a.ap_id
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor's Patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="../css/docpatient.css">
</head>
<div class="container mt-4">
     <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
        <strong>Today's Date:</strong> <?= date('F j, Y') ?>
    </div>
    <h5 class="mb-4" style="font-weight:bold;">My Patients (<?= $result->num_rows ?>)</h5>
    <div class="search-container mb-3">
        <input type="text" id="search" class="form-control" placeholder="Search Patient name or Email">
        <button id="search-btn" class="btn btn-primary">Search</button>
    </div>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Name</th>
            <th>DOB</th>
            <th>Gender</th>
            <th>Remark</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody id="patient-list">
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['p_dob']) ?></td>
                <td><?= htmlspecialchars($row['gender']) ?></td>
                <td><?= htmlspecialchars($row['doctor_remark'] ?? '') ?></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick='openRemarkModal(<?= $row["ap_id"] ?>, <?= json_encode($row["doctor_remark"]) ?>)'>Add</button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<script>
    function openRemarkModal(appointmentId, existingRemark) {
    const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;

    // Disable scroll and prevent layout shift
    document.body.classList.add('modal-open');
    document.body.style.paddingRight = `${scrollbarWidth}px`;

    const modalHtml = `
        <div class="modal" id="remarkModal">
            <div class="modal-content">
                <form method="POST" action="save_remark.php">
                    <input type="hidden" name="appointment_id" value="${appointmentId}">
                    <label for="remark">Doctor's Remark:</label>
                    <textarea name="remark" class="form-control" rows="4">${existingRemark || ''}</textarea><br>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-cancel" onclick="closeModal()">Cancel</button>
                </form>
            </div>
        </div>`;
    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function closeModal() {
    document.body.classList.remove('modal-open');
    document.body.style.paddingRight = '';
    const modal = document.getElementById('remarkModal');
    if (modal) modal.remove();
}
document.getElementById('search-btn').addEventListener('click', function () {
    const searchTerm = document.getElementById('search').value.toLowerCase().trim();
    const rows = document.querySelectorAll('#patient-list tr');

    rows.forEach(row => {
        const name = row.cells[0].textContent.toLowerCase();
        const match = name.includes(searchTerm);
        row.style.display = match ? '' : 'none';
    });
});

document.getElementById('search').addEventListener('keyup', function (e) {
    if (e.key === 'Enter') {
        document.getElementById('search-btn').click();
    }
});
</script>
</body>
</html>
