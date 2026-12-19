
<?php
session_start();

if (!isset($_SESSION['deadline'], $_SESSION['difficulty'])) {
    exit("Timer unavailable");
}

$time_limits = [
    "Easy" => 10,
    "Medium" => 30,
    "Hard" => 60
];

$difficulty = $_SESSION['difficulty'];

if (!isset($time_limits[$difficulty])) {
    exit("Invalid difficulty");
}

$time_limit = $time_limits[$difficulty];

$remaining = max(
    0,
    $_SESSION['deadline'] - time()
);

$percentage = ($remaining / $time_limit) * 100;

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="refresh" content="1;url=timer.php">

    <link rel="stylesheet" href="style.css">
</head>

<body class="timer-page">

    <div class="countdown-number">
        <?php echo $remaining; ?>
    </div>

    <div class="timer-track">

        <div class="timer-fill"
             style="width: <?php echo $percentage; ?>%;">
        </div>

    </div>

</body>
</html>
