<?php
session_start();
$loginMessage = '';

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
                    $loginMessage = "Incorrect password.";
                }
            } else {
                $loginMessage = "Username does not exist.";
            }
            $stmt->close();
            $conn->close();
        }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Book Sanctuary</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
        <section>
        <h2>Welcome back</h2>
        <p>Sign in to explore the library and manage your reserved books.</p>
        <?php if ($loginMessage !== ''): ?>
            <p class="notice notice-error" role="alert"><?php echo htmlspecialchars($loginMessage); ?></p>
        <?php endif; ?>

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
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Book Sanctuary. All rights reserved.</p>
    </footer>

</body>

</html>
