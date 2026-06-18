<!DOCTYPE html>
<html>

<head>
    <title>Prijava</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style2.css" />
</head>

<body>
    <header>
  <div class="logo">
    <i class="fas fa-book-open"></i> MyBookShop
  </div>
        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
            </ul>
        </nav>
    </header>

    <?php
    $poruka = "";
    if (isset($_GET['registracija'])) {
        if ($_GET['registracija'] == 1) {
            $poruka = "Vas nalog je registrovan, ceka se potvrda administratora";
        }
    }
    $greska = "";
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 1) {
            $greska = "Niste uneli parametre";
        }
        if ($_GET['error'] == 2) {
            $greska = "Pogresna sifra ili nepostojeci korisnik / neaktivan nalog";
        }
    }
    ?>

    <h1><?php echo $greska ?></h1>
    <h1><?php echo $poruka ?></h1>

    <div class="wrapper">
        <form action="check_user.php" method="post">
            <h1>Login</h1>
            <div class="input-box">
                <input type="text" placeholder="Username" id="username" name="username" required>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Password" id="password" name="password" required>
            </div>

            <div class="remember-forgot">
                <label><input type="checkbox">Remember me</label><a href="contact.php">Forgot password</a>
            </div>

            <button type="submit" class="btn">Login</button>
            
            <div class="register-link">
                <p>Don't have an account?<a href="registracija.php">Register</a></p>
            </div>
        </form>
    </div>

</body>

</html>