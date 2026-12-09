<?php
require 'service.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (loginUser($_POST['username'] ?? '', $_POST['password'] ?? '')) {
        header("Location: index.php");
        exit;
    }
    $err = "Wrong username or password";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Personal Budget and Expense Tracker Login">
  <title>Login</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 360px; margin: 5rem auto; padding: 1rem; }
    input, button { width: 100%; padding: 8px; margin: 6px 0; box-sizing: border-box; }
    button { background: #1e40af; color: #fff; border: 0; cursor: pointer; }
  </style>
</head>
<body>
  <h2>Login</h2>
  <?php if ($err): ?><p style="color:#b91c1c;"><?= htmlspecialchars($err) ?></p><?php endif; ?>
  <form method="POST">
    <label for="u">Username</label>
    <input id="u" name="username" value="student" required>
    <label for="p">Password</label>
    <input id="p" type="password" name="password" value="password123" required>
    <button type="submit">Sign In</button>
  </form>
</body>
</html>