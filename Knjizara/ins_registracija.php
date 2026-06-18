<?php
include 'conn.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$role = 2;
$aktivan = 0;
// Priprema SQL upita sa placeholder-ima
$sql = "INSERT INTO user (username,role,email,password,aktivan) 
                    VALUES (:username,:role,:email,:password,:aktivan)";

// Pripremanje upita za izvršavanje
$stmt = $pdo->prepare($sql); //statment

// Vezivanje parametara
$stmt->bindParam(':username', $username);
$stmt->bindParam(':role', $role);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':password', $password);
$stmt->bindParam(':aktivan', $aktivan);

// Pokušaj izvršavanja upita

$stmt->execute();

header("Location:index.php?registracija=1");