<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../db.php");

if (!isset($_SESSION['docid'])) {
    die("Unauthorized access.");
}
$docid = $_SESSION['docid'];

$query = $conn->prepare("
    SELECT 
        a.ap_id,
        a.ap_date,
        a.ap_time,
        a.status,
        CONCAT(p.p_firstname, ' ', p.p_lastname) AS p_name,
        p.p_email
    FROM appointment a
    JOIN patient p ON a.p_id = p.p_id
    WHERE a.docid = ?
    ORDER BY a.ap_date DESC, a.ap_time DESC
");
$query->bind_param("i", $docid);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Appointments</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="container mt-4">
    <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
        <strong>Today's Date:</strong> <?= date('F j, Y') ?>
    </div>
    <h3 class="mb-4" style="font-weight:bold;">Latest Appointments(<?= $result->num_rows ?>)</h3>
    <div class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="date" id="filter-date" class="form-control" placeholder="Filter by date">
        </div>
        
        <div class="col-md-6">
            <button class="btn btn-filter w-100" onclick="applyFilters(); console.log('Filter button clicked');">Apply Filters</button>
        </div>
    </div>

    <table class="table table-bordered" id="appointmentsTable">
        <thead>
        <tr>
            <th>No</th>
            <th>Patient Name</th>
            <th>Email</th>
            <th>Appointment Date</th>
            <th>Time</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $index = 1;
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$index}</td>";
            echo "<td>" . htmlspecialchars($row['p_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['p_email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['ap_date']) . "</td>";
            echo "<td>" . htmlspecialchars($row['ap_time']) . "</td>";
            echo "<td>" . htmlspecialchars(ucfirst($row['status'])) . "</td>";
            echo "</tr>";
            $index++;
        }

        if ($index === 1) {
            echo "<tr><td colspan='6' class='text-center'>No appointments found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<script>
function applyFilters() {
    const filterDate = document.getElementById('filter-date').value;
    const rows = document.querySelectorAll('#appointmentsTable tbody tr');

    rows.forEach(row => {
       const rowDate = row.children[3].textContent.trim();
        const dateMatch = !filterDate || rowDate === filterDate;
        row.style.display = dateMatch ? '' : 'none';
    });
}
</script>
</body>
</html>
