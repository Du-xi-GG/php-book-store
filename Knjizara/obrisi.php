<?php
include 'conn.php';

$book_id = $_GET['book_id'];


$sql = "DELETE FROM `book` WHERE `book_id` = :book_id";

$stmt = $pdo->prepare($sql);

// Povezivanje parametara
$stmt->bindParam(':book_id', $book_id);

// Izvršavanje naredbe
$stmt->execute();


header("Location:administrator_book.php");