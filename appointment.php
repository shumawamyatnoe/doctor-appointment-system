<?php
include('../db.php');

$query = "SELECT a.ap_id, a.status, CONCAT(p.p_firstname, ' ', p.p_lastname) AS patient_name, 
                 d.docname AS doctor_name, da.slot_date, da.slot_time 
          FROM appointment a
          JOIN patient p ON a.p_id = p.p_id
          JOIN doctor d ON a.docid = d.docid
          JOIN doctor_availability da ON a.slot_id = da.slot_id
          ORDER BY da.slot_date DESC";

$result = $conn->query($query);


$doctorQuery = "SELECT DISTINCT d.docname FROM doctor d JOIN appointment a ON d.docid = a.docid";
$doctorResult = $conn->query($doctorQuery);

if (isset($_GET['confirm'])) {
    $id = $_GET['confirm'];
    $query = "UPDATE appointment SET status='confirmed' WHERE ap_id='$id'";
    $conn->query($query);
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "UPDATE appointment SET status='rejected' WHERE ap_id='$id'";
    $conn->query($query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <style>

body {
  font-family: 'Poppins', sans-serif;
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  background-color: #f8f9fa;
}
.view-btn{
  background-color: #a0c8ee;
  color: white;
  border: none;
}

.btn-filter {
  background-color: #a0c8ee;
  color: white;
  transition:background-color .3s ease;
}

.btn-filter:hover {
  background-color: #d4eaff;
   color:          white;
}

a.btn-success.btn-sm {
background-color: transparent !important;
border: 2px solid #28a745 !important;
color: #28a745 !important;
border-radius: 30px !important;
padding: 0.25rem 0.75rem !important;
transition: background-color 0.3s, color 0.3s;
}

a.btn-success.btn-sm:hover {
background-color: #28a745 !important;
color: white !important;
}

a.btn-danger.btn-sm {
background-color: transparent !important;
border: 2px solid hsl(354, 73.40%, 28.00%) !important;
color:hsl(354, 73.40%, 28.00%) !important;
border-radius: 30px !important;
padding: 0.25rem 0.75rem !important;
transition: background-color 0.3s, color 0.3s;
}

a.btn-danger.btn-sm:hover {
    background-color:hsl(354, 73.40%, 28.00%) !important;
    color: white !important;
}
</style>
</head>
<body>
<div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold">All Appointments (<?= $result->num_rows ?>)</h5>
            <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
                <strong>Today’s Date:</strong> <?= date('F j, Y') ?>
            </div>
        </div>


    <!-- filter section -->
    <div class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="date" id="filter-date" class="form-control" placeholder="Filter by date">
        </div>
        <div class="col-md-4">
            <select id="filter-doctor" class="form-control">
                <option value="">All Doctors</option>
                <?php while ($doc = $doctorResult->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($doc['docname']) ?>"><?= htmlspecialchars($doc['docname']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-filter w-100" onclick="applyFilters(); console.log('Filter button clicked');">Apply Filters</button>
        </div>
    </div>
<table id="appointment-table" class="table table-bordered bg-white">
        <thead>
        <tr>
            <th>Patient Name</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Confirm</th>
            <th>Reject</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                <td><?= htmlspecialchars($row['slot_date']) ?></td>
                <td><?= htmlspecialchars(substr($row['slot_time'], 0, 5)) ?></td>
                <td>
                    <?php
                        $status = strtolower($row['status']);
                        $colorClass = match($status) {
                            'pending' => 'text-warning',
                            'confirmed' => 'text-success',
                            'rejected' => 'text-danger',
                            default => 'text-muted',
                        };
                    ?>
                    <span class="<?= $colorClass ?>" style="font-size: 0.875rem; font-weight: 400;">
                        <?= ucfirst($status) ?>
                    </span>
                </td>
                <td>
                    <a href="?confirm=<?= $row['ap_id'] ?>" class="btn btn-success btn-sm"
                       onclick="return confirm('Are you sure you want to confirm this appointment?');">
                        Confirm
                    </a>
                </td>
                <td>
                    <a href="?delete=<?= $row['ap_id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to reject this appointment?');">
                        Reject
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
function applyFilters() {
    const filterDate = document.getElementById('filter-date').value;
    const filterDoctor = document.getElementById('filter-doctor').value.toLowerCase();
 const rows = document.querySelectorAll('#appointment-table tbody tr');


    rows.forEach(row => {
        const doctorName = row.children[1].textContent.trim().toLowerCase();
        const rowDate = row.children[2].textContent.trim();

      const dateMatch = !filterDate || rowDate === filterDate;
        const doctorMatch = !filterDoctor || doctorName === filterDoctor;

        
        row.style.display = (dateMatch && doctorMatch) ? '' : 'none';
    });
}
</script>
</body>
</html>