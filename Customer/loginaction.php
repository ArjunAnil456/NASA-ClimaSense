<?php
session_start();
$usersFile = 'users.txt';
$username = trim($_POST['username']);
$password = trim($_POST['password']);
$valid = false;

if (file_exists($usersFile)) {
    foreach (file($usersFile, FILE_IGNORE_NEW_LINES) as $line) {
        [$u, $hash] = explode(':', $line);
        if ($u === $username && password_verify($password, $hash)) {
            $valid = true;
            break;
        }
    }
}

if ($valid) {
    $_SESSION['user'] = $username;
    header("Location: weather.php");
    exit;
} else {
    header("Location: login.php?error=Invalid credentials");
    exit;
}
