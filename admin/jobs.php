<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$q = mysqli_query($conn, 
"SELECT jobs.*, companies.cname 
 FROM jobs 
 JOIN companies ON companies.id = jobs.company_id
 ORDER BY jobs.id DESC");
?>

<div class="container">

    <h2>Manage Jobs</h2>

    <div class="card">

        <table style="width:100%; border-collapse:collapse;">
            <tr style="background:#eee;">
                <th style="padding:10px;">Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Type</th>
                <th style="padding:10px;">Action</th>
            </tr>

            <?php while ($job = mysqli_fetch_assoc($q)): ?>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px;"><?= $job['title'] ?></td>
                    <td><?= $job['cname'] ?></td>
                    <td><?= $job['location'] ?></td>
                    <td><?= $job['type'] ?></td>

                    <td style="padding:10px;">
                        <a href="delete_job.php?id=<?= $job['id'] ?>" 
                           class="btn" 
                           style="background:red;">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>

        </table>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
