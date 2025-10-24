<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db = new PDO('sqlite:database.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$email = $_POST['signup_email']; 
$password = password_hash($_POST['signup_password'], PASSWORD_DEFAULT);

$stmt = $db->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
$stmt->bindParam(':email', $email);
$stmt->bindParam(':password', $password);
$stmt->execute();
echo "Database and starting user table created successfully.\n";
?>