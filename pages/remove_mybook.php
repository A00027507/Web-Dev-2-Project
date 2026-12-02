<?php
session_start();
include "../connection.php";
//check if there is a user logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

$currentUser = $_SESSION['username'];
$message = "";
$deleted = false;
$reservation = null;

//this runns when remove is clicked on the page.
if (isset($_POST["Remove"]) && isset($_POST["ISBN"])) {

    $ISBN = $conn->real_escape_string($_POST["ISBN"]);
    //this assigns the deletion of the book to a veriable
    $sql = "DELETE FROM Reservations WHERE ISBN = '$ISBN' AND Username = '$currentUser'";
    //this sets a veriable to make the book avalable in the books database
    $reserved ="UPDATE Books SET Reserved = 'N' WHERE ISBN = '$ISBN'";

    //this runnes the script in the veriables
    //if it removes the book from reservations then in books make it avalable
    if ($conn->query($sql) && $conn->affected_rows > 0) {
        $conn->query($reserved);
        $message = "BOOK removed successfully!";
        $deleted = true;
    } else {
        $message = "Error removing book: " . $conn->error;
    }
}

//this gets the isbn being deleted from the mybooks page and checks if its in the database
//then sets a veriable to that isbn
if (!$deleted && isset($_GET["ISBN"])) {
    $ISBN = $conn->real_escape_string($_GET["ISBN"]);
    $sql = "SELECT * FROM Reservations WHERE ISBN = '$ISBN'";
    $title = "SELECT * FROM Books WHERE ISBN = '$ISBN'";
    $result = $conn->query($sql);
    $titleresult = $conn->query($title);
    if ($result && $result->num_rows > 0) {
        $reservation = $result->fetch_assoc();
        $booktitle =  $titleresult->fetch_assoc();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remove book - Book Sanctuary</title>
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
<h1>Remove a reservation</h1>

<?php
if (!empty($message)) {
    echo "<p style='color: green;'>$message</p>";
}

if ($deleted) {
  
} elseif ($reservation) {
   
?>
    <p>Do you want to remove book:  <?php echo htmlentities($reservation['ISBN']) . ' - ' . htmlentities($booktitle['BookTitle']);?></p>

    <form method="POST">
        <input type="hidden" name="ISBN" value="<?php echo htmlentities($reservation['ISBN']); ?>">
        <input type="submit" name="Remove" value="Confirm removal">
        <a href="mybooks.php">Cancel</a>
    </form>
<?php
} elseif (isset($_GET["ISBN"])) {
    echo "<p>Book not found.</p>";
}

?>

<p><a href="mybooks.php">Back to My Books</a></p>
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


