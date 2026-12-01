<?php
session_start();
//this just makes it so you have to be loged in to be on the page
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

$currentUser = $_SESSION['username'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Book Sanctuary</title>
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

    <main>
        <section>
            <h2>Find Your Next Great Read</h2>
            <p>Search our curated catalogue by title, author, or category to browse and reserve books.</p>
            <form action="home.php" method="get">
                <label>
                    <input type="search" name="search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" placeholder="Search by title or author…">
                </label>
                <button type="submit">Search books</button>
            </form>
        </section>

        <section>
            <?php //this puts a message already_reserved if you try resurve a book that is reserved and gets the error from the add_mybook file
            if (isset($_GET['error']) && $_GET['error'] === 'already_reserved'): ?>
                <p style="color: red; font-weight: bold;">This book is already reserved!</p>
            <?php endif; ?>

            <?php
            $user = $currentUser;

            include "../connection.php";
            //this is a veriable the holds the search contence from the form
            $search = isset($_GET['search']) ? trim($_GET['search']) : '';
            //this is the part of the limit to 5 rows of data a page and the other part is at the bottom
            $limit = 5;
            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
            if ($page < 1) $page = 1;
            $offset = ($page - 1) * $limit;

            //this runns when the user searches something that is not empty and compares it with all the books, catagorys,
            //and authers and then displays the ones that contain anything from the tables
            if ($search !== '') {
                $searchEscaped = $conn->real_escape_string($search);
                $query = "SELECT b.ISBN, b.BookTitle, b.Author, b.Edition, b.Year, b.Reserved, c.CategoryDescription
                FROM Books b 
                LEFT JOIN Categories c ON b.CategoryID = c.CategoryID 
                WHERE b.BookTitle LIKE '%$searchEscaped%' OR b.Author LIKE '%$searchEscaped%' OR c.CategoryDescription LIKE '%$searchEscaped%'
                limit $limit OFFSET $offset";
                echo "<p>Search results for: <strong>" . htmlspecialchars($search) . "</strong> (<a href='home.php'>Show all</a>)</p>";
            } else {
                //this runnes when the user enters nothing it displays the full table
                $query = "SELECT b.ISBN, b.BookTitle, b.Author, b.Edition, b.Year, b.Reserved, c.CategoryDescription 
                FROM Books b 
                LEFT JOIN Categories c ON b.CategoryID = c.CategoryID
                LIMIT $limit OFFSET $offset";
            }

            //this runnes the sql script and puts it in the result veriable
            $result = $conn->query($query);
            //this displays all the rows of data from the sql script
            if ($result && $result->num_rows > 0) {
                echo "<table border='1'>";
                echo "<thead><tr>";
                echo "<th>ISBN</th>";
                echo "<th>Title</th>";
                echo "<th>Author</th>";
                echo "<th>Edition</th>";
                echo "<th>Year</th>";
                echo "<th>Category</th>";
                echo "<th>Reserved</th>";
                echo "<th>ADD to MyBooks</th>";
                echo "</tr></thead>";
                echo "<tbody>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlentities($row['ISBN']) . "</td>";
                    echo "<td>" . htmlentities($row['BookTitle']) . "</td>";
                    echo "<td>" . htmlentities($row['Author']) . "</td>";
                    echo "<td>" . htmlentities($row['Edition']) . "</td>";
                    echo "<td>" . htmlentities($row['Year']) . "</td>";
                    echo "<td>" . htmlentities($row['CategoryDescription'] ?? '') . "</td>";
                    echo "<td>" . htmlentities($row['Reserved']) . "</td>";
                    echo ("<td>" . '<a href="add_mybook.php?ISBN=' . htmlentities($row["ISBN"]) . '">Reserve</a> ' . "</td>");
                    echo "</tr>";
                }

                echo "</tbody></table>";

            } else {
                echo "<p>No books found." . ($search !== '' ? " <a href='home.php'>View all books</a>" : "") . "</p>";
            }

           //this is the way the data stays filtered after search threw the pages
            $qString = $search !== '' ? '&search=' . urlencode($search) : '';
            //this is how to move accross pages and also changes the offset as $page is changing
            if ($page > 1) {
                echo "<a href='home.php?page=" . ($page - 1) . "$qString'>Previous page</a> ";
            }
            if ($result && $result->num_rows == $limit) {
                echo "<a href='home.php?page=" . ($page + 1) . "$qString'>Next page</a>";
            }

            $conn->close();
            ?>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Book Sanctuary. All rights reserved.</p>
    </footer>

   
</body>

</html>
