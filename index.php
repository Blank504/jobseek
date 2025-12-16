<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<style>
/* Hero Section */
.hero {
  display: flex;
  justify-content: space-between;
  padding: 80px;
  gap: 10px;
}

.hero-left {
  max-width: 40%;
}

.hero-left h1 {
  font-size: 2.5rem;
  margin-bottom: 30px;
  line-height: 1.6;
}

.hero-left p {
  color: #6b7280;
  margin-bottom: 30px;
  line-height: 2;
}

.popular-jobs {
  margin-top: 10px;
  font-size: 1rem;
  color: #5187fc;
}

.popular-jobs span {
  background-color: #e0e7ff;
  padding: 5px 10px;
  border-radius: 5px;
  margin-right: 5px;
  font-size: 0.9rem;
}

.hero-right {
  max-width: 60%;
  position: relative;
}

.hero-right img {
  max-width: 100%;
  border-radius: 20px;
}


/* Responsive */
@media (max-width: 900px) {
  .hero {
    flex-direction: column-reverse;
    text-align: center;
  }

  .hero-left, .hero-right {
    max-width: 100%;
  }
}
</style>

<!-- HERO SECTION -->
<section class="hero">

  <div class="hero-left">
    <h1>Find Opportunities<br>That Fit Your Future</h1>

    <p>
      "Building a great job portal isn't always easy — so we created
      <strong>JobSeeK</strong> to make it simple for you."
    </p>

    <div class="popular-jobs">
      Popular jobs:
      <span>Frontend</span>
      <span>Database</span>
      <span>UI/UX Design</span>
      <span>Graphic Design</span>
    </div>
  </div>

  <div class="hero-right">
    <img src="/jobseek/assets/images/try1.jpg" alt="Career">
  </div>

</section>

<?php include "includes/footer.php"; ?>
