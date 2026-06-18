<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Document</title>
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


   <div class="wrapper">
        <form action="ins_registracija.php" method="post">
            <h1>Register</h1>
            <div class="input-box">
                <input type="text" placeholder="Username" id="username" name="username" required>
            </div>

            <div class="input-box">
                <input type="text" placeholder="Email" id="email" name="email" required>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn">Register</button>
            
        </form>
    </div>
</body>

</html>