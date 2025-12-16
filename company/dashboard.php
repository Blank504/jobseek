<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$company_id = $_SESSION['company_id'];

$jobs = mysqli_query($conn, "SELECT COUNT(*) AS total FROM jobs WHERE company_id=$company_id");
$apps = mysqli_query($conn, "SELECT COUNT(*) AS total 
                             FROM applications 
                             WHERE company_id=$company_id");

$totalJobs = mysqli_fetch_assoc($jobs)['total'];
$totalApplicants = mysqli_fetch_assoc($apps)['total'];
?>

<div class="container">

    <h2>Company Dashboard</h2>

    <div class="card" style="margin-top:20px;">
        <h3>Welcome</h3>
        <p>You can manage your job postings and applicants here.</p>
    </div>

    <div class="card">
        <h3>Stats</h3>
        <p><strong>Total Jobs:</strong> <?= $totalJobs ?></p>
        <p><strong>Total Applicants:</strong> <?= $totalApplicants ?></p>
    </div>

    <a href="post_job.php" class="btn" style="margin-top:10px; display:inline-block;">+ Post New Job</a>
    <a href="view_jobs.php" class="btn" style="margin-top:10px; display:inline-block;">+ View jobs</a>

</div>

<?php include "../includes/footer.php"; ?>
