<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Rapid Urbanisation - Awareness Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>🌆 Rapid Urbanisation</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="urban.php">Urbanisation</a>
            <a href="causes.php">Causes</a>
            <a href="awareness.php">Awareness</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout (<?php echo $_SESSION['fullname']; ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <h2>Understanding Rapid Urbanisation</h2>
        <p>Rapid urbanisation is the increasing movement of people from rural to urban areas. By 2050, 68% of the world's population will live in cities.</p>
        <img src="https://via.placeholder.com/800x300?text=Urban+City" alt="Urban City" width="100%">
        <h3>Why it matters?</h3>
        <p>It brings opportunities but also challenges like pollution, slums, and resource strain.</p>
    </main>
    <footer>© 2025 Rapid Urbanisation Initiative</footer>
</body>
</html>