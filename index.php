
<?php
session_start();

if (isset($_GET['reset'])) {
    $_SESSION = [];
    session_regenerate_id(true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NumberQuest | Math Challenge</title>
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

    <div class="home-content">

        <div class="game-tag">
            ✦ THE ULTIMATE MATH CHALLENGE ✦
        </div>

        <h1>Challenge Your <span>Mind!</span></h1>

        <p class="subtitle">
            Test your mathematical skills, solve puzzles,
            and become a NumberQuest champion!
        </p>

        <div class="menu-box">

            <h2>Choose Your Difficulty</h2>

            <p class="box-subtitle">
                Select a level to begin your adventure.
            </p>

            <form action="game.php" method="POST">

                <button type="submit" name="difficulty"
                        value="Easy" class="difficulty easy">
                    <span class="level-icon">🌱</span>
                    <span class="level-text">
                        EASY
                        <small>10 seconds per question</small>
                        <small>Addition and Subtraction</small>
                    </span>
                    <span class="level-arrow">➜</span>
                </button>

                <button type="submit" name="difficulty"
                        value="Medium" class="difficulty medium">
                    <span class="level-icon">⚡</span>
                    <span class="level-text">
                        MEDIUM
                        <small>30 seconds per question</small>
                        <small>All Basic Operations</small>
                    </span>
                    <span class="level-arrow">➜</span>
                </button>

                <button type="submit" name="difficulty"
                        value="Hard" class="difficulty hard">
                    <span class="level-icon">🔥</span>
                    <span class="level-text">
                        HARD
                        <small>60 seconds per question</small>
                        <small>Advanced Number Challenges</small>
                    </span>
                    <span class="level-arrow">➜</span>
                </button>

            </form>
        </div>

        <div class="instructions">
            <h3>🎮 How to Play</h3>

            <div class="instruction-grid">
                <p>• Answer 10 questions.</p>
                <p>• Start with 3 lives.</p>
                <p>• Earn 10 points per correct answer.</p>
                <p>• Incorrect answers cost 1 life.</p>
                <p>• Answer before the timer expires.</p>
                <p>• Complete the challenge to see your results.</p>
            </div>
        </div>

    </div>

    <footer>
        NUMBERQUEST © 2026 | THINK. SOLVE. WIN.
    </footer>

</div>
</body>
</html>
