<?php
session_start();
if (!isset($_SESSION['jobseeker_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$id = $_SESSION['jobseeker_id'];

$q = mysqli_query($conn, "SELECT applications.*, jobs.title, jobs.location 
                          FROM applications
                          JOIN jobs ON jobs.id = applications.job_id
                          WHERE jobseeker_id=$id
                          ORDER BY applications.id DESC");
?>

<div class="container">

    <h2>Jobs You Applied To</h2>

    <?php while ($a = mysqli_fetch_assoc($q)): ?>

        <div class="job-card">
            <h3><?= $a['title'] ?></h3>
            <p><?= $a['location'] ?></p>

            <p style="margin-top:10px;">
                <strong>Message:</strong>
                <?= $a['message'] ? $a['message'] : "<i>No message</i>" ?>
            </p>
        </div>

    <?php endwhile; ?>

</div>

<?php include "../includes/footer.php"; ?>
