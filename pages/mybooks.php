<?php
session_start();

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
    <title>My Books - Book Sanctuary</title>
</head>

<body>
    <header>
        <h1><a href="home.php">Book Sanctuary</a></h1>
        <nav>
            <ul>
                <li><span>Logged in as: <strong><?php echo htmlspecialchars($currentUser); ?></strong></span></li>
                <li><a href="home.php">Home</a></li>
                <li><a href="mybooks.php">MyBooks</a></li>
                <li><a href="logout.php">Sign out</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section>
            <h2>My Reserved Books</h2>
            <p>View and manage books you currently have reserved.</p>

            <?php

            include "../connection.php";

            $search = isset($_GET['q']) ? trim($_GET['q']) : '';
            $limit = 5;
            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
            if ($page < 1) $page = 1;
            $offset = ($page - 1) * $limit;

            $query = "SELECT r.ISBN, r.Username, b.BookTitle, r.ReservedDate FROM Reservations r JOIN Books b ON r.ISBN = b.ISBN WHERE r.Username LIKE '$currentUser' LIMIT $limit OFFSET $offset";
            $result = $conn->query($query);

            if ($result && $result->num_rows > 0) {
                echo "<table border='1'>";
                echo "<thead><tr>";
                echo "<th>ISBN</th>";
                echo "<th>Book</th>";
                echo "<th>User Name</th>";
                echo "<th>Reserved date</th>";
                echo "<th>Remove Reservation</th>";
                echo "</tr></thead>";
                echo "<tbody>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlentities($row['ISBN']) . "</td>";
                    echo "<td>" . htmlentities($row['BookTitle']) . "</td>";
                    echo "<td>" . htmlentities($row['Username']) . "</td>";
                    echo "<td>" . htmlentities($row['ReservedDate']) . "</td>";
                    echo("<td>" . '<a href="remove_mybook.php?ISBN=' . htmlentities($row["ISBN"]) . '">Remove</a> ' . "</td>");
                    echo "</tr>";
                }
                echo "</tbody></table>";
            }

            if ($page > 1) {
                echo "<a href='mybooks.php?page=" . ($page - 1) . "'>Previous page</a> ";
            }
            if ($result && $result->num_rows == $limit) {
                echo "<a href='mybooks.php?page=" . ($page + 1) . "'>Next page</a>";
            }


            $conn->close();
            ?>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Book Sanctuary. All rights reserved.</p>
    </footer>

    <script>

    </script>
</body>

</html>
