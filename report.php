<?php
include('../db.php');

$popularQuery = "
    SELECT d.docname, s.speciality, COUNT(a.ap_id) AS total_appointments
    FROM appointment a
    JOIN doctor d ON a.docid = d.docid
    JOIN specialities s ON d.s_id = s.s_id
    GROUP BY d.docid
    ORDER BY total_appointments DESC
    LIMIT 1
";

$popularResult = $conn->query($popularQuery);
$popularDoctor = $popularResult->fetch_assoc();


$weekQuery = "
    SELECT a.ap_id, a.ap_date, a.status, 
          CONCAT(p_firstname, ' ', p_lastname) AS patient_name, 
           d.docname AS doctor_name
    FROM appointment a
    JOIN patient p ON a.p_id = p.p_id
    JOIN doctor d ON a.docid = d.docid
    WHERE YEARWEEK(a.ap_date, 1) = YEARWEEK(CURDATE(), 1)
    ORDER BY a.ap_date DESC
";
$weekResult = $conn->query($weekQuery);
$appointmentsThisWeek = $weekResult->fetch_all(MYSQLI_ASSOC);


$statusQuery = "
    SELECT status, COUNT(*) AS count
    FROM appointment
    GROUP BY status
";
$statusResult = $conn->query($statusQuery);
$statusData = [];
while ($row = $statusResult->fetch_assoc()) {
    $statusData[$row['status']] = $row['count'];
}

$totalQuery = "SELECT COUNT(*) AS total FROM appointment";
$totalResult = $conn->query($totalQuery);
$totalAppointments = $totalResult->fetch_assoc()['total'];

$topPatientsQuery = "
    SELECT CONCAT(p_firstname, ' ', p_lastname) AS name, COUNT(*) AS visits
    FROM appointment a
    JOIN patient p ON a.p_id = p.p_id
    GROUP BY a.p_id
    ORDER BY visits DESC
    LIMIT 5
";
$topPatientsResult = $conn->query($topPatientsQuery);
$topPatients = $topPatientsResult->fetch_all(MYSQLI_ASSOC);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
 <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="container mt-4">
        <h5 class="mb-0 fw-bold"> Clinic Reports </h5>
            <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
                <strong>Today's Date:</strong> <?= date('F j, Y') ?>
            </div>
    <div class="d-flex flex-column gap-4">
        <div class="card shadow" style="min-height: 150px;">
            <div class="card-body">
                <h5 class="card-title fw-bold"> Most Popular Doctor</h5>
                <table class="table table-bordered table-sm mt-2">
                    <thead class="table-light">
                        <tr>
                            <th>Doctor Name</th>
                            <th>Speciality</th>
                            <th>Total Appointments</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $popularDoctor['docname'] ?? 'N/A' ?></td>
                             <td><?= $popularDoctor['speciality'] ?? 'Surgeon' ?></td>
                            <td><?= $popularDoctor['total_appointments'] ?? 0 ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
<div class="card shadow" style="min-height: 150px;">
    <div class="card-body">
        <h5 class="card-title fw-bold">Appointments This Week</h5>

<?php if (!empty($appointmentsThisWeek)): ?>
<div class="row mb-3">
    <div class="col-md-5">
        <input type="text" id="appointmentTextFilter" class="form-control" placeholder="Search name or status">
    </div>
    <div class="col-md-4">
        <input type="date" id="appointmentDateFilter" class="form-control">
    </div>
    <div class="col-md-3">
        <button id="applyFilterBtn" class="btn btn-filter">Apply Filter</button>
    </div>
</div>
<table id="appointmentsTable" class="table table-bordered table-sm mt-3">
    <thead class="table-light">
        <tr>
            <th>Patient Name</th>
            <th>Doctor Name</th>
            <th>Appointment Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($appointmentsThisWeek as $appt): ?>
            <tr>
                <td><?= htmlspecialchars($appt['patient_name']) ?></td>
                <td><?= htmlspecialchars($appt['doctor_name']) ?></td>
                <td data-date="<?= date('Y-m-d', strtotime($appt['ap_date'])) ?>">
                    <?= date('F j, Y', strtotime($appt['ap_date'])) ?>
                </td>
                <td><?= ucfirst($appt['status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>

<?php else: ?>
    <p class="text-muted">No appointments this week.</p>
<?php endif; ?>
        <div class="card shadow" style="min-height: 150px;">
            <div class="card-body">
                <h5 class="card-title fw-bold"> Total Appointments Made</h5>
                <p class="fs-15"><?= $totalAppointments ?> appointments in total</p>
            </div>
        </div>
    </div>
</div>
<script>
    const textInput = document.getElementById("appointmentTextFilter");
    const dateInput = document.getElementById("appointmentDateFilter");
    const table = document.getElementById("appointmentsTable");
    const rows = table.querySelectorAll("tbody tr");

    function filterTable() {
        const text = textInput.value.toLowerCase();
        const selectedDate = dateInput.value;  

        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            const rowDate = row.querySelector("td[data-date]")?.getAttribute("data-date");

            const matchesText = rowText.includes(text);
            const matchesDate = selectedDate === "" || rowDate === selectedDate;

            row.style.display = matchesText && matchesDate ? "" : "none";
        });
    }

    textInput.addEventListener("keyup", filterTable);
    dateInput.addEventListener("change", filterTable);
</script>
</body>
</html >