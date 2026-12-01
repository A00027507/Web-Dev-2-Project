<?php
//this is just a logout file which distroys the session and takes you back to index which is login
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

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
</head>
<body>
    <h1>Sign Out</h1>
    <p>Are you sure you want to logout:  <?php echo htmlspecialchars($_SESSION['username']); ?>?</p>
    <form method="POST">
        <input type="submit" name="conferm_logout" value="Yes">
        <a href="home.php">Cancel</a>
    </form>
</body>
</html>