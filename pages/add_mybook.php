<?php
session_start();
include "../connection.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

$currentUser = $_SESSION['username'];
$isbn = $_GET['ISBN'] ?? $_POST['ISBN'] ?? '';
$rd = date('Y-m-d');


$bookSql = "SELECT * FROM Books WHERE ISBN = '$isbn'";
$bookResult = $conn->query($bookSql);
$book = $bookResult->fetch_assoc();

if (isset($_POST['add'])) {
    //this puts the script of all books in the reservation table that have the same isbn as the one selected to reserve into the veriable
    $checkSql = "SELECT ISBN FROM Reservations WHERE ISBN = '$isbn'";
    $checkResult = $conn->query($checkSql);
    //this checks if the book selected to be reserved is in reservations if not then it runs
    if ($checkResult && $checkResult->num_rows == 0) {
        //it inserts the book, username, and date into the table
        $sql = "INSERT INTO Reservations (ISBN, Username, ReservedDate) VALUES ('$isbn', '$currentUser', '$rd')";
        if ($conn->query($sql)) {
            //then it sets the book in books table to reserved
            $reserved = "UPDATE Books SET Reserved = 'Y' WHERE ISBN = '$isbn'";
            $message = "BOOK reserved successfully!";
            if (!$conn->query($reserved)) {
                die("error" . $conn->error);
            }
        } else {
            die("error making reservation" . $conn->error);
        }

    } else {
        $conn->close();
        header("Location: home.php?error=already_reserved");
        $message = "This book is already reserved.";
        exit();
    }
}
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve Book - Book Sanctuary</title>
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
    <h1>Reserve a book</h1>

    <?php
    if (isset($message)) {
        echo "<p>$message</p>";
    } elseif ($book) {
        ?>

        <p>Do you want to reserve book: <?php echo htmlentities($book['ISBN']) . ' - ' . htmlentities($book['BookTitle']); ?></p>

        <form method="POST">
            <input type="hidden" name="ISBN" value="<?php echo htmlentities($book['ISBN']); ?>">
            <input type="submit" name="add" value="Confirm reservation">
            <a href="search.php">Cancel</a>
        </form>
        <?php
    } else {
        echo "<p>Book not found.</p>";
    }
    ?>

    </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Book Sanctuary. All rights reserved.</p>
    </footer>

</body>

</html>

<?php
$conn->close();
?>
