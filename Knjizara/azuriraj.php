<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>

<?php
$book_id = $_GET['book_id'];

$sql = "SELECT * FROM book WHERE book_id = :book_id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':book_id', $book_id);
$stmt->execute();
$azuriranjeKnjiga = $stmt->fetch(PDO::FETCH_ASSOC);

$upit = $pdo->prepare("SHOW COLUMNS FROM book LIKE 'genre'");
$upit->execute();
$kolona = $upit->fetch(PDO::FETCH_ASSOC);

$enumDefinicija = $kolona['Type'];
preg_match_all("/'([^']+)'/", $enumDefinicija, $matches);
$zanrovi = $matches[1];
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Ažuriraj knjigu</title>
    <link rel="stylesheet" href="style6.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="admin-header">
    <div class="header-left">
        <span class="admin-label">ADMIN PANEL</span>
    </div>
    <div class="header-center">
        <div class="logo-main">
            <i class="fas fa-book-open"></i> MyBookShop
        </div>
    </div>
    <div class="header-right">
        <a href="administrator.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<main class="admin-main">
    <div class="form-card">
        <form action="updt_book.php" method="POST" enctype="multipart/form-data" class="book-inner">
            <input type="hidden" name="book_id" value="<?php echo $book_id ?>">

            <div class="form-group">
                <label for="title">Naziv knjige</label>
                <input id="title" type="text" name="title" value="<?php echo $azuriranjeKnjiga['title']; ?>">
            </div>

            <div class="form-group">
                <label for="author">Naziv autora</label>
                <input id="author" type="text" name="author" value="<?php echo $azuriranjeKnjiga['author']; ?>">
            </div>

            <div class="form-group">
                <label for="genre">Žanr</label>
                <select name="genre" id="genre">
                    <?php foreach ($zanrovi as $zanr): ?>
                        <option value="<?php echo $zanr; ?>" <?php echo ($zanr == $azuriranjeKnjiga['genre']) ? 'selected' : ''; ?>>
                            <?php echo $zanr; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="stock">Broj komada</label>
                <input id="stock" type="number" min="0" name="stock" value="<?php echo $azuriranjeKnjiga['stock']; ?>">
            </div>

            <div class="form-group">
                <label for="description">Opis knjige</label>
                <textarea id="description" name="description"><?php echo $azuriranjeKnjiga['description']; ?></textarea>
            </div>

            <div class="form-group">
                <label for="price">Cena</label>
                <input id="price" type="number" step="0.01" min="0" name="price" value="<?php echo $azuriranjeKnjiga['price']; ?>">
            </div>

            <div class="form-group">
                <p><?php echo $azuriranjeKnjiga['image']; ?></p>
                <input type="file" name="image" id="image" accept="image/*">
            </div>
            <button type="submit" class="submit-btn">Snimi izmene</button>
        </form>
    </div>
</main>

</body>
</html>
