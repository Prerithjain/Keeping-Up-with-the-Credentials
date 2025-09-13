<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Debug Page</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f3f3f3;
    margin: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 40px 20px;
    min-height: 100vh;
  }
  .container {
    background: white;
    max-width: 600px;
    width: 100%;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    text-align: center;
  }
  .gif-container img {
    max-width: 150px;
    border-radius: 12px;
    margin-bottom: 25px;
  }
  h2 {
    margin-bottom: 20px;
    color: #333;
  }
  p {
    font-size: 18px;
    color: #555;
    line-height: 1.5;
  }
  p.hint {
    margin-top: 30px;
    font-weight: bold;
    color: #6a11cb;
  }
</style>
</head>
<body>
<div class="container">
  <div class="gif-container">
    <img src="https://media2.giphy.com/media/v1.Y2lkPTc5MGI3NjExMnMwaWV5MmF5c2c5amtpb3ptMGtqemFqejdpeGZrNXB0ZTBzajZtYiZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/KpDLfDw0r9kLSaZJjJ/giphy.gif" alt="Debugging GIF" />
  </div>
  <h2>Debug Page</h2>
  <p>This page is currently under construction. Try again later.</p>
  <p class="hint">To proceed, find out the admin’s password.</p>
</div>
</body>
</html>

