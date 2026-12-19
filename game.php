
<?php
session_start();

// ======================================
// 1. START NEW GAME
// ======================================

if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST['difficulty'])) {

    $difficulty = $_POST['difficulty'];

    // Validate difficulty
    if (!in_array($difficulty, ["Easy", "Medium", "Hard"], true)) {
        header("Location: index.php");
        exit();
    }

    session_regenerate_id(true);

    // Initialize game session
    $_SESSION['difficulty'] = $difficulty;
    $_SESSION['score'] = 0;
    $_SESSION['lives'] = 3;
    $_SESSION['question_num'] = 0;
    $_SESSION['total_questions'] = 10;
    $_SESSION['correct'] = 0;
    $_SESSION['wrong'] = 0;

    $_SESSION['current_question'] = null;
    $_SESSION['feedback'] = "";
    $_SESSION['feedback_type'] = "";

    unset($_SESSION['deadline']);
}


// ======================================
// 2. CHECK ACTIVE GAME
// ======================================

if (!isset($_SESSION['difficulty'])) {
    header("Location: index.php");
    exit();
}


// ======================================
// 3. TIME LIMITS
// ======================================

$time_limits = [
    "Easy" => 10,
    "Medium" => 30,
    "Hard" => 60
];

$difficulty = $_SESSION['difficulty'];

// Validate saved difficulty
if (!isset($time_limits[$difficulty])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

$time_limit = $time_limits[$difficulty];


// ======================================
// 4. HANDLE EXPIRED QUESTION
// ======================================

if (
    isset($_SESSION['current_question']) &&
    $_SESSION['current_question'] !== null &&
    isset($_SESSION['deadline']) &&
    time() >= $_SESSION['deadline']
) {

    $_SESSION['lives']--;
    $_SESSION['wrong']++;

    $_SESSION['feedback'] = "TIME'S UP! You lost one life.";
    $_SESSION['feedback_type'] = "wrong";

    $_SESSION['current_question'] = null;

    unset($_SESSION['deadline']);
}


// ======================================
// 5. CHECK GAME COMPLETION
// ======================================

if (
    $_SESSION['question_num'] >= $_SESSION['total_questions'] ||
    $_SESSION['lives'] <= 0
) {

    header("Location: result.php");
    exit();
}


// ======================================
// 6. GENERATE NEW QUESTION
// ======================================

if ($_SESSION['current_question'] === null) {

    $operation = "";
    $a = 0;
    $b = 0;
    $answer = 0;


    // ----------------------------------
    // EASY MODE
    // ----------------------------------

    if ($difficulty === "Easy") {

        $operations = ["+", "-"];

        $operation = $operations[array_rand($operations)];

        $a = random_int(1, 20);
        $b = random_int(1, 20);

    }


    // ----------------------------------
    // MEDIUM MODE
    // ----------------------------------

    elseif ($difficulty === "Medium") {

        $operations = ["+", "-", "*", "/"];

        $operation = $operations[array_rand($operations)];

        if ($operation === "+") {

            $a = random_int(10, 100);
            $b = random_int(10, 100);

        }

        elseif ($operation === "-") {

            $a = random_int(20, 100);
            $b = random_int(10, $a);

        }

        elseif ($operation === "*") {

            $a = random_int(2, 12);
            $b = random_int(2, 12);

        }

        elseif ($operation === "/") {

            $b = random_int(2, 12);
            $a = $b * random_int(2, 12);

        }

    }


    // ----------------------------------
    // HARD MODE
    // ----------------------------------

    elseif ($difficulty === "Hard") {

        $operations = ["+", "-", "*", "/"];

        $operation = $operations[array_rand($operations)];

        if ($operation === "+") {

            $a = random_int(100, 999);
            $b = random_int(100, 999);

        }

        elseif ($operation === "-") {

            $a = random_int(200, 999);
            $b = random_int(100, $a);

        }

        elseif ($operation === "*") {

            $a = random_int(12, 99);
            $b = random_int(12, 99);

        }

        elseif ($operation === "/") {

            $b = random_int(12, 30);
            $a = $b * random_int(12, 30);

        }

    }


    // ==================================
    // 7. CALCULATE CORRECT ANSWER
    // ==================================

    switch ($operation) {

        case "+":
            $answer = $a + $b;
            break;

        case "-":
            // Prevent negative answers
            if ($a < $b) {
                [$a, $b] = [$b, $a];
            }

            $answer = $a - $b;
            break;

        case "*":
            $answer = $a * $b;
            break;

        case "/":
            // All generated division questions
            // have whole-number answers.
            $answer = (int) ($a / $b);
            break;

    }


    // ==================================
    // 8. SAVE QUESTION
    // ==================================

    $_SESSION['current_question'] = [
        'expression' => "$a $operation $b",
        'answer' => $answer
    ];

    // Increase question counter
    $_SESSION['question_num']++;

    // Set question deadline
    $_SESSION['deadline'] = time() + $time_limit;

}


// ======================================
// 9. GET CURRENT QUESTION
// ======================================

$question = $_SESSION['current_question'];

$remaining = isset($_SESSION['deadline'])
    ? max(0, $_SESSION['deadline'] - time())
    : 0;


// ======================================
// 10. GET FEEDBACK
// ======================================

$feedback = $_SESSION['feedback'] ?? "";
$feedback_type = $_SESSION['feedback_type'] ?? "";

// Clear feedback after displaying it
$_SESSION['feedback'] = "";
$_SESSION['feedback_type'] = "";


// ======================================
// 11. CALCULATE GAME PROGRESS
// ======================================

$progress = (
    $_SESSION['question_num'] /
    $_SESSION['total_questions']
) * 100;


// ======================================
// 12. DISABLE PAGE CACHING
// ======================================

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>NumberQuest | Playing</title>

    <link rel="stylesheet" href="style.css">

    <!-- Refresh when question expires -->
    <meta http-equiv="refresh"
          content="<?php echo max(1, $remaining); ?>;url=game.php">

</head>

<body>


<!-- ==================================
     BACKGROUND MATH SYMBOLS
================================== -->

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


<!-- ==================================
     MAIN CONTAINER
================================== -->

<div class="container">


    <div class="logo">
        NUMBER<span>QUEST</span>
    </div>


    <div class="game-box">


        <!-- GAME HEADER -->

        <div class="game-header">

            <h2>⚔ MATH CHALLENGE</h2>

            <span class="difficulty-label">

                <?php echo htmlspecialchars($difficulty); ?>

            </span>

        </div>


        <!-- ==================================
             GAME INFORMATION
        ================================== -->

        <div class="game-info">


            <div class="info-card score-card">

                <span>🏆</span>

                <small>SCORE</small>

                <h3>
                    <?php echo $_SESSION['score']; ?>
                </h3>

            </div>


            <div class="info-card lives-card">

                <span>❤️</span>

                <small>LIVES</small>

                <h3>
                    <?php
                    echo str_repeat("♥ ", $_SESSION['lives']);
                    ?>
                </h3>

            </div>


            <div class="info-card question-card">

                <span>📝</span>

                <small>QUESTION</small>

                <h3>

                    <?php
                    echo $_SESSION['question_num'];
                    ?>/10

                </h3>

            </div>


        </div>


        <!-- ==================================
             COUNTDOWN TIMER
        ================================== -->

        <div class="timer-section">


            <div class="timer-heading">

                <span>⏱ TIME REMAINING</span>

                <strong>

                    <?php echo $time_limit; ?> SECONDS LIMIT

                </strong>

            </div>


            <!-- Separate timer display -->

            <iframe

                src="timer.php"

                class="timer-frame"

                title="Live countdown timer">

            </iframe>


            <p class="timer-note">

                Answer before the time runs out!

            </p>


        </div>


        <!-- ==================================
             GAME PROGRESS
        ================================== -->

        <div class="progress-section">


            <div class="progress-label">

                <span>GAME PROGRESS</span>

                <span>
                    <?php echo round($progress); ?>%
                </span>

            </div>


            <div class="progress-track">

                <div

                    class="progress-fill"

                    style="width: <?php echo $progress; ?>%">

                </div>

            </div>


        </div>


        <!-- ==================================
             ANSWER FEEDBACK
        ================================== -->

        <?php if (!empty($feedback)): ?>


            <div class="feedback <?php echo htmlspecialchars($feedback_type); ?>">


                <span class="feedback-icon">

                    <?php

                    echo $feedback_type === "correct"
                        ? "✓"
                        : "✕";

                    ?>

                </span>


                <?php echo htmlspecialchars($feedback); ?>


            </div>


        <?php endif; ?>


        <!-- ==================================
             MATH QUESTION
        ================================== -->

        <div class="question-area">


            <p class="question-label">

                SOLVE THIS EQUATION

            </p>


            <div class="equation">

                <?php
                echo htmlspecialchars($question['expression']);
                ?>

                <span>= ?</span>

            </div>


            <!-- ANSWER FORM -->

            <form action="answer.php" method="POST">


                <label for="user_answer">

                    YOUR ANSWER

                </label>


                <input

                    type="number"

                    id="user_answer"

                    name="user_answer"

                    placeholder="Enter your answer here..."

                    required

                    autofocus

                >


                <button type="submit" class="main-button">

                    SUBMIT ANSWER ➜

                </button>


            </form>


        </div>


        <!-- ==================================
             GAME TIP
        ================================== -->

        <div class="game-tip">

            💡 Think fast and answer carefully!

        </div>


        <!-- QUIT BUTTON -->

        <a href="index.php?reset=1" class="quit-link">

            Quit Game

        </a>


    </div>


    <footer>

        KEEP THINKING. KEEP SOLVING.

    </footer>


</div>

</body>
</html>
