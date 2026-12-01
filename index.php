<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Book Sanctuary</title>
</head>

<body>
    <header>
        <h1><a href="index.php">Book Sanctuary</a></h1>
        <nav>
            <ul>
                <li><a href="index.php">Login</a></li>
                <li><a href="pages/register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Welcome Back</h2>
        <p>Sign in to manage and view your reserved books</p>

        <form action="index.php" method="post">
            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
            </div>

            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <div>
                <button type="submit">Sign In</button>
            </div>

            <p>Don't have an account yet? <a href="pages/register.php">Register here</a></p>
        </form>

        <?php
        include "connection.php";

        if (isset($_POST['username']) && isset($_POST['password'])) {
            $u = $_POST['username'];
            $p = $_POST['password'];

            //this prevents sql injection
            $stmt = $conn->prepare("SELECT * FROM Users WHERE Username = ?");
            $stmt->bind_param("s", $u);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();

                // Check if password is the same as the one registered to that user
                if ($row['Password'] === $p) {
                    $_SESSION['username'] = $u;
                    header("Location: pages/home.php");
                    exit();
                } else {
                    echo "<p style='color: red; font-weight: bold;'>Incorrect password.</p>";
                }
            } else {
                echo "<p style='color: red; font-weight: bold;'>Username does not exist.</p>";
            }
            $stmt->close();
            $conn->close();
        }
        ?>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Book Sanctuary. All rights reserved.</p>
    </footer>

</body>

</html>