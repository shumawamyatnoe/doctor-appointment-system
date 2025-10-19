<?php
include('../db.php');


$adminName = $_SESSION['admin_name'] ?? 'Admin';

$today = date("Y-m-d");
$todayAppointmentsQuery = "SELECT COUNT(*) AS count FROM appointment WHERE DATE(ap_date) = '$today'";
$todayAppointmentsResult = mysqli_query($conn, $todayAppointmentsQuery);
$todayAppointments = mysqli_fetch_assoc($todayAppointmentsResult)['count'] ?? 0;


$weekStart = date('Y-m-d', strtotime('monday this week'));
$weekEnd = date('Y-m-d', strtotime('sunday this week'));
$weekAppointmentsQuery = "SELECT COUNT(*) AS count FROM appointment WHERE ap_date BETWEEN '$weekStart' AND '$weekEnd'";
$weekAppointmentsResult = mysqli_query($conn, $weekAppointmentsQuery);
$weekAppointments = mysqli_fetch_assoc($weekAppointmentsResult)['count'] ?? 0;


$currentMonth = date('Y-m');
$monthAppointmentsQuery = "SELECT COUNT(*) AS count FROM appointment WHERE DATE_FORMAT(ap_date, '%Y-%m') = '$currentMonth'";
$monthAppointmentsResult = mysqli_query($conn, $monthAppointmentsQuery);
$monthAppointments = mysqli_fetch_assoc($monthAppointmentsResult)['count'] ?? 0;


$patientsQuery = "SELECT COUNT(*) AS count FROM patient";
$patientsResult = mysqli_query($conn, $patientsQuery);
$patients = mysqli_fetch_assoc($patientsResult)['count'] ?? 0;

 
$doctorsQuery = "SELECT COUNT(*) AS count FROM doctor";
$doctorsResult = mysqli_query($conn, $doctorsQuery);
$doctors = mysqli_fetch_assoc($doctorsResult)['count'] ?? 0;

 
$pendingQuery = "SELECT COUNT(*) AS count FROM appointment WHERE status = 'Pending'";
$pendingResult = mysqli_query($conn, $pendingQuery);
$pending = mysqli_fetch_assoc($pendingResult)['count'] ?? 0;

 
$upcomingAppointmentsQuery = "SELECT a.ap_date, a.ap_time, CONCAT(p_firstname, ' ', p_lastname) AS full_name, docname AS doctor_name FROM appointment a JOIN patient p ON a.p_id = p.p_id JOIN doctor d ON a.docid = d.docid WHERE a.ap_date >= CURDATE() ORDER BY a.ap_date, a.ap_time LIMIT 5";
$upcomingAppointmentsResult = mysqli_query($conn, $upcomingAppointmentsQuery);


$doctorsListQuery = "SELECT docname, degree FROM doctor LIMIT 2";
$doctorsListResult = mysqli_query($conn, $doctorsListQuery);

$dailyAppointmentsQuery = "
    SELECT ap_date, COUNT(*) AS total 
    FROM appointment 
    WHERE ap_date >= CURDATE() - INTERVAL 6 DAY 
    GROUP BY ap_date
    ORDER BY ap_date
";
$dailyAppointmentsResult = mysqli_query($conn, $dailyAppointmentsQuery);

$labels = [];
$data = [];

while ($row = mysqli_fetch_assoc($dailyAppointmentsResult)) {
    $labels[] = date('M j', strtotime($row['ap_date']));  
    $data[] = (int) $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-start mb-4">
      <div>
        <h2 class="fw-bold">Welcome <?php echo htmlspecialchars($adminName); ?></h2>
        <p class="text-muted">All systems are running smoothly! You have <a href="#" class="text-primary text-decoration-none fw-semibold">3 unread alerts!</a></p>
      </div>
      <div>
            <div class="text-end" style="font-size: 0.95rem; color: #6c757d;">
                <strong>Today’s Date:</strong> <?= date('F j, Y') ?>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <div class="weather-card p-4 h-100 rounded shadow-sm position-relative overflow-hidden" style="background-color: #eaf3ff; height: 250px;">
         
          <div>
            <div class="fs-1 fw-bold">☀️ 31°C</div>
            <div class="text-muted">Japan, Osaka</div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="row g-4">
          <div class="col-6">
            <div class="stat-box text-white p-4 h-100" style="background-color: #709dff;">
              <div class="fs-6">Today's Appointments</div>
              <div class="fs-3 fw-bold"><?php echo $todayAppointments; ?></div>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-box text-white p-4 h-100" style="background-color: #40408a;">
              <div class="fs-6">This Week Appointments</div>
              <div class="fs-3 fw-bold"><?php echo $weekAppointments?></div>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-box text-white p-4  h-100" style="background-color: #7f75f0;">
              <div class="fs-6">Total Patients</div>
              <div class="fs-3 fw-bold"><?php echo $patients; ?></div>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-box text-white p-4 h-100" style="background-color: #f1646c;">
              <div class="fs-6">Total Doctors</div>
              <div class="fs-3 fw-bold"><?php echo $doctors; ?></div>
            </div>
          </div>
          <div class="col-12">
            <div class="stat-box text-white p-4 h-100" style="background-color:rgb(169, 124, 238);">
              <div class="fs-6">Pending Appointments 
                 <div class="fs-3 fw-bold"><?php echo $pending; ?>
              </div>
              <div class="fs-6">Waiting for confirmation</div>
       
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-white">Patient Total (Chart)</div>
                    <div class="card-body">
                        <canvas id="linegraph"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-white">Patients In (ICU vs OPD)</div>
                    <div class="card-body">
                        <canvas id="bargraph"></canvas>
                    </div>
                </div>
            </div>
        </div>

         <div class="row">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-header bg-white">Upcoming Appointments</div>
                    <div class="card-body">
                        <ul class="list-group">
                        <?php while ($row = mysqli_fetch_assoc($upcomingAppointmentsResult)) : ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= htmlspecialchars($row['full_name']) ?> with Dr. <?= htmlspecialchars($row['doctor_name']) ?> at <?= htmlspecialchars(date("g:i A", strtotime($row['ap_time']))) ?> on <?= htmlspecialchars(date("M j", strtotime($row['ap_date']))) ?>
                                 <a href="appointment.php">
                                <button class="btn btn-outline-primary btn-sm">View</button></a>
                            </li>
                        <?php endwhile; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-header bg-white">Doctors</div>
                    <div class="card-body">
                        <ul class="list-group">
                        <?php while ($doc = mysqli_fetch_assoc($doctorsListResult)) : ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= htmlspecialchars($doc['docname']) ?>
                                <?= htmlspecialchars($doc['degree']) ?>
                                <span class="badge badge-<?= $statusClass ?>"><?= $doc['status'] ?></span>
                            </li>
                        <?php endwhile; ?>
                        </ul>
                        <div class="text-center mt-2">
                            <a href="doctors.php" class="btn btn-outline-secondary btn-sm">More Doctors</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const lineCtx = document.getElementById('linegraph').getContext('2d');
    const lineChart = new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Daily Appointments',
                data: <?= json_encode($data) ?>,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
        const barCtx = document.getElementById('bargraph').getContext('2d');
        const barChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
                datasets: [
                    {
                        label: 'ICU',
                        data: [10, 20, 15, 25, 30],
                        backgroundColor: 'rgba(54, 162, 235, 0.5)'
                    },
                    {
                        label: 'OPD',
                        data: [40, 45, 50, 55, 60],
                        backgroundColor: 'rgba(255, 206, 86, 0.5)'
                    }
                ]
            }
        });
    </script>
</body>
</html>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
