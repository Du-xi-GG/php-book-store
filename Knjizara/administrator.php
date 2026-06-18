<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>

<?php 
$user = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT user_id, username, password, email, role, aktivan FROM user WHERE user_id != :user_id"; 
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$korisnici = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style4.css">
    <meta charset="UTF-8">
    <title>Pretraga korisnika</title>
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
        <a href="administrator_book.php">Book</a>
        <a href="logout.php">Logout</a>
    </div>
</header>



    <main class="admin-main">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Pretraži po korisničkom imenu ili emailu...">
        </div>

        <table class="admin-table" id="userTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>ID</th>
                    <th>Korisničko ime</th>
                    <th>Lozinka</th>
                    <th>Email</th>
                    <th>Uloga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($korisnici as $index => $korisnik): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo $korisnik['user_id']; ?></td>
                        <td><?php echo $korisnik['username']; ?></td>
                        <td><?php echo $korisnik['password']; ?></td>
                        <td><?php echo $korisnik['email']; ?></td>
                        <td><?php echo $korisnik['role']; ?></td>
                        <td>
                            <?php if ($korisnik['aktivan'] == 1): ?>
                                <a class="deaktiviraj-btn" href="aktivacija.php?status=0&user_id=<?php echo $korisnik['user_id']; ?>">Deaktiviraj</a>
                            <?php else: ?>
                                <a class="aktiviraj-btn" href="aktivacija.php?status=1&user_id=<?php echo $korisnik['user_id']; ?>">Aktiviraj</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <script>
        const searchInput = document.getElementById('searchInput');
        const table = document.getElementById('userTable').getElementsByTagName('tbody')[0];

        searchInput.addEventListener('keyup', function () {
            const query = this.value.toLowerCase();
            const rows = table.getElementsByTagName('tr');

            for (let row of rows) {
                const username = row.cells[2].textContent.toLowerCase();
                const email = row.cells[4].textContent.toLowerCase();

                if (username.includes(query) || email.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>
