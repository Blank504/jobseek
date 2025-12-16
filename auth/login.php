<?php
session_start();
include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container">
  <div class="card" style="max-width:520px;margin:auto;margin-top:40px;">
    <h2 style="text-align:center;margin-bottom:18px;">Login</h2>

    <form action="login_process.php" method="POST">

      <label>Login as</label>
      <select name="role" required>
        <option value="jobseeker">Jobseeker</option>
        <option value="company">Company</option>
        <option value="admin">Admin</option>
      </select>

      <label style="margin-top:10px;">Email</label>
      <input type="email" name="email" required>

      <label>Password</label>
      <input type="password" name="password" required minlength="6">

      <button type="submit" class="btn" style="margin-top:12px;">Login</button>

      <p style="text-align:center;margin-top:14px;color:var(--muted);">
        Don't have an account?
        <a href="register.php">Register</a>
      </p>
    </form>
  </div>
</div>

<?php include "../includes/footer.php"; ?>
