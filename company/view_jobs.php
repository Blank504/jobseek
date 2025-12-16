<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$cid = $_SESSION['company_id'];
$res = mysqli_query($conn, "SELECT * FROM jobs WHERE company_id=$cid ORDER BY id DESC");
?>

<div class="container">

    <h2>Your Posted Jobs</h2>

    <?php while ($j = mysqli_fetch_assoc($res)): ?>

        <div class="job-card">

            <h3><?= $j['title'] ?></h3>
            <p><?= $j['location'] ?> • <?= $j['type'] ?></p>
            <p><strong>Salary:</strong> <?= $j['salary'] ?></p>

            <a href="edit_job.php?id=<?= $j['id'] ?>" class="btn">Edit</a>
            <a href="delete_job.php?id=<?= $j['id'] ?>" class="btn" style="background:red;">Delete</a>
            <a href="view_applicants.php?id=<?= $j['id'] ?>" class="btn" style="background:#222;">Applicants</a>

        </div>

    <?php endwhile; ?>

</div>

<?php include "../includes/footer.php"; ?>
