<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>

<?php 
$user = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM book";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$knjige = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Knjige - Administracija</title>
    <link rel="stylesheet" href="style5.css"> <!-- koristiš isti CSS kao za korisnike -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .search-box {
            margin: 20px auto;
            width: 60%;
            text-align: center;
        }

        .search-box input {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #333;
            border-radius: 5px;
        }
    </style>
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
    <a href="dodaj_knjigu.php" class="add-button">+ Dodaj knjigu</a>
    <div class="search-box">
    <input type="text" id="searchInput" placeholder="Pretraži po nazivu knjige ili autoru...">
    </div>


    <div class="book-container">
        <?php foreach ($knjige as $knjiga): ?>
            <div class="book-card">
                <div class="book-inner">
                    <div class="book-front" style="background-image: url('uploads/<?php echo $knjiga['image']; ?>');">
                        <div class="book-info-box">
                            <div class="title"><?php echo $knjiga['title']; ?></div>
                            <div class="info"><?php echo $knjiga['author']; ?></div>
                        </div>
                        <div class="bottom-section">
                                <div class="price"><?php echo $knjiga['price']; ?> EUR | <?php echo $knjiga['stock']; ?> kom</div>
                            <div class="book-buttons">
                                <a href="azuriraj.php?book_id=<?php echo $knjiga['book_id']; ?>">Ažuriraj</a>
                                <a href="obrisi.php?book_id=<?php echo $knjiga['book_id']; ?>">Obriši</a>
                            </div>
                        </div>

                    </div>
                    <div class="book-back">
                        <h4>Description</h4>
                        <div class="description"><?php echo $knjiga['description']; ?></div>
                        <div class="genre"><?php echo $knjiga['genre']; ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<script>
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.book-card');

    searchInput.addEventListener('keyup', function () {
        const query = this.value.toLowerCase();

        cards.forEach(card => {
            const title = card.querySelector('.title').textContent.toLowerCase();
            const author = card.querySelector('.info').textContent.toLowerCase(); // prvi .info je autor

            if (title.includes(query) || author.includes(query)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>

<script>
    document.querySelectorAll('.book-card').forEach(card => {
        card.addEventListener('click', function () {
            this.classList.toggle('flipped');
        });
    });
</script>



</body>
</html>
