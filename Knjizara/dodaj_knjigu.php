<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>

<?php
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
    <title>Dodaj knjigu</title>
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
        <a href="administrator_book.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<main class="admin-main">
    <div class="book-card form-card">
        <form action="ins_knjiga.php" method="POST" enctype="multipart/form-data">
            <div class="book-inner">
                <div class="book-front">
                    <div class="form-group">
                        <label for="title">Naziv knjige</label>
                        <input id="title" type="text" name="title" required>
                    </div>

                    <div class="form-group">
                        <label for="author">Autor</label>
                        <input id="author" type="text" name="author" required>
                    </div>

                    <div class="form-group">
                        <label for="genre">Žanr</label>
                        <select id="genre" name="genre" required>
                            <option value="">-- Izaberi žanr --</option>
                            <?php foreach ($zanrovi as $zanr): ?>
                                <option value="<?php echo $zanr; ?>"><?php echo $zanr; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Opis</label>
                        <textarea id="description" name="description" rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">Slika (iz foldera uploads)</label>
                        <input type="file" name="image" accept="image/*" required>
                    </div>

                    <div class="bottom-section">
                        <div class="form-row">
                            <div>
                                <label for="stock">Broj komada</label>
                                <input id="stock" type="number" name="stock" min="0" required>
                            </div>
                            <div>
                                <label for="price">Cena</label>
                                <input id="price" type="number" name="price" step="0.01" min="0" required>
                            </div>
                        </div>

                        <button type="submit" class="submit-btn">Snimi</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

</body>
</html>
