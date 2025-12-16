<?php
session_start();
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

$role = isset($_POST['role']) ? $_POST['role'] : 'jobseeker';
$email = isset($_POST['email']) ? mysqli_real_escape_string($conn, trim($_POST['email'])) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format.");
}
if (strlen($password) < 6) {
    die("Password too short.");
}

if ($role === 'jobseeker') {
    $res = mysqli_query($conn, "SELECT * FROM jobseekers WHERE email='$email' LIMIT 1");
    $user = mysqli_fetch_assoc($res);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['jobseeker_id'] = $user['id'];
        header("Location: /jobseek/jobseeker/dashboard.php");
        exit;
    } else {
        die("Invalid jobseeker credentials.");
    }
}
elseif ($role === 'company') {
    $res = mysqli_query($conn, "SELECT * FROM companies WHERE email='$email' LIMIT 1");
    $comp = mysqli_fetch_assoc($res);
    if ($comp && password_verify($password, $comp['password'])) {
        // optionally check approved status
        if (isset($comp['status']) && strtolower($comp['status']) !== 'approved') {
            die("Company account not approved yet.");
        }
        $_SESSION['company_id'] = $comp['id'];
        header("Location: /jobseek/company/dashboard.php");
        exit;
    } else {
        die("Invalid company credentials.");
    }
}
elseif ($role === 'admin') {

    $query = "SELECT * FROM admin WHERE email='$email' LIMIT 1";
    $res = mysqli_query($conn, $query);

    if (!$res) {
        die("SQL ERROR: " . mysqli_error($conn));
    }

    $adm = mysqli_fetch_assoc($res);

    if (!$adm) {
        die("ADMIN NOT FOUND");
    }

    // PLAIN TEXT login (no hash)
    if ($password === $adm['password']) {
        $_SESSION['admin_id'] = $adm['id'];
        header("Location: /jobseek/admin/dashboard.php");
        exit;
    } else {
        die("Invalid admin credentials.");
    }
}





else {
    die("Unknown role.");
}
