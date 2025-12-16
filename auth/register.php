<?php
session_start();
include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container">
  <div class="card" style="max-width:640px;margin:auto;margin-top:40px;">
    <h2 style="text-align:center;margin-bottom:18px;">Register</h2>

    <form action="register_process.php" method="POST">

      <label>Register as</label>
      <select name="role" required>
        <option value="jobseeker">Jobseeker</option>
        <option value="company">Company</option>
      </select>

      <!-- Common fields -->
      <label style="margin-top:10px;">Email</label>
      <input type="email" name="email" required>

      <label>Password</label>
      <input type="password" name="password" required minlength="6">

      <!-- Jobseeker specific -->
      <div id="jobseeker-fields" style="margin-top:10px;">
        <label>Full Name</label>
        <input type="text" name="name" pattern="[A-Za-z ]{2,50}" title="Letters and spaces only" >

        <label>Phone</label>
        <input type="text" name="phone" pattern="[0-9]{7,15}" title="Digits only (7-15)">
      </div>

      <!-- Company specific -->
      <div id="company-fields" style="display:none;margin-top:10px;">
        <label>Company Name</label>
        <input type="text" name="cname" pattern="[A-Za-z0-9 ]{2,100}" title="No special characters">
        
        <label>Location</label>
        <input type="text" name="location">
      </div>

      <button type="submit" class="btn" style="margin-top:12px;">Register</button>

      <p style="text-align:center;margin-top:14px;color:var(--muted);">
        Already registered?
        <a href="login.php">Login</a>
      </p>
    </form>
  </div>
</div>

<script>
// simple client-side toggling of fields
const roleSelect = document.querySelector('select[name="role"]');
const jsFields = document.getElementById('jobseeker-fields');
const cFields = document.getElementById('company-fields');

function toggleFields() {
  if (!roleSelect) return;
  if (roleSelect.value === 'company') {
    cFields.style.display = 'block';
    jsFields.style.display = 'none';
  } else {
    cFields.style.display = 'none';
    jsFields.style.display = 'block';
  }
}
roleSelect.addEventListener('change', toggleFields);
toggleFields();
</script>

<?php include "../includes/footer.php"; ?>
