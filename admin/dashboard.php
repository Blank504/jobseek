<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

// COUNT RECORDS
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM jobseekers"))['total'];
$totalCompanies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM companies"))['total'];
$totalJobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM jobs"))['total'];
$totalApplications = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM applications"))['total'];
?>

<div class="container">

    <h2>Admin Dashboard</h2>

    <div class="card" style="margin-top:20px;">
        <h3>Platform Statistics</h3>

        <p><strong>Total Jobseekers:</strong> <?= $totalUsers ?></p>
        <p><strong>Total Companies:</strong> <?= $totalCompanies ?></p>
        <p><strong>Total Jobs Posted:</strong> <?= $totalJobs ?></p>
        <p><strong>Total Applications:</strong> <?= $totalApplications ?></p>
    </div>

    <div style="margin-top:20px;">
        <a href="users.php" class="btn">Manage Users</a>
        <a href="companies.php" class="btn">Manage Companies</a>
        <a href="jobs.php" class="btn">Manage Jobs</a>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
