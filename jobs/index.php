<?php
session_start();
include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

// Job search handler
$keyword = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

$sql = "SELECT jobs.*, companies.cname 
        FROM jobs 
        JOIN companies ON companies.id = jobs.company_id 
        WHERE jobs.title LIKE '%$keyword%' 
        OR jobs.location LIKE '%$keyword%' 
        OR companies.cname LIKE '%$keyword%'
        ORDER BY jobs.id DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container">

    <h2>Available Jobs</h2>

    <form method="GET" style="margin:20px 0;">
        <input 
            type="text" 
            name="search" 
            placeholder="Search jobs, companies, locations..." 
            value="<?= $keyword ?>"
            style="padding:12px; width:80%; border-radius:10px; border:1px solid #ccc;"
        >
        <button class="btn" style="margin-left:10px;">Search</button>
    </form>

    <?php if (mysqli_num_rows($result) === 0): ?>
        <div class="card">
            <p>No jobs found matching your search.</p>
        </div>
    <?php endif; ?>

    <?php while ($job = mysqli_fetch_assoc($result)): ?>
        <div class="job-card">

            <h3><?= $job['title'] ?></h3>
            <p>
                <strong><?= $job['cname'] ?></strong>  
                • <?= $job['location'] ?>  
                • <?= $job['type'] ?>
            </p>

            <p style="margin-top:5px;">
                <strong>Salary:</strong> <?= $job['salary'] ?>
            </p>

            <a href="details.php?id=<?= $job['id'] ?>" class="btn" style="margin-top:10px;">
                View Details
            </a>

        </div>
    <?php endwhile; ?>

</div>

<?php include "../includes/footer.php"; ?>
