<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

include("db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * 
        FROM users 
        WHERE email='$email' AND password='$password'";

$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $_SESSION['user'] = $email;
    header("Location: /FWT/Phase2/addEntry.php");
    exit();
}


else {
    // login failed
    echo "Invalid email or password";
}