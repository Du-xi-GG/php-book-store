<?php session_start(); ?>


<!DOCTYPE html>
<html lang="sr">
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kontakt</title>
  <style>
    header {
  background-color: #000;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 30px;
  flex-wrap: wrap;
}

.logo {
  font-size: 20px;
  font-weight: bold;
  display: flex;
  align-items: center;
  gap: 10px;
}

.logo i {
  font-size: 22px;
  color: white;
}

nav ul {
  list-style: none;
  display: flex;
  gap: 20px;
  margin: 0;
  padding: 0;
}

nav ul li a {
  color: white;
  text-decoration: none;
  font-weight: bold;
  transition: color 0.3s;
}

nav ul li a:hover {
  color: darkorange;
}
    body {
      font-family: Arial, sans-serif;
      background-color: #222;
      color: white;
      margin: 0;
    }

    h1 {
      text-align: center;
      margin-bottom: 20px;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
      display: flex;
      gap: 40px;
      flex-wrap: wrap;
    }

    .contact-info {
      flex: 1 1 300px;
      background-color: #333;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.5);
    }

    .contact-info h2 {
      margin-top: 0;
      margin-bottom: 15px;
      border-bottom: 2px solid darkorange;
      padding-bottom: 5px;
    }

    .contact-info p {
      margin: 10px 0;
      font-size: 16px;
    }

    .map-container {
      flex: 1 1 400px;
      border-radius: 8px;
      overflow: hidden;
      min-height: 300px;
      box-shadow: 0 0 10px rgba(0,0,0,0.5);
    }

    iframe {
      width: 100%;
      height: 100%;
      border: none;
    }
  </style>
    
</head>
<body>
    <header>
  <div class="logo">
    <i class="fas fa-book-open"></i> MyBookShop
  </div>
  <nav>
    <ul>
      <li><a href="home.php">Home</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="korisnik.php">Books</a></li>
        <li><a href="cart.php">Cart</a></li>
        <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="book.php">Books</a></li>
        <li><a href="registracija.php">Registracija</a></li>
        <li><a href="index.php">Login</a></li>
      <?php endif; ?>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </nav>
</header>


  <h1>Kontakt</h1>
  <div class="container">
    <div class="contact-info">
      <h2>Naši podaci</h2>
      <p><strong>Ime i prezime:</strong> Dusan Milosevic</p>
      <p><strong>Email:</strong> d.milosevic@example.com</p>
      <p><strong>Telefon:</strong> +381 60 123 4567</p>
      <p><strong>Adresa:</strong> Ulica 123, Beograd, Srbija</p>
    </div>

    <div class="map-container">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2830.757038797497!2d20.46202161567705!3d44.81762657909895!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x475a65f0e9b4b7b7%3A0x6516c91b5db143b9!2sBelgrade%2C%20Serbia!5e0!3m2!1sen!2srs!4v1698200000000!5m2!1sen!2srs"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Mapa Beograda"
      ></iframe>
    </div>
  </div>
</body>
</html>
