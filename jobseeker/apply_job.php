<?php
session_start();
if (!isset($_SESSION['jobseeker_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$job_id = $_GET['id'];
$user_id = $_SESSION['jobseeker_id'];

$job = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jobs WHERE id=$job_id"));
?>

<div class="container">

    <div class="card" style="max-width:600px;margin:auto;">
        <h2>Apply for: <?= $job['title'] ?></h2>

        <form action="" method="POST">

            <label>Message (optional)</label>
            <textarea name="message" placeholder="Tell the employer something..."></textarea>

            <button type="submit">Submit Application</button>
        </form>
    </div>

</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    // prevent duplicate applications
    $check = mysqli_query($conn, "SELECT * FROM applications 
                                  WHERE job_id=$job_id 
                                  AND jobseeker_id=$user_id");

    if (mysqli_num_rows($check) > 0) {
        die("<script>alert('Already applied!'); window.location='/jobseek/jobs/details.php?id=$job_id';</script>");
    }

    mysqli_query($conn, "INSERT INTO applications (job_id, jobseeker_id, company_id, message)
                         VALUES ($job_id, $user_id, {$job['company_id']}, '$msg')");

    echo "<script>alert('Application sent!'); window.location='/jobseek/jobseeker/applied_jobs.php';</script>";
}
?>

<?php include "../includes/footer.php"; ?>
