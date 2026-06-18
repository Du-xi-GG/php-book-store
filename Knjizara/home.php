<?php session_start();?>
<?php include 'conn.php'; ?>

<?php
// Uzimamo nasumičnih 6 knjiga
$sql = "SELECT * FROM book ORDER BY RAND() LIMIT 6";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$popularneKnjige = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MyBookShop - Početna</title>
  <link rel="stylesheet" href="style3.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
  .hero {
    background-color: #d0ebff; /* nežna plava nijansa */
    padding: 3rem 0;
    text-align: center;
    color: #003366;
  }

  .hero h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
  }

  .hero p {
    font-size: 1.2rem;
    margin-top: 0;
  }
</style>


</head>
<body>
  <header>

    <div class="nav-left">
      <i class="fas fa-book-open"></i> MyBookShop
    </div>
    <div class="nav-right">
  <a href="home.php">Home</a>

  <?php if (isset($_SESSION['user_id'])): ?>
    <a href="korisnik.php">Books</a>
    <a href="cart.php">Cart</a>
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="book.php">Books</a>
    <a href="registracija.php">Register</a>
    <a href="index.php">Login</a>
  <?php endif; ?>

  <a href="contact.php">Contact</a>
</div>

  </header>

  <section class="hero">
  <h1>Welcome to MyBookShop</h1>
  <p>Find your next favorite book.</p>
  </section>


  <section class="popular-books" style="padding: 2rem;">
    <h2 style="text-align: center;">Popular Right Now</h2>
    <div class="book-container">
      <?php foreach ($popularneKnjige as $knjiga): ?>
        <div class="book-card">
          <div class="book-inner">
            <div class="book-front" style="background-image: url('uploads/<?php echo $knjiga['image']; ?>');">
              <div class="book-info">
                <strong><?php echo $knjiga['title']; ?></strong><br>
                <em><?php echo $knjiga['author']; ?></em>
              </div>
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
  </section>

  <section class="latest-books" style="padding: 2rem; background-color: #222;">
  <h2 style="text-align: center;">Latest additions to our collection</h2>
  <div class="book-container">
    <?php
      $sql = "SELECT * FROM book ORDER BY book_id DESC LIMIT 4";
      $stmt = $pdo->prepare($sql);
      $stmt->execute();
      $noveKnjige = $stmt->fetchAll();
      foreach ($noveKnjige as $knjiga):
    ?>
      <div class="book-card">
        <div class="book-inner">
          <div class="book-front" style="background-image: url('uploads/<?php echo $knjiga['image']; ?>');">
            <div class="book-info">
              <strong><?php echo $knjiga['title']; ?></strong><br>
              <em><?php echo $knjiga['author']; ?></em>
            </div>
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
</section>


  <script>
    function flipCard(card) {
      card.classList.toggle("flipped");
    }

    document.querySelectorAll(".book-card").forEach(card => {
      card.addEventListener("click", () => flipCard(card));
    });
  </script>
</body>
</html>
