<?php
session_start();
include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$id = $_GET['id'];

$sql = "SELECT jobs.*, companies.cname 
        FROM jobs 
        JOIN companies ON companies.id = jobs.company_id
        WHERE jobs.id = $id";

$job = mysqli_fetch_assoc(mysqli_query($conn, $sql));

if (!$job) {
    die("Job not found.");
}
?>

<div class="container">

    <div class="card">
        <h2><?= $job['title'] ?></h2>

        <p style="margin-top:5px;">
            <strong>Company:</strong> <?= $job['cname'] ?><br>
            <strong>Location:</strong> <?= $job['location'] ?><br>
            <strong>Type:</strong> <?= $job['type'] ?><br>
            <strong>Salary:</strong> <?= $job['salary'] ?>
        </p>

        <hr style="margin:20px 0;">

        <h3>Description</h3>
        <p><?= nl2br($job['description']) ?></p>

        <?php if (isset($_SESSION['jobseeker_id'])): ?>
            <a href="/jobseek/jobseeker/apply_job.php?id=<?= $job['id'] ?>" 
               class="btn" 
               style="margin-top:20px;">
               Apply Now
            </a>
        <?php elseif (isset($_SESSION['company_id'])): ?>
            <p style="margin-top:20px; color:#777;">Companies can't apply to jobs.</p>
        <?php else: ?>
            <a href="/jobseek/auth/login.php" class="btn" style="margin-top:20px;">
                Login to Apply
            </a>
        <?php endif; ?>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
