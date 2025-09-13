<?php
include "config.php";
session_start();

$correct_admin_password = '9f3IC3uj9^zZ';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Vulnerable SQL query (intentional for challenge)
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' LIMIT 1;";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $_SESSION["username"] = $username;

        if ($username === 'admin' && $password === $correct_admin_password) {
            // Redirect admin only if password matches exactly
            header("Location: admin.php");
            exit();
        } else {
            // Redirect others to debug.php
            header("Location: debug.php");
            exit();
        }
    } else {
        $error = "Invalid credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login - CTF Challenge</title>
<style>
  @keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  body {
    height: 100vh;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(-45deg, #6a11cb, #2575fc, #ff7e5f, #feb47b);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .login-container {
    background: rgba(255, 255, 255, 0.85);
    padding: 40px 60px;
    border-radius: 12px;
    box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    text-align: center;
    width: 320px;
  }
  h2 {
    margin-bottom: 24px;
    color: #333;
  }
  input[type="text"], input[type="password"] {
    width: 100%;
    padding: 14px 12px;
    margin: 12px 0;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s ease;
  }
  input[type="text"]:focus, input[type="password"]:focus {
    border-color: #6a11cb;
    outline: none;
  }
  input[type="submit"] {
    background: #6a11cb;
    color: white;
    border: none;
    padding: 14px;
    margin-top: 16px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 18px;
    box-shadow: 0 8px 15px rgba(106,17,203,0.4);
    transition: background 0.3s ease;
  }
  input[type="submit"]:hover {
    background: #2575fc;
    box-shadow: 0 10px 20px rgba(37,117,252,0.6);
  }
  p.error {
    color: #d43434;
    font-weight: bold;
    margin-top: 12px;
  }
  input[type="submit"]:active {
    transform: scale(0.96);
    transition: transform 0.1s ease;
  }
</style>
</head>
<body>
<div class="login-container">
  <h2>Login</h2>
  <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
  <form action="" method="POST" autocomplete="off">
    <input type="text" name="username" placeholder="Username" required autofocus />
    <input type="password" name="password" placeholder="Password" required />
    <input type="submit" value="Login" />
  </form>
</div>
</body>
</html>
