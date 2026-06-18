<?php
include 'conn.php';

$book_id = $_POST['book_id'];
$user_id = $_POST['user_id'];
$quantity = $_POST['quantity'];

// Provera da li postoji cena u bazi (sigurnosno)
$sql = "SELECT price FROM book WHERE book_id = :book_id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':book_id', $book_id);
$stmt->execute();
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die("Knjiga ne postoji.");
}

$total = $book['price'] * $quantity;

// INSERT u tabelu orders (proveri da ima kolone: user_id, book_id, quantity, total)
$sql = "INSERT INTO orders (user_id, book_id, quantity, total) 
        VALUES (:user_id, :book_id, :quantity, :total)";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':book_id', $book_id);
$stmt->bindParam(':quantity', $quantity);
$stmt->bindParam(':total', $total);
$stmt->execute();

// Povratak na korisničku stranu sa porukom
header("Location: korisnik.php?msg=uspesno");
exit;
?>

