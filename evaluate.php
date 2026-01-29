<?php
// DEBUGGING ON: Errors dikhane ke liye
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Correct Answer Key
$correct_answers = [
    'q1' => 'C', 'q2' => 'B', 'q3' => 'C', 'q4' => 'C', 'q5' => 'B',
    'q6' => 'A', 'q7' => 'D', 'q8' => 'B', 'q9' => 'B', 'q10' => 'B'
];

$score = 0;
$total = count($correct_answers);

$username = isset($_POST['username']) ? htmlspecialchars($_POST['username']) : 'Unknown';
$rollnumber = isset($_POST['rollnumber']) ? htmlspecialchars($_POST['rollnumber']) : 'N/A';

foreach ($correct_answers as $question => $correct_option) {
    if (isset($_POST[$question]) && $_POST[$question] === $correct_option) {
        $score++;
    }
}

$percentage = ($score / $total) * 100;
if ($percentage >= 80) {
    $status = "ELITE OPERATOR";
    $color = "#0aff0a"; 
    $message = "Outstanding performance. Clearance Level: MAX.";
} elseif ($percentage >= 50) {
    $status = "OPERATIONAL";
    $color = "#00f3ff"; 
    $message = "Standard proficiency verified. Systems active.";
} else {
    $status = "CRITICAL FAILURE";
    $color = "#ff003c"; 
    $message = "Performance below threshold. Retraining required.";
}

// --- FILE SAVING WITH DEBUGGING ---
$log_entry = sprintf(
    "[%s] Name: %s | Roll: %s | Score: %d/%d (%s)\n",
    date("Y-m-d H:i:s"),
    $username,
    $rollnumber,
    $score,
    $total,
    $status
);

// Absolute Path use kar rahe hain taaki confusion na ho
$file_path = __DIR__ . '/results.txt';
$save_message = "";

// Check karein ki save hua ya nahi
if (file_put_contents($file_path, $log_entry, FILE_APPEND | LOCK_EX) !== false) {
    $save_message = "<p style='color:#0aff0a; font-size:0.9rem;'>✓ Data successfully saved to: <br> " . addslashes($file_path) . "</p>";
} else {
    $save_message = "<p style='color:red; font-size:0.9rem;'>⚠ ERROR: Could not save file. Check folder permissions.<br>Path: " . addslashes($file_path) . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mission Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container result-card">
        <h1>ASSESSMENT REPORT</h1>
        
        <div style="text-align: left; border: 1px dashed var(--neon-purple); padding: 20px; margin-bottom: 20px; background: rgba(0,0,0,0.5);">
            <p style="margin: 5px 0;"><strong>OPERATOR:</strong> <?php echo $username; ?></p>
            <p style="margin: 5px 0;"><strong>ID TAG:</strong> <?php echo $rollnumber; ?></p>
            <p style="margin: 5px 0;"><strong>TIMESTAMP:</strong> <?php echo date("H:i:s d-M-Y"); ?></p>
        </div>

        <p style="font-size: 1.2rem; letter-spacing: 2px;">FINAL SCORE</p>
        
        <div class="score-big">
            <?php echo $score; ?><span style="font-size: 2rem; color: #555;">/<?php echo $total; ?></span>
        </div>

        <div class="badge" style="color: <?php echo $color; ?>; border-color: <?php echo $color; ?>; box-shadow: 0 0 15px <?php echo $color; ?>;">
            <?php echo $status; ?>
        </div>

        <p style="margin-top: 20px; color: #aaa; font-style: italic;">
            "<?php echo $message; ?>"
        </p>
        
        <!-- Debug Message Show Karein -->
        <div style="margin-top: 20px; border-top: 1px solid #333; padding-top: 10px;">
            <?php echo $save_message; ?>
        </div>

        <a href="index.php" class="btn-submit" style="text-decoration: none; display: inline-block; width: auto; padding: 10px 40px; margin-top: 40px;">
            REBOOT SYSTEM
        </a>
    </div>
</body>
</html>