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
$msg = "";

// Get old CV file
$getCV = mysqli_query($conn, "SELECT cv FROM jobseekers WHERE id=$id");
$userData = mysqli_fetch_assoc($getCV);
$oldFile = $userData['cv'] ?? "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== 0) {
        $msg = "Please choose a file.";
    } else {

        $allowed = ['pdf', 'doc', 'docx'];
        $fileName = $_FILES['cv']['name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $msg = "Only PDF, DOC, DOCX allowed.";
        } else {

            // Create folder if not exists
            if (!is_dir("../uploads/cv/")) {
                mkdir("../uploads/cv/", 0777, true);
            }

            // New file name
            $newName = "cv_" . $id . "_" . time() . "." . $ext;
            $dest = "../uploads/cv/" . $newName;

            // Remove old CV if exists
            if (!empty($oldFile) && file_exists("../uploads/cv/" . $oldFile)) {
                unlink("../uploads/cv/" . $oldFile);
            }

            // Upload new file
            if (move_uploaded_file($_FILES['cv']['tmp_name'], $dest)) {
                mysqli_query($conn, "UPDATE jobseekers SET cv='$newName' WHERE id=$id");
                $msg = "CV uploaded successfully!";
                $oldFile = $newName; // Update for button display
            } else {
                $msg = "Upload failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload CV</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container" style="max-width: 600px; margin: auto; padding-top: 40px;">

    <h2>Upload Your CV</h2>

    <?php if ($msg): ?>
        <div class="alert">
            <?= $msg ?>
        </div>
    <?php endif; ?>

    

    <form method="POST" enctype="multipart/form-data">

        <label>Select CV File:</label>
        <input type="file" name="cv" required class="form-control">

        <button type="submit" class="btn" style="margin-top: 10px;">
            Upload
        </button>
        <br>
        <br>
        <!-- View existing CV button -->
    <?php if (!empty($oldFile)): ?>
        <a href="/jobseek/uploads/cv/<?= $oldFile ?>" 
           target="_blank" 
           class="btn" 
           style="margin-bottom:15px; display:inline-block;">
            View My Current CV
        </a>
    <?php endif; ?>

    </form>

</div>

<?php include "../includes/footer.php"; ?>

</body>
</html>
