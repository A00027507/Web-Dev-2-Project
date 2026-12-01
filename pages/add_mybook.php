<?php
session_start();
include "../connection.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

$currentUser = $_SESSION['username'];
$isbn = $_GET['ISBN'];
$rd = date('Y-m-d');
//this puts the script of all books in the reservation table that have the same isbn as the one selected to reserve into the veriable
$checkSql = "SELECT ISBN FROM Reservations WHERE ISBN = '$isbn'";
$checkResult = $conn->query($checkSql);
//this checks if the book selected to be reserved is in reservations if not then it runs
if ($checkResult && $checkResult->num_rows == 0) {
    //it inserts the book, username, and date into the table
    $sql = "INSERT INTO Reservations (ISBN, Username, ReservedDate) VALUES ('$isbn', '$currentUser', '$rd')";
    if ($conn->query($sql)){
        //then it sets the book in books table to reserved
        $reserved ="UPDATE Books SET Reserved = 'Y' WHERE ISBN = '$isbn'";
    }
    
    if (!$conn->query($reserved)){
        die("error". $conn->error);
    }

    $conn->close();
    header("Location: home.php");  
    exit();
    
} else {
    $conn->close();
    header("Location: home.php?error=already_reserved"); 
     exit();
}

?>