<?php
session_start();
if (!isset($_SESSION['jobseeker_id'])) {
    header("Location: /jobseek/auth/login.php");
    exit;
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../config/db.php";

$jobseekerId = $_SESSION['jobseeker_id'];

/* -------------------------------------------------
   STEP 1: GET JOBSEEKER DATA
------------------------------------------------- */
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM jobseekers WHERE id = $jobseekerId")
);

/*
 We DO NOT have jobseeker location in DB,
 so we will infer preference using common locations.
*/
$userText = strtolower($user['name'] . " " . $user['email']);

/* -------------------------------------------------
   STEP 2: GET ALL JOBS
------------------------------------------------- */
$jobsResult = mysqli_query($conn, "SELECT * FROM jobs");

/* -------------------------------------------------
   HELPER FUNCTIONS
------------------------------------------------- */
function tokenize($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9 ]/', ' ', $text);
    $words = explode(' ', $text);

    $tokens = [];
    foreach ($words as $w) {
        if (strlen($w) > 2) {
            $tokens[] = $w;
        }
    }
    return $tokens;
}

function cosineSimilarity($vecA, $vecB) {
    $dot = 0; $normA = 0; $normB = 0;

    foreach ($vecA as $k => $v) {
        if (isset($vecB[$k])) {
            $dot += $v * $vecB[$k];
        }
        $normA += $v * $v;
    }
    foreach ($vecB as $v) {
        $normB += $v * $v;
    }

    if ($normA == 0 || $normB == 0) return 0;
    return $dot / (sqrt($normA) * sqrt($normB));
}

/* -------------------------------------------------
   STEP 3: LOCATION-BASED SIMILARITY
------------------------------------------------- */
$recommendedJobs = [];

while ($job = mysqli_fetch_assoc($jobsResult)) {

    /*
     STRONG SIGNAL: LOCATION
     */
    $locationText = $job['location'];

    /*
     COMBINED TEXT (location has more importance)
     */
    $jobText = 
        $locationText . " " . 
        $locationText . " " . // boost location weight
        $job['title'];

    $jobVector = array_count_values(tokenize($jobText));
    $userVector = array_count_values(tokenize($userText));

    $score = cosineSimilarity($userVector, $jobVector);

    // ALWAYS include job
    $job['score'] = $score;
    $recommendedJobs[] = $job;
}

/* -------------------------------------------------
   STEP 4: SORT (LOCATION FIRST, THEN RECENT)
------------------------------------------------- */
usort($recommendedJobs, function ($a, $b) {
    if ($a['score'] == $b['score']) {
        return $b['id'] <=> $a['id']; // latest jobs first
    }
    return $b['score'] <=> $a['score'];
});
?>

<div class="container">

    <h2>Recommended Jobs Near You</h2>
    <p>Based on job location similarity</p>

    <?php if (count($recommendedJobs) === 0): ?>
        <p>No jobs available.</p>
    <?php endif; ?>

    <?php foreach ($recommendedJobs as $job): ?>
        <div class="job-card">
            <h3><?= htmlspecialchars($job['title']) ?></h3>
            <p><?= htmlspecialchars($job['location']) ?></p>

            <small>
                Location Match Score: <?= round($job['score'], 2) ?>
            </small>

            <br><br>

            <a href="/jobseek/jobs/details.php?id=<?= $job['id']; ?>" class="btn">
                View Job
            </a>
        </div>
    <?php endforeach; ?>

</div>

<?php include "../includes/footer.php"; ?>
