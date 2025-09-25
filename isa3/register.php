<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Server-side validation
    if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long!";
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username already taken! Please choose another.";
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed_password);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Football Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('foot2.avif') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            align-items: center;  /* Vertical center */
            justify-content: center; /* Horizontal center */
        }
        .container {
            width: 350px;
            background: rgba(255, 255, 255, 0.9);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.3);
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .btn {
            background: #2980b9;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            width: 100%;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background: #1f6391;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        p {
            margin-top: 15px;
        }
        a {
            color: #27ae60;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
    <script>
        function validateForm() {
            let username = document.forms["regForm"]["username"].value;
            let password = document.forms["regForm"]["password"].value;

            if (password.length < 8) {
                alert("Password must be at least 8 characters long!");
                return false;
            }
            if (username.length < 3) {
                alert("Username must be at least 3 characters long!");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form name="regForm" method="post" onsubmit="return validateForm()">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password (min 8 chars)" required><br>
            <input type="submit" class="btn" value="Register">
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
