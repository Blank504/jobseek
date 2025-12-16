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
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jobseekers WHERE id=$id"));

function validateName($name) { return preg_match("/^[A-Za-z ]{2,50}$/", $name); }
function validatePhone($p) { return preg_match("/^[0-9]{7,15}$/", $p); }
?>

<div class="container">

    <div class="card" style="max-width:600px;margin:auto;">
        <h2>Edit Profile</h2>

        <form action="" method="POST">

            <label>Full Name</label>
            <input type="text" name="name" value="<?= $user['name'] ?>" required
                   pattern="[A-Za-z ]{2,50}"
                   title="Letters & spaces only (2–50)">

            <label>Email (Read-only)</label>
            <input type="email" value="<?= $user['email'] ?>" readonly>

            <label>Phone</label>
            <input type="text" name="phone" value="<?= $user['phone'] ?>" required
                   pattern="[0-9]{7,15}"
                   title="Digits only (7–15)">

            <button type="submit">Update Profile</button>
        </form>
    </div>

</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $phone = $_POST['phone'];

    if (!validateName($name)) die("Invalid name format.");
    if (!validatePhone($phone)) die("Invalid phone number.");

    mysqli_query($conn, "UPDATE jobseekers SET 
                         name='$name',
                         phone='$phone'
                         WHERE id=$id");

    echo "<script>alert('Profile updated!'); window.location='dashboard.php';</script>";
}

include "../includes/footer.php";
?>
