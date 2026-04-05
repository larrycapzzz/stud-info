<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
include 'config.php';

if(isset($_POST['add'])){
    $conn->query("INSERT INTO students(firstname, lastname, email, course)
    VALUES('{$_POST['firstname']}','{$_POST['lastname']}','{$_POST['email']}','{$_POST['course']}')");
}

if(isset($_GET['delete'])){
    $conn->query("DELETE FROM students WHERE id=".$_GET['delete']);
}

$count = $conn->query("SELECT * FROM students")->num_rows;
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

<h2>Student Information System</h2>

<div class="card">
Total Students: <h1><?= $count ?></h1>
</div>

<form method="POST">
<input name="firstname" placeholder="First Name" required>
<input name="lastname" placeholder="Last Name" required>
<input name="email" placeholder="Email" required>
<input name="course" placeholder="Course" required>
<button name="add">Add</button>
</form>

<table>
<tr>
<th>ID</th>
<th>Firstname</th>
<th>Lastname</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM students");
while($row = $res->fetch_assoc()){
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['firstname'] ?></td>
<td><?= $row['lastname'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['course'] ?></td>
<td>
<a class= "btn btn-edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
<a class= "btn btn-delete" href="?delete=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>