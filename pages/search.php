


<!DOCTYPE html>
<html lang="en"></html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>search - Book Sanctuary</title>
</head>

<body>
    <header>
        <h1><a href="home.php">Book Sanctuary</a></h1>
        <nav>
            <ul>
                <li>Logged in as: <?php echo htmlspecialchars($currentUser); ?></li>
                <li><a href="home.php">Home</a></li>
  
                <li><a href="mybooks.php">MyBooks</a></li>
                <li><a href="logout.php">Sign out</a></li>
            </ul>
        </nav>
    </header>