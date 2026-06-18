<?php
include 'conn.php';

$title = $_POST["title"];
$author = $_POST["author"];
$genre = $_POST["genre"];
$price = $_POST["price"];
$stock = $_POST["stock"];
$description = $_POST["description"];
$image = $_POST["image"];

// Priprema SQL upita sa placeholder-ima
$sql = "INSERT INTO book (title, author, genre, price, stock, description, image) 
        VALUES (:title, :author, :genre, :price, :stock, :description, :image)";


// Pripremanje upita za izvršavanje
$stmt = $pdo->prepare($sql); //statment

// Vezivanje parametara
$stmt->bindParam(':title', $title);
$stmt->bindParam(':author', $author);
$stmt->bindParam(':genre', $genre);
$stmt->bindParam(':price', $price);
$stmt->bindParam(':stock', $stock);
$stmt->bindParam(':description', $description);
$stmt->bindParam(':image', $image);

$target_dir = "uploads/";
$image = basename($_FILES["image"]["name"]);
$target_file = $target_dir . $image;
move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);


// Pokušaj izvršavanja upita

$stmt->execute();

header("Location:administrator_book.php");