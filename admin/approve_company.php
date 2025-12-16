<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    die("Unauthorized.");
}

include "../config/db.php";

$id = intval($_GET['id']);

mysqli_query($conn, "UPDATE companies SET status='Approved' WHERE id=$id");

header("Location: companies.php");
exit;
