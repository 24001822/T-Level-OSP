<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$dsn = "sqlite:my_database.db";
$pdo = new PDO($dsn);
$pdo->exec("
    CREATE TABLE IF NOT EXISTS user(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL,
        password TEXT NOT NULL
    )
");
$email = $_POST['signup_email']; 
$password = password_hash($_POST['signup_password'], PASSWORD_DEFAULT);
$name = $_POST['signup_name'];

$stmt = $pdo->prepare("INSERT INTO user (name, email, password) VALUES (?, ?, ?)");
$stmt->execute([$name, $email, $password]);
echo "Database and starting user table created successfully.\n";
?>

