<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
<a href="index.php">STUDENT LIST</a>
<a href="developers.php">DEVELOPERS</a>
<a href="about.php">ABOUT</a>
<a href="logout.php">LOGOUT</a>
</div>

<div class="main">
<h2>About</h2>
<p>Student Information System using PHP & MySQL</p>
</div>

</body>
</html>