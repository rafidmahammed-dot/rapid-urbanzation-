<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

// Fetch user details
$uid = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id='$uid'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Rapid Urbanisation</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($user['fullname']); ?>!</h1>
        <nav><a href="logout.php">Logout</a> | <a href="index.php">Home</a></nav>
    </header>
    <main>
        <h2>Your Activity</h2>
        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
        <p><strong>Member since:</strong> <?php echo $user['created_at']; ?></p>
        <hr>
        <h3>Take Awareness Quiz</h3>
        <form action="awareness.php" method="POST">
            <p>1. Urbanisation mainly refers to:</p>
            <input type="radio" name="q1" value="Growth"> Growth of cities<br>
            <input type="radio" name="q1" value="Rural"> Rural development<br>
            <p>2. Which is a major cause of urbanisation?</p>
            <input type="radio" name="q2" value="Jobs"> Industrialization & Jobs<br>
            <input type="radio" name="q2" value="Farming"> More farming<br>
            <button type="submit" name="submit_quiz">Submit Quiz</button>
        </form>
        <?php
        if (isset($_POST['submit_quiz'])) {
            $q1 = $_POST['q1'];
            $q2 = $_POST['q2'];
            $sql = "INSERT INTO quiz_responses (user_id, q1, q2) VALUES ('$uid', '$q1', '$q2')";
            mysqli_query($conn, $sql);
            echo "<p class='success'>Quiz submitted! Thank you for learning.</p>";
        }
        ?>
    </main>
</body>
</html>