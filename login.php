<?php
session_start();

if(isset($_POST['login'])){
    if($_POST['username'] === "admin" && $_POST['password'] === "1234"){
        $_SESSION['user'] = "admin";
        header("Location: index.php");
    } else {
        $error = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

<div class="login-box">
<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

</div>

</body>
</html>