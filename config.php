<?php
$host = "sql207.infinityfree.com";
$user = "if0_41584716";
$password = "u59tbIHEQgpz8";
$dbname = "if0_41584716_student_db";
$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>