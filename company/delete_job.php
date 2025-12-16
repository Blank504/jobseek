<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['company_id'])) {
    header("Location: ../auth/login.php");
}

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM jobs WHERE id=$id");

echo "<script>alert('Job Deleted'); window.location='view_jobs.php';</script>";
?>
