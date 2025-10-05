<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <title>NASA SPACE APP - Login</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background-image: url('https://png.pngtree.com/thumb_back/fh260/background/20230930/pngtree-a-blue-sky-above-clouds-with-clouds-image_13313410.jpg');
      background-size: cover;
      background-position: center;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Lato', sans-serif;
      position: relative;
    }
    .bg-overlay {
      position: fixed;
      width: 100vw;
      height: 100vh;
      background: linear-gradient(135deg, rgba(0,79,110,0.35), rgba(0,123,158,0.65));
      z-index: 1;
      top: 0; left: 0;
    }
    .login-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.13);
      padding: 40px 30px;
      width: 100%;
      max-width: 400px;
      text-align: center;
      z-index: 2;
      position: relative;
    }
    .logo { font-size: 50px; color: #004f6e; margin-bottom: 15px;}
    h3 { font-weight: 700; color: #004f6e; margin-bottom: 25px;}
    .input-group-text { background: #f6fbfd; border: 1px solid #ccc; border-right: none; color: #004f6e;}
    .form-control { border-left: none; border-radius: 0 8px 8px 0;}
    .btn-theme {
      background: linear-gradient(135deg, #004f6e, #007b9e);
      border: none;
      color: #fff;
      padding: 12px;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
      width: 100%;
    }
    .btn-theme:hover { background: linear-gradient(135deg, #007b9e, #004f6e); transform: translateY(-2px);}
    .forgot-link a { text-decoration: none; color: #007b9e; font-size: 14px;}
    .error-msg { color: #d62828; font-size: 14px; margin-bottom: 15px;}
  </style>
</head>
<body>
  <div class="bg-overlay"></div>
  <div class="login-card">
    <div class="logo"><i class="fa-solid fa-user-astronaut"></i></div>
    <h3>NASA <br> CLIMASENSE</h3>
    <?php if (isset($_GET['error'])): ?>
      <p class="error-msg"><?= htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>
    <form action="loginaction.php" method="post">
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa fa-user"></i></span>
        <input type="text" class="form-control" placeholder="Username" name="username" required>
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa fa-lock"></i></span>
        <input type="password" class="form-control" placeholder="Password" name="password" required>
      </div>
      <div class="mb-3">
        <button type="submit" class="btn-theme">Log In</button>
      </div>
      <div class="d-flex justify-content-between align-items-center forgot-link">
        <div><input type="checkbox" checked> Remember me</div>
        <div><a href="signup.php">Sign Up</a></div>
      </div>
    </form>
  </div>
</body>
</html>



