<?php
include "db.php";

$sql = "SELECT u.username, r.score, r.created_at 
        FROM results r 
        JOIN users u ON r.user_id = u.id 
        ORDER BY r.score DESC, r.created_at ASC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head><title>Leaderboard</title></head>
<body>
<h2>Leaderboard</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Username</th>
        <th>Score</th>
        <th>Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['username']; ?></td>
        <td><?php echo $row['score']; ?></td>
        <td><?php echo $row['created_at']; ?></td>
    </tr>
    <?php } ?>
</table>
<br>
<a href="quiz.php">Back to Quiz</a>
</body>
</html>
