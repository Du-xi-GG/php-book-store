<?php
include 'conn.php';

$user_id = $_GET['user_id'];
$status =  $_GET['status'];

$upit = "UPDATE user SET aktivan = :aktivan WHERE user_id = :user_id";

$stmt = $pdo->prepare($upit);
// Veži nove parametre
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':aktivan', $status);

// Izvrši ažuriranje
$stmt->execute();

header("Location:administrator.php");