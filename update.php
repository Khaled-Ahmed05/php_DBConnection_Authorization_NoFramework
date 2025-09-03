<?php
    require_once("src/db/connection.php")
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

        <title>Update</title>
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
                            <a class="nav-link" href="logout.php">Log-out</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="select.php">Select</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="delete.php">Delete</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Update</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="src/db/connection.php">Test DB Connection</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="card" style="width: 18rem;">
            <p class="card-title pt-2">Updat a user info<br>(ID is required, and at least one of the rest)</p>
            <hr>
            <div class="card-body">
                
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
                    <input type="text" class="form-control mb-2" name="name" placeholder="Username">
                    <input type="email" class="form-control mb-2" name="email" placeholder="Email"> 
                    <input type="password" class="form-control mb-2" name="password" placeholder="Password">
                    <input type="text" class="form-control mb-2" name="ID" placeholder="ID" required>                
                    <input type="submit" class="btn btn-primary w-100" value="submit">
                </form>
            </div>
        </div>

        <footer class="fixed-bottom bg-info-subtle py-2">
            <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $id = $_POST['ID'];
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $password = $_POST['password'];
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    if (empty($id)) {
                        die("ID is required.");
                    }

                    if (empty($name) && empty($email) && empty($password)) {
                        die("At least one of Name, Email, or Password is required.");
                    }

                    if (!empty($name)) {
                        $sql = "UPDATE users SET name='$name' WHERE id='$id'";
                        $result = mysqli_query($conn, $sql);
                    } 
                    
                    if (!empty($email)) {
                        $sql = "UPDATE users SET email='$email' WHERE id='$id'";
                        $result = mysqli_query($conn, $sql);
                    } 
                    
                    if (!empty($password)) {
                        $sql = "UPDATE users SET password='$hashedPassword' WHERE id='$id'";
                        $result = mysqli_query($conn, $sql);
                    }
    
                    $sql = "SELECT id, name, email, password FROM users";
                    $result = mysqli_query($conn, $sql);
    
                    if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "id: " . $row["id"] . " - Name: " . $row["name"] . " - Email: " . $row["email"] . " - Password: " . $row["password"] . "<br>";
                    }
                    } else {
                    echo "0 results";
                    }
                }
            ?>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <script>
            <?php
                include 'js/script.js';
            ?>
        </script>
    </body>
</html>