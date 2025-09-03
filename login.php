<?php
    require_once("src/db/connection.php");

    session_start();

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $email = $_POST["email"];
        $password = $_POST["password"];
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);
        $row = $result -> fetch_assoc();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_email'] = $email;
            $_SESSION['user_password'] = $row['password'];
            $_SESSION['username'] = $row['name'];
                            
            echo "Login successful, welcome, " . $_SESSION['user_email'];
        } else {
            die("Email doesn't exist, create a user first.");
        }
    }

    if (isset($_SESSION['user_email'])) {
        header("Location: select.php");
    }
?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <style>
            <?php
                include 'styles/style.css';
            ?>
        </style>

        <title>login</title>
    </head>
    <body>
        <nav class="navbar fixed-top navbar-expand-lg bg-info-subtle">
            <div class="container-fluid">
                <a class="navbar-brand" href="register.php">Register</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Log-in</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Log-out</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="select.php">Select</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="delete.php">Delete</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="update.php">Update</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="src/db/connection.php">Test DB Connection</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="card" style="width: 18rem;">
            <p class="card-title pt-2">Log-in as a user</p>
            <hr>
            <div class="card-body">
                
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
                    <input type="email" class="form-control mb-2" name="email" placeholder="Email" required>
                    <input type="password" class="form-control mb-2" name="password" placeholder="Password" required>
                    <input type="submit" class="btn btn-primary w-100" value="submit">
                </form>
            </div>
        </div>

        <footer class="fixed-bottom bg-info-subtle py-2">
            <?php
                
            ?>
        </footer>

    </body>
</html>