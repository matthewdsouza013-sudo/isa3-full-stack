<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

$user_id = $_SESSION['user_id'];

// Define correct answers
$answers = [
    "q1" => "France",
    "q2" => "Cristiano Ronaldo",
    "q3" => "Brazil",
    "q4" => "Lionel Messi",
    "q5" => "Brazil",
    "q6" => "Miroslav Klose",
    "q7" => "Real Madrid",
    "q8" => "Diego Maradona",
    "q9" => "Uruguay",
    "q10" => "Mohamed Salah"
];

$score = 0;

// Loop through each question and compare
foreach ($answers as $q => $correct) {
    if (isset($_POST[$q]) && $_POST[$q] == $correct) {
        $score++;
    }
}

// Insert result into database
$stmt = $conn->prepare("INSERT INTO results (user_id, score) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $score);
$stmt->execute();
$stmt->close();

// Logout the user immediately after submission
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('cham.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .result-box {
            background: rgba(255, 255, 255, 0.75);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        .result-box h2 { margin-bottom: 20px; }
        .result-box a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .result-box a:hover { background: #219150; }
    </style>
</head>
<body>
    <div class="result-box">
        <h2>Hi <?php echo $_SESSION['username'] ?? 'User'; ?>!</h2>
        <p>Your quiz is submitted successfully.</p>
        <p><strong>Score: <?php echo $score; ?> / <?php echo count($answers); ?></strong></p>
        <a href="login.php">Login Again</a>
    </div>
</body>
</html>
