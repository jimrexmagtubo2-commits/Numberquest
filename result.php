
<?php
session_start();

if (!isset($_SESSION['difficulty'])) {
    header("Location: index.php");
    exit();
}

$score = $_SESSION['score'];
$correct = $_SESSION['correct'];
$wrong = $_SESSION['wrong'];
$lives = $_SESSION['lives'];

$completed = $correct + $wrong;

$accuracy = $completed > 0
    ? round(($correct / $completed) * 100)
    : 0;

// PERFORMANCE
if ($score >= 80) {

    $performance = "EXCELLENT!";
    $message = "Amazing! You are a math champion!";
    $emoji = "🏆";

} elseif ($score >= 50) {

    $performance = "GREAT JOB!";
    $message = "You're doing well! Keep improving!";
    $emoji = "🌟";

} else {

    $performance = "KEEP PRACTICING!";
    $message = "Every challenge is a chance to improve!";
    $emoji = "💪";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NumberQuest | Final Results</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="math-symbols" aria-hidden="true">
    <span class="symbol s1">+</span>
    <span class="symbol s2">−</span>
    <span class="symbol s3">×</span>
    <span class="symbol s4">÷</span>
    <span class="symbol s5">+</span>
    <span class="symbol s6">×</span>
    <span class="symbol s7">÷</span>
    <span class="symbol s8">−</span>
    <span class="symbol s9">×</span>
    <span class="symbol s10">+</span>
</div>

<div class="container">

    <div class="logo">NUMBER<span>QUEST</span></div>

    <div class="result-box bloom-result">

        <div class="result-emoji">
            <?php echo $emoji; ?>
        </div>

        <p class="result-label">CHALLENGE COMPLETED</p>

        <h1><?php echo $performance; ?></h1>

        <p class="result-message">
            <?php echo $message; ?>
        </p>

        <div class="final-score">

            <small>YOUR FINAL SCORE</small>

            <h2><?php echo $score; ?></h2>

            <span>POINTS</span>

        </div>

        <div class="result-stats">

            <div class="stat correct-stat">
                <span>✓</span>
                <h3><?php echo $correct; ?></h3>
                <p>Correct Answers</p>
            </div>

            <div class="stat wrong-stat">
                <span>✕</span>
                <h3><?php echo $wrong; ?></h3>
                <p>Wrong Answers</p>
            </div>

            <div class="stat lives-stat">
                <span>♥</span>
                <h3><?php echo $lives; ?></h3>
                <p>Remaining Lives</p>
            </div>

        </div>

        <div class="performance-box">

            <div class="performance-heading">
                <span>ANSWER ACCURACY</span>
                <strong><?php echo $accuracy; ?>%</strong>
            </div>

            <div class="progress-track">
                <div class="progress-fill"
                     style="width: <?php echo $accuracy; ?>%">
                </div>
            </div>

        </div>

        <div class="result-details">

            <p>
                Difficulty:
                <strong>
                    <?php echo htmlspecialchars($_SESSION['difficulty']); ?>
                </strong>
            </p>

            <p>
                Questions answered:
                <strong><?php echo $completed; ?>/10</strong>
            </p>

        </div>

        <a href="index.php?reset=1" class="main-button">
            PLAY AGAIN ↻
        </a>

        <a href="index.php?reset=1" class="home-link">
            Back to Main Menu
        </a>

    </div>

    <footer>THANK YOU FOR PLAYING NUMBERQUEST!</footer>

</div>
</body>
</html>
