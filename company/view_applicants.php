<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$job_id = $_GET['id'];

$q = mysqli_query($conn, "SELECT applications.*, jobseekers.name, jobseekers.email, jobseekers.phone, jobseekers.cv
                          FROM applications 
                          JOIN jobseekers ON jobseekers.id = applications.jobseeker_id
                          WHERE job_id=$job_id");
?>

<div class="container">

    <h2>Applicants</h2>

    <?php while ($a = mysqli_fetch_assoc($q)): ?>

        <div class="card">
            <h3><?= $a['name'] ?></h3>
            <p>Email: <?= $a['email'] ?></p>
            <p>Phone: <?= $a['phone'] ?></p>
            <p style="margin-top:10px;"><strong>Message:</strong> <?= $a['message'] ?></p>

            <?php if (!empty($a['cv'])): ?>
                <a href="/jobseek/uploads/cv/<?= $a['cv']; ?>" 
                   target="_blank" 
                   class="btn btn-primary">
                   View CV
                </a>
            <?php else: ?>
                <span>No CV uploaded</span>
            <?php endif; ?>
        </div>

    <?php endwhile; ?>

</div>

<?php include "../includes/footer.php"; ?>
