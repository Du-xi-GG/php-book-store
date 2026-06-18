<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>

<?php
$user_id = $_SESSION['user_id'];

$sql = "SELECT book.book_id, book.title, book.author, book.genre, book.price, book.description, book.image FROM book";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$knjige = $stmt->fetchAll();

$sql = "SELECT book_id FROM orders WHERE user_id = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$mojaKorpa = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

$brojStavkiUMojojKorpi = count($mojaKorpa);

$poruka = "";
if (isset($_GET['msg']) && $_GET['msg'] == "uspesno") {
    $poruka = "Uspešno ste dodali knjigu u korpu!";
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style3.css">
    <meta charset="UTF-8">
    <title>Korisnik</title>
</head>
<body>
    <header>
        <div class="nav-left">
            <i class="fas fa-book-open"></i> MyBookShop
        </div>
        <div class="nav-right">
            <a href="home.php">Home</a>
            <a href="contact.php">Contact</a>
            <a href="logout.php">Logout</a>
        </div>
    </header>

    <main>
        <div class="info-bar">
            <p>Ulogovani ste kao korisnik sistema.</p>
        </div>

        <div class="top-row">
            <h2>Dostupne knjige</h2>
            <a class="cart-link" href="cart.php">Moja korpa <span class="cart-count"><?php echo $brojStavkiUMojojKorpi; ?></span></a>
        </div>

        <p class="success"><?php echo $poruka ?></p>

        <div class="book-container">
            <?php foreach ($knjige as $knjiga): ?>
                <div class="book-card" onclick="flipCard(this)">
                    <div class="book-inner">
                        <div class="book-front" style="background-image: url('uploads/<?php echo $knjiga['image']; ?>');">
                            <div class="book-info">
                                <strong><?php echo $knjiga['title']; ?></strong><br>
                                <em><?php echo $knjiga['author']; ?></em>
                            </div>

                            <form action="ins_korpa.php" method="post" onclick="event.stopPropagation();">
                                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                                <input type="hidden" name="book_id" value="<?php echo $knjiga['book_id']; ?>">

                                <div class="quantity-section">
                                    <button type="button" class="quantity-btn" onclick="decrease(this)">-</button>
                                    <input type="number" name="quantity" class="quantity-input" value="1" min="1">
                                    <button type="button" class="quantity-btn" onclick="increase(this)">+</button>
                                </div>

                                <div class="bottom-row">
                                    <div class="price-box"><?php echo $knjiga['price']; ?> EUR</div>
                                    <button type="submit" class="add-btn">Dodaj</button>
                                </div>
                            </form>
                        </div>

                        <div class="book-back">
                            <h3 class="back-title">Description</h3>
                            <p class="back-description"><?php echo $knjiga['description']; ?></p>
                            <p class="book-genre"><?php echo $knjiga['genre']; ?></p>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script>
        function increase(button) {
            const input = button.parentElement.querySelector('input');
            input.value = parseInt(input.value) + 1;
        }

        function decrease(button) {
            const input = button.parentElement.querySelector('input');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        function flipCard(card) {
            card.classList.toggle("flipped");
        }
    </script>
</body>
</html>
