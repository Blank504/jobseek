<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$q = mysqli_query($conn, "SELECT * FROM companies ORDER BY id DESC");
?>

<div class="container">
    <h2>Manage Companies</h2>

    <div class="card">

        <table style="width:100%; border-collapse:collapse;">
            <tr style="background:#eee;">
                <th style="padding:10px;">Company</th>
                <th>Email</th>
                <th>Location</th>
                <th>Status</th>
                <th style="padding:10px;">Action</th>
            </tr>

            <?php while ($c = mysqli_fetch_assoc($q)): ?>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px;"><?= $c['cname'] ?></td>
                    <td><?= $c['email'] ?></td>
                    <td><?= $c['location'] ?></td>
                    <td><?= $c['status'] ?></td>

                    <td style="padding:10px;">
                        <?php if ($c['status'] === "Pending"): ?>
                            <a href="approve_company.php?id=<?= $c['id'] ?>" class="btn">Approve</a>
                            <a href="reject.php?id=<?= $c['id'] ?>" class="btn" style="background:red;">Reject</a>
                        <?php else: ?>
                            <a href="delete_company.php?id=<?= $c['id'] ?>" class="btn" style="background:red;">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>

        </table>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
