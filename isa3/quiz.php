<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

// ✅ Check if user already submitted
$user_id = $_SESSION['user_id'];
$check = $conn->prepare("SELECT id FROM results WHERE user_id=?");
$check->bind_param("i", $user_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();
    session_destroy();
    echo "<h2>You have already attempted the quiz, ".$_SESSION['username'].". Please logout.</h2>";
    echo '<a href="login.php">Go to Login</a>';
    exit;
}
$check->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Football Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('cham.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            width: 60%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.75); /* Semi-transparent */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.3);
            overflow-y: auto;
            max-height: 90vh;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        p {
            font-size: 18px;
            margin-top: 15px;
            color: #333;
        }
        label {
            display: block;
            margin: 6px 0;
            cursor: pointer;
        }
        input[type="radio"] {
            margin-right: 10px;
        }
        .btn-submit {
            background: #27ae60;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            display: block;
            width: 100%;
        }
        .btn-submit:hover {
            background: #219150;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome <?php echo $_SESSION['username']; ?>! 🎉<br>Football Quiz</h2>
        <form method="post" action="result.php">
            
            <p>1. Who won the FIFA World Cup in 2018?</p>
            <label><input type="radio" name="q1" value="France"> France</label>
            <label><input type="radio" name="q1" value="Croatia"> Croatia</label>
            <label><input type="radio" name="q1" value="Germany"> Germany</label>

            <p>2. Which player is known as 'CR7'?</p>
            <label><input type="radio" name="q2" value="Cristiano Ronaldo"> Cristiano Ronaldo</label>
            <label><input type="radio" name="q2" value="Messi"> Messi</label>
            <label><input type="radio" name="q2" value="Neymar"> Neymar</label>

            <p>3. Which country has won the most World Cups?</p>
            <label><input type="radio" name="q3" value="Brazil"> Brazil</label>
            <label><input type="radio" name="q3" value="Italy"> Italy</label>
            <label><input type="radio" name="q3" value="Argentina"> Argentina</label>

            <p>4. Which player has won the most Ballon d'Or awards?</p>
            <label><input type="radio" name="q4" value="Lionel Messi"> Lionel Messi</label>
            <label><input type="radio" name="q4" value="Cristiano Ronaldo"> Cristiano Ronaldo</label>
            <label><input type="radio" name="q4" value="Ronaldinho"> Ronaldinho</label>

            <p>5. Which country hosted the 2014 FIFA World Cup?</p>
            <label><input type="radio" name="q5" value="Brazil"> Brazil</label>
            <label><input type="radio" name="q5" value="South Africa"> South Africa</label>
            <label><input type="radio" name="q5" value="Germany"> Germany</label>

            <p>6. Who is the all-time top scorer in the FIFA World Cup?</p>
            <label><input type="radio" name="q6" value="Miroslav Klose"> Miroslav Klose</label>
            <label><input type="radio" name="q6" value="Pele"> Pele</label>
            <label><input type="radio" name="q6" value="Ronaldo Nazario"> Ronaldo Nazario</label>

            <p>7. Which club has won the most UEFA Champions League titles?</p>
            <label><input type="radio" name="q7" value="Real Madrid"> Real Madrid</label>
            <label><input type="radio" name="q7" value="Barcelona"> Barcelona</label>
            <label><input type="radio" name="q7" value="AC Milan"> AC Milan</label>

            <p>8. Who scored the famous 'Hand of God' goal?</p>
            <label><input type="radio" name="q8" value="Diego Maradona"> Diego Maradona</label>
            <label><input type="radio" name="q8" value="Lionel Messi"> Lionel Messi</label>
            <label><input type="radio" name="q8" value="Zinedine Zidane"> Zinedine Zidane</label>

            <p>9. Which country won the first FIFA World Cup in 1930?</p>
            <label><input type="radio" name="q9" value="Uruguay"> Uruguay</label>
            <label><input type="radio" name="q9" value="Brazil"> Brazil</label>
            <label><input type="radio" name="q9" value="Argentina"> Argentina</label>

            <p>10. Who is known as 'The Egyptian King'?</p>
            <label><input type="radio" name="q10" value="Mohamed Salah"> Mohamed Salah</label>
            <label><input type="radio" name="q10" value="Mahrez"> Riyad Mahrez</label>
            <label><input type="radio" name="q10" value="Elneny"> Mohamed Elneny</label>

            <input type="submit" class="btn-submit" value="Submit Quiz">
        </form>
    </div>
</body>
</html>
