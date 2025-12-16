<?php
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

$role = isset($_POST['role']) ? $_POST['role'] : 'jobseeker';
$email = isset($_POST['email']) ? mysqli_real_escape_string($conn, trim($_POST['email'])) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

function validateName($name){ return preg_match("/^[A-Za-z ]{2,50}$/", $name); }
function validatePhone($phone){ return preg_match("/^[0-9]{7,15}$/", $phone); }
function validateCompanyName($name){ return preg_match("/^[A-Za-z0-9 ]{2,100}$/", $name); }

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email.");
}
if (strlen($password) < 6) {
    die("Password must be at least 6 characters.");
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

if ($role === 'jobseeker') {
    $name = isset($_POST['name']) ? mysqli_real_escape_string($conn, trim($_POST['name'])) : '';
    $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, trim($_POST['phone'])) : '';

    if (!validateName($name)) die("Invalid name format.");
    if (!validatePhone($phone)) die("Invalid phone format.");

    // check duplicate email
    $chk = mysqli_query($conn, "SELECT id FROM jobseekers WHERE email='$email' LIMIT 1");
    if (mysqli_num_rows($chk) > 0) die("Email already registered.");

    $sql = "INSERT INTO jobseekers (name, email, phone, password)
            VALUES ('$name', '$email', '$phone', '$passwordHash')";
    if (mysqli_query($conn, $sql)) {
        header("Location: login.php?registered=1");
        exit;
    } else {
        die("Database error: " . mysqli_error($conn));
    }
}
elseif ($role === 'company') {
    $cname = isset($_POST['cname']) ? mysqli_real_escape_string($conn, trim($_POST['cname'])) : '';
    $location = isset($_POST['location']) ? mysqli_real_escape_string($conn, trim($_POST['location'])) : '';

    if (!validateCompanyName($cname)) die("Invalid company name.");
    if (empty($location)) die("Location required.");

    // check duplicate email
    $chk = mysqli_query($conn, "SELECT id FROM companies WHERE email='$email' LIMIT 1");
    if (mysqli_num_rows($chk) > 0) die("Email already registered.");

    $sql = "INSERT INTO companies (cname, email, location, password, status)
            VALUES ('$cname', '$email', '$location', '$passwordHash', 'Pending')";
    if (mysqli_query($conn, $sql)) {
        echo "Company registered. Await admin approval.";
        // or redirect to a confirmation page
        exit;
    } else {
        die("Database error: " . mysqli_error($conn));
    }
}
else {
    die("Unknown registration role.");
}
