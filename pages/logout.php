<?php
//this is just a logout file which distroys the session and takes you back to index which is login
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}
session_destroy();
header("Location: ../index.php");

?>