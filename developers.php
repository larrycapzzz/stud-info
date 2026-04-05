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

<h2>Developers</h2>

<div class="container">

<div class="card">
<img src="img1.jpg">
<h3>Member 1</h3>
<p>Frontend Developer</p>
</div>

<div class="card">
<img src="img2.jpg">
<h3>Member 2</h3>
<p>Backend Developer</p>
</div>

</div>

</div>

</body>
</html>