<?php include 'session_checker.php'; ?>
<?php include 'conn.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT book.title,
               book.author,
               book.genre,
               book.price,
               orders.order_id,
               orders.total
        FROM orders
        LEFT JOIN book ON orders.book_id = book.book_id
        WHERE user_id = :user_id";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$stavkeIzKorpe = $stmt->fetchAll(PDO::FETCH_ASSOC);

$suma = 0;
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta charset="UTF-8">
    <title>Moja korpa</title>
    <link rel="stylesheet" href="style7.css"> <!-- povezivanje CSS-a -->
</head>

<body>
    <header>
        <div class="nav-left">
            <i class="fas fa-book-open"></i> MyBookShop
        </div>
        <div class="nav-right">
            <a href="home.php">Home</a>
            <a href="korisnik.php">Books</a>
            <a href="logout.php">Logout</a>
        </div>
    </header>

    <main>
    <div class="cart-header">
        <div>Naziv</div>
        <div>Autor</div>
        <div>Žanr</div>
        <div>Cena</div>
        <div>Akcija</div>
    </div>

    <?php foreach ($stavkeIzKorpe as $stavka): 
        $cenaStavke = $stavka['total']; // cena za tu knjigu (količina × cena po kom)
        $suma += $cenaStavke;
    ?>
        <div class="cart-row">
            <form action="upd_korpa.php" method="POST">
                <input type="hidden" name="order_id" value="<?= $stavka['order_id'] ?>">
                <div><?= htmlspecialchars($stavka['title']) ?></div>
                <div><?= htmlspecialchars($stavka['author']) ?></div>
                <div><?= htmlspecialchars($stavka['genre']) ?></div>
                <div><?= number_format($cenaStavke, 2) ?> €</div>
                <div><a class="btn-delete" href="obrisi_iz_korpe.php?order_id=<?= $stavka['order_id'] ?>">Obriši</a></div>
            </form>
        </div>
    <?php endforeach; ?>

    <div class="ukupno">
        Ukupan račun: <strong><?= number_format($suma, 2) ?> €</strong>
    </div>
    </main>
</body>

</html>
