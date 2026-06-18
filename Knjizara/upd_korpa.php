<?php
include 'conn.php';
$order_id = $_POST['order_id'];
$total = $_POST['total'];
// Priprema SQL upita za ažuriranje
$sql = "UPDATE orders SET total = :total WHERE order_id = :order_id";

// Pripremanje upita za izvršavanje
$stmt = $pdo->prepare($sql);

// Bindovanje parametara
$stmt->bindParam(':total', $total);
$stmt->bindParam(':order_id', $order_id);


// Izvršavanje upita
$stmt->execute();

header("Location:korpa.php");

