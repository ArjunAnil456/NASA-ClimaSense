<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
    <title>Welcome</title>
    <style>
        body { font-family: Arial; display: flex; align-items: center; justify-content: center; height: 100vh; background: #eaf6fc; }
        .welcome-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        a.btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #1e90ff; color: white; border-radius: 5px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="welcome-box">
        <h1>👋 Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
        <p>You have successfully logged in.</p>
        <a href="logout.php" class="btn">Logout</a>
    </div>
</body>
</html>
