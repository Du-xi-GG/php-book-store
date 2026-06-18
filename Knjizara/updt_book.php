<?php
include 'conn.php';

$book_id = $_POST["book_id"];
$title = $_POST["title"];
$author = $_POST["author"];
$genre = $_POST["genre"];
$price = $_POST["price"];
$stock = $_POST["stock"];
$description = $_POST["description"];


// Provera da li je poslata nova slika
if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
    $target_dir = "uploads/";
    $image_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image = $image_name;
    }
}

// SQL upit – različit u zavisnosti od toga da li je poslata nova slika
if ($image !== null) {
    $sql = "UPDATE book 
            SET title = :title, author = :author, genre = :genre, price = :price,
                stock = :stock, description = :description, image = :image
            WHERE book_id = :book_id";
} else {
    $sql = "UPDATE book 
            SET title = :title, author = :author, genre = :genre, price = :price,
                stock = :stock, description = :description
            WHERE book_id = :book_id";
}

$stmt = $pdo->prepare($sql);

// Zajednički parametri
$stmt->bindParam(':title', $title);
$stmt->bindParam(':author', $author);
$stmt->bindParam(':genre', $genre);
$stmt->bindParam(':price', $price);
$stmt->bindParam(':stock', $stock);
$stmt->bindParam(':description', $description);
$stmt->bindParam(':book_id', $book_id);

// Dodaj i sliku ako je nova poslata
if ($image !== null) {
    $stmt->bindParam(':image', $image);
}

$stmt->execute();

header("Location: administrator_book.php");
exit;
