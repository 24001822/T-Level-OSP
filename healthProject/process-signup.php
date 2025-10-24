<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db = new PDO('sqlite:database.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$email = $_POST['email'];
$rPassword = password_hash($_POST['repeatPassword'] ,PASSWORD_DEFAULT);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

echo $rPassword . "<br />";
echo $password . "<br />";


if ($_POST['repeatPassword'] == $_POST['password']) {
    $stmt = $db->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->execute();
} else {
    echo "Passwords do not match!";
};

echo "Registration successful. <a href='login.php'>Login</a>";
?>