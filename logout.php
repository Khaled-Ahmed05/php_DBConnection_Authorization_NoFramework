<?php
    require_once("src/db/connection.php");

    session_start();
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
                            <a class="nav-link" href="login.php">Log-in</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Log-out</a>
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

        <div>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
                <input type="submit" value="Log-out" class="btn btn-primary">
            </form>
        </div>

        <footer class="fixed-bottom bg-info-subtle py-2">
            <?php
                if ($_SERVER['REQUEST_METHOD'] == "POST") {
                    session_destroy();
                }

                if (session_status() === PHP_SESSION_ACTIVE) {
                    echo "Hello, " . $_SESSION['username'];
                } else {
                    echo "You are NOT logged-in, please log-in.";
                }
            ?>
        </footer>

    </body>
</html>