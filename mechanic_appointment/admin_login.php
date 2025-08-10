<?php
session_start();
if (isset($_SESSION['admin_logged_in'])) {
  header("Location: admin.php");
  exit();
}

// Handle login form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Replace these with your actual admin credentials
    $admin_username = 'admin';
    $admin_password = 'admin123';

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <style>
    body {
      background: linear-gradient(120deg, #e0eafc, #cfdef3 80%);
      min-height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-form {
      background: #fff;
      padding: 38px 32px 32px 32px;
      border-radius: 14px;
      box-shadow: 0 8px 32px rgba(44, 62, 80, 0.12);
      width: 340px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }
    .login-form h2 {
      margin: 0 0 18px 0;
      color: #2a5298;
      text-align: center;
      font-weight: 600;
      letter-spacing: 1px;
    }
    .login-form label {
      font-size: 15px;
      color: #34495e;
      margin-bottom: 4px;
      font-weight: 500;
    }
    .login-form input[type="text"],
    .login-form input[type="password"] {
      padding: 10px 12px;
      border-radius: 6px;
      border: 1px solid #bfc9d1;
      font-size: 15px;
      background: #f7fafd;
      transition: border 0.2s;
      outline: none;
    }
    .login-form input[type="text"]:focus,
    .login-form input[type="password"]:focus {
      border: 1.5px solid #2a5298;
      background: #f0f6ff;
    }
    .login-form button {
      margin-top: 10px;
      padding: 11px 0;
      border: none;
      border-radius: 6px;
      background: linear-gradient(90deg, #2a5298, #1e3c72);
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(44, 62, 80, 0.08);
      transition: background 0.2s;
    }
    .login-form button:hover {
      background: linear-gradient(90deg, #1e3c72, #2a5298);
    }
    .error-msg {
      color: #e74c3c;
      background: #fbeaea;
      border: 1px solid #f5c6cb;
      padding: 8px 12px;
      border-radius: 6px;
      margin-bottom: 8px;
      text-align: center;
      font-size: 15px;
    }
  </style>
</head>
<body>
  <form method="POST" class="login-form">
    <h2>Admin Login</h2>
    <?php if ($error): ?>
      <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <label>Username:</label>
    <input type="text" name="username" required>
    
    <label>Password:</label>
    <input type="password" name="password" required>
    
    <button type="submit">Login</button>
  </form>
</body>
</html>
