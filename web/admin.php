<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$flag = "PhaseShift{you_got_me_now_sV3$s$6}";

echo "<h2>Admin Area</h2>";
echo "<p>Congratulations! Here is your flag:</p>";
echo "<code>$flag</code>";
?>
