
<?php
session_start();

if (
    !isset($_SESSION['current_question']) ||
    $_SESSION['current_question'] === null ||
    !isset($_SESSION['deadline'])
) {
    header("Location: index.php");
    exit();
}

// CHECK DEADLINE
if (time() >= $_SESSION['deadline']) {

    $_SESSION['lives']--;
    $_SESSION['wrong']++;

    $_SESSION['feedback'] = "TIME'S UP! You lost one life.";
    $_SESSION['feedback_type'] = "wrong";

} elseif (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST['user_answer']) &&
    $_POST['user_answer'] !== "" &&
    is_numeric($_POST['user_answer'])
) {

    $user_answer = (float) $_POST['user_answer'];

    $correct_answer =
        (float) $_SESSION['current_question']['answer'];

    if ($user_answer == $correct_answer) {

        $_SESSION['score'] += 10;
        $_SESSION['correct']++;

        $_SESSION['feedback'] =
            "CORRECT! Amazing! You earned 10 points!";

        $_SESSION['feedback_type'] = "correct";

    } else {

        $_SESSION['lives']--;
        $_SESSION['wrong']++;

        $_SESSION['feedback'] =
            "WRONG ANSWER! The correct answer was "
            . $correct_answer . ".";

        $_SESSION['feedback_type'] = "wrong";
    }

} else {

    header("Location: game.php");
    exit();
}

// CLEAR OLD QUESTION
$_SESSION['current_question'] = null;
unset($_SESSION['deadline']);

// RETURN TO GAME
header("Location: game.php");
exit();
?>
