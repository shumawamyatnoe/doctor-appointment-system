<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
 $currentPage = $_GET['page'] ?? '';
include("../db.php");


$userName = "Guest";
$userEmail = "Unknown"; 
if (isset($_SESSION["usertype"]) && $_SESSION["usertype"] === 'p' && isset($_SESSION["p_id"])) {
    $p_id = $_SESSION["p_id"];

    $query = $conn->prepare("SELECT CONCAT(p_firstname, ' ', p_lastname) AS full_name, p_email FROM patient WHERE p_id = ?");
    $query->bind_param("i", $p_id);
    $query->execute();
    $result = $query->get_result();

    if ($row = $result->fetch_assoc()) {
        $userName = $row["full_name"];
        $userEmail = $row["p_email"];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admincontainer">
        <div class="adminleft">   
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px">
                                    <img src="../images/user.png" alt="Profile Image" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo htmlspecialchars($userName); ?></p>
                                    <p class="profile-subtitle"><?php echo htmlspecialchars($userEmail); ?></p>
                                </td>
                                <tr>
                                <td colspan="2">
                                <a href="../logout.php" class="logout-btn">
                                    Log out
                                </a>
                                </td>
                            </tr>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-home
                    <?= ($currentPage === 'dashboard.php') ? 'active' : '' ?>">
                        <a href="profile.php?page=dashboard.php" class="non-style-link-menu">
                            <div><p class="menu-text"><i class="fa-solid fa-chart-line fa-lg"></i>Dashboard</p></div>
                        </a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-home
                    <?= ($currentPage === 'home.php') ? 'active' : '' ?>">
                        <a href="../../bloominggarden_doc/index.php?page=home.php" class="non-style-link-menu">
                            <div><p class="menu-text"><i class="fa-regular fa-paper-plane fa-lg"></i> Home</p></div>
                        </a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appointment
                    <?= ($currentPage === 'doctors.php') ? 'active' : '' ?>">                      
                    <a href="../../bloominggarden_doc/finddoc.php" class="non-style-link-menu">
                        <div>
                            <div><p class="menu-text"><i class="fa-regular fa-calendar fa-lg"></i>  Book appointment</p></div>
                        </a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appointment
                    <?= ($currentPage === 'myappointment.php') ? 'active' : '' ?>">
                        <a href="profile.php?page=myappointment.php" class="non-style-link-menu">
                            <div><p class="menu-text"><i class="fa-regular fa-calendar-check fa-lg"></i>  My appointments</p></div>
                        </a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-settings
                    <?= ($currentPage === 'settings.php') ? 'active' : '' ?>">
                        <a href="profile.php?page=settings.php" class="non-style-link-menu">
                            <div><p class="menu-text"><i class="fa-solid fa-bars fa-lg"></i> Settings</p></div>
                        </a>
                    </td>
                </tr>
            </table>
        </div>

        <div class="adminright">
            <?php 
            $allowedPages = ['dashboard.php','profile.php', 'booking.php','myappointment.php', 'review.php', 'settings.php'];
            $page = $_GET["page"] ?? $_SESSION["page"] ?? 'dashboard.php';  

            if (in_array($page, $allowedPages)) {
                include $page;  
                $_SESSION["page"] = $page; 
            } 
            ?>
        </div>
    </div>
</body>
</html>

