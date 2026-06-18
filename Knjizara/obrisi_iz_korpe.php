<?php

include 'conn.php';

$order_id = $_GET['order_id'];

$sql = "DELETE FROM orders WHERE order_id = :order_id";

// Pripremanje upita za izvršavanje
$stmt = $pdo->prepare($sql);

// Bindovanje parametara
$stmt->bindParam(':order_id', $order_id);

// Izvršavanje upita
$stmt->execute();


header("Location:korpa.php");
