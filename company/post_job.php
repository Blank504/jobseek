<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

function validateTitle($title) {
    return preg_match("/^[A-Za-z0-9 ]{2,100}$/", $title);
}
?>

<div class="container">

    <div class="card" style="max-width:600px; margin:auto;">
        <h2 style="text-align:center;">Post a Job</h2>

        <form action="post_job.php" method="POST">

            <label>Job Title</label>
            <input type="text" name="title" required
                   pattern="[A-Za-z0-9 ]{2,100}"
                   title="Job title cannot contain symbols">

            <label>Location</label>
            <input type="text" name="location" required>

            <label>Salary</label>
            <input type="number" name="salary" required min="0">

            <label>Job Type</label>
            <select name="type" required>
                <option value="">Select Type</option>
                <option>Full Time</option>
                <option>Part Time</option>
                <option>Internship</option>
            </select>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <button type="submit">Post Job</button>
        </form>
    </div>

</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cid = $_SESSION['company_id'];
    $title = $_POST['title'];
    $loc = $_POST['location'];
    $salary = $_POST['salary'];
    $type = $_POST['type'];
    $desc = $_POST['description'];

    if (!validateTitle($title)) {
        die("Invalid job title.");
    }

    if (!is_numeric($salary)) {
        die("Salary must be numeric.");
    }

    $sql = "INSERT INTO jobs (company_id,title,location,salary,type,description)
            VALUES ('$cid','$title','$loc','$salary','$type','$desc')";

    mysqli_query($conn, $sql);

    echo "<script>alert('Job posted successfully!'); window.location='view_jobs.php';</script>";
}

include "../includes/footer.php";
?>
