<div class="navbar">
    <div class="nav-left">
        <h2>JobSeek</h2>
    </div>

    <div class="nav-links">
        <a href="/jobseek/index.php">Home</a>
        <a href="/jobseek/jobs/index.php">Jobs</a>

        <?php if (isset($_SESSION['jobseeker_id'])): ?>
            <a href="/jobseek/jobseeker/dashboard.php">Dashboard</a>
            <a href="/jobseek/logout.php" class="btn">Logout</a>

        <?php elseif (isset($_SESSION['company_id'])): ?>
            <a href="/jobseek/company/dashboard.php">Company Panel</a>
            <a href="/jobseek/logout.php" class="btn">Logout</a>

        <?php elseif (isset($_SESSION['admin_id'])): ?>
            <a href="/jobseek/admin/dashboard.php">Admin</a>
            <a href="/jobseek/logout.php" class="btn">Logout</a>

        <?php else: ?>
            <a href="/jobseek/auth/login.php">Login</a>
            <a href="/jobseek/auth/register.php" class="btn">Register</a>
        <?php endif; ?>
    </div>
</div>
