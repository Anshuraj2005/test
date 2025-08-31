<?php
session_start();

$correctUsername = 'Anshu';
$correctPassword = '123456';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === $correctUsername && $password === $correctPassword) {
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
    exit();
} else {
    echo "Invalid login credentials. <a href='index.php'>Try again</a>";
}
?>
