<?php
include("../config/db.php");

$id = $_GET['id'];
mysqli_query($conn, "UPDATE company SET status='approved' WHERE id=$id");

echo "<script>alert('Company Approved'); window.location='approve_company.php';</script>";
?>
