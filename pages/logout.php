<?php
//this is just a logout file which distroys the session and takes you back to index which is login
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}
$currentUser = $_SESSION['username'];

if (isset($_POST['conferm_logout'])) {
    session_destroy();
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Out - Book Sanctuary</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1><a href="home.php">Book Sanctuary</a></h1>
        <nav>
            <ul>
                <li>Logged in as: <?php echo htmlspecialchars($currentUser); ?></li>
                <li><a href="home.php">Home</a></li>
                <li><a href="search.php">Search</a></li>
                <li><a href="mybooks.php">MyBooks</a></li>
                <li><a href="logout.php">Sign out</a></li>
            </ul>
        </nav>
    </header>
    <main>
    <section>
    <h1>Sign out</h1>
    <p>Are you sure you want to logout:  <?php echo htmlspecialchars($_SESSION['username']); ?>?</p>
    <form method="POST">
        <input type="submit" name="conferm_logout" value="Sign out">
        <a href="home.php">Cancel</a>
    </form>
    </section>
    </main>
     <footer>
        <p>&copy; <?php echo date("Y"); ?> Book Sanctuary. All rights reserved.</p>
    </footer>
</body>
</html>
