<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$id = $_GET['id'];
$job = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jobs WHERE id=$id"));

function validateTitle($t) {
    return preg_match("/^[A-Za-z0-9 ]{2,100}$/", $t);
}
?>

<div class="container">

    <div class="card" style="max-width:600px;margin:auto;">
        <h2>Edit Job</h2>

        <form action="" method="POST">

            <label>Job Title</label>
            <input type="text" name="title" value="<?= $job['title'] ?>" required
            pattern="[A-Za-z0-9 ]{2,100}" title="Only letters/numbers allowed">

            <label>Location</label>
            <input type="text" name="location" value="<?= $job['location'] ?>" required>

            <label>Salary</label>
            <input type="number" name="salary" value="<?= $job['salary'] ?>" required>

            <label>Type</label>
            <select name="type">
                <option <?= $job['type']=="Full Time"?"selected":"" ?>>Full Time</option>
                <option <?= $job['type']=="Part Time"?"selected":"" ?>>Part Time</option>
                <option <?= $job['type']=="Internship"?"selected":"" ?>>Internship</option>
            </select>

            <label>Description</label>
            <textarea name="description"><?= $job['description'] ?></textarea>

            <button type="submit">Update Job</button>
        </form>

    </div>

</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $t = $_POST['title'];
    $loc = $_POST['location'];
    $salary = $_POST['salary'];
    $type = $_POST['type'];
    $desc = $_POST['description'];

    if (!validateTitle($t)) die("Invalid job title.");

    $sql = "UPDATE jobs SET 
            title='$t',
            location='$loc',
            salary='$salary',
            type='$type',
            description='$desc'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    echo "<script>alert('Job Updated!'); window.location='view_jobs.php';</script>";
}

include "../includes/footer.php";
?>
