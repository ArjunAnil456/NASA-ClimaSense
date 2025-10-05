<?php
$usersFile = 'users.txt';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if ($password !== $confirm) {
        $message = "❌ Passwords do not match!";
    } elseif (strlen($username) < 3 || strlen($password) < 3) {
        $message = "❌ Username and password must be at least 3 characters.";
    } else {
        $found = false;
        if (file_exists($usersFile)) {
            foreach (file($usersFile, FILE_IGNORE_NEW_LINES) as $line) {
                [$u] = explode(':', $line);
                if ($u === $username) { $found = true; break; }
            }
        }
        if ($found) {
            $message = "⚠️ Username already exists.";
        } else {
            file_put_contents($usersFile, "$username:" . password_hash($password, PASSWORD_DEFAULT) . "\n", FILE_APPEND);
            header("Location: login.php?success=1");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <title>Sign Up - NASA SPACE APP</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(135deg, #004f6e, #007b9e); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    .signup-card { background: white; padding: 30px; border-radius: 12px; width: 100%; max-width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
    h3 { text-align: center; color: #004f6e; margin-bottom: 20px; }
    .message { text-align: center; color: red; margin-bottom: 10px; }
    .btn-theme { background: linear-gradient(135deg, #004f6e, #007b9e); color: white; width: 100%; }
  </style>
</head>
<body>
  <div class="signup-card">
    <h3>📝 Create Account</h3>
    <?php if ($message): ?><p class="message"><?= $message ?></p><?php endif; ?>
    <form method="post">
      <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
      <input type="password" name="confirm" class="form-control mb-3" placeholder="Confirm Password" required>
      <button type="submit" class="btn btn-theme">Sign Up</button>
    </form>
    <p class="text-center mt-3"><a href="login.php">← Back to Login</a></p>
  </div>
</body>
</html>

