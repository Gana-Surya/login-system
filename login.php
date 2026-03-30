<?php
session_start();
include 'config.php';

$userId = $_POST['userId'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE userId='$userId' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    header("Location: dashboard.php");
} else {
    $_SESSION['error'] = "Invalid Login";
    header("Location: index.php");
}
?>