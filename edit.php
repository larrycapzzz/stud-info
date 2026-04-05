<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
include 'config.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $conn->query("UPDATE students SET
    firstname='{$_POST['firstname']}',
    lastname='{$_POST['lastname']}',
    email='{$_POST['email']}',
    course='{$_POST['course']}'
    WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

<div class="form-box">

<h2>Update Student</h2>

<form method="POST">
<input name="firstname" value="<?= $data['firstname'] ?>" required>
<input name="lastname" value="<?= $data['lastname'] ?>" required>
<input name="email" value="<?= $data['email'] ?>" required>
<input name="course" value="<?= $data['course'] ?>" required>

<br><br>

<button class="btn btn-edit" name="update">Update</button>
<a class="btn btn-delete" href="index.php">Cancel</a>

</form>

</div>

</div>

</body>
</html>