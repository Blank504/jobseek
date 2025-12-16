<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$q = mysqli_query($conn, "SELECT * FROM jobseekers ORDER BY id DESC");
?>

<div class="container">

    <h2>Manage Jobseekers</h2>

    <div class="card" style="margin-top:20px;">

        <table style="width:100%; border-collapse:collapse;">
            <tr style="background:#eee;">
                <th style="padding:10px;">Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th style="padding:10px;">Action</th>
            </tr>

            <?php while ($u = mysqli_fetch_assoc($q)): ?>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px;"><?= $u['name'] ?></td>
                    <td><?= $u['email'] ?></td>
                    <td><?= $u['phone'] ?></td>
                    <td style="padding:10px;">
                        <a href="delete_user.php?id=<?= $u['id'] ?>" 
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
