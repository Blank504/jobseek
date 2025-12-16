<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    die("Unauthorized.");
}

include "../config/db.php";

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM jobseekers WHERE id=$id");

header("Location: users.php");
exit;
