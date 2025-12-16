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

$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM jobseekers WHERE id=$id")
);

$appCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM applications WHERE jobseeker_id=$id")
)['total'];
?>

<div class="container">

    <h2>Jobseeker Dashboard</h2>

    <div class="card" style="margin-top:20px;">
        <h3>Welcome, <?= $user['name'] ?></h3>
        <p>Email: <?= $user['email'] ?></p>
    </div>

    <div class="card">
        <h3>Your Stats</h3>
        <p><strong>Applied Jobs:</strong> <?= $appCount ?></p>
    </div>
<a class="btn" href="/jobseek/jobseeker/recommend.php">View Recommended Jobs</a>

<a href="upload_cv.php" class="btn">Upload CV </a>

    <a href="applied_jobs.php" class="btn" style="margin-right:10px;">View Applied Jobs</a>
    <a href="profile.php" class="btn">Edit Profile</a>

</div>

<?php include "../includes/footer.php"; ?>
