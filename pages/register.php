<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Book Sanctuary</title>
</head>

<body>
    <header>
        <h1><a href="../index.php">Book Sanctuary</a></h1>
        <nav>
            <ul>
                <li><a href="../index.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Create an Account</h2>
        <p>Join Book Sanctuary to reserve books and track your reading list</p>

        <form action="register.php" method="post">
            <div>
                <label for="username">Username: </label>
                <input type="text" id="username" name="username" placeholder="Choose a username" required>
            </div>
            <div>
                <label for="password">Password: </label>
                <input type="Password" required minlength="6" maxlength="6" id="password" name="password"
                    placeholder="Choose a secure password" required>
            </div>
            <div>
                <label for="confpassword">Conferm Password: </label>
                <input type="Password" required minlength="6" maxlength="6" id="confpassword" name="confpassword"
                    placeholder="Choose a secure password" required>
            </div>
            <div>
                <label for="firstname">First Name: </label>
                <input type="text" id="firstname" name="firstname" placeholder="First name" required>
            </div>
            <div>
                <label for="surname">Surname: </label>
                <input type="text" id="surname" name="surname" placeholder="Surname" required>
            </div>
            <div>
                <label for="addressline1">Address Line 1: </label>
                <input type="text" id="addressline1" name="addressline1" placeholder="Street address" required>
            </div>
            <div>
                <label for="addressline2">Address Line 2: </label>
                <input type="text" id="addressline2" name="addressline2" placeholder="Apartment, suite, etc.">
            </div>
            <div>
                <label for="city">City: </label>
                <input type="text" id="city" name="city" placeholder="City" required>
            </div>
            <div>
                <label for="telephone">Telephone: </label>
                <input type="number" id="telephone" name="telephone" placeholder="Landline number">
            </div>
            <div>
                <label for="mobile">Mobile (10 digits): </label>
                <input type="number" id="mobile" name="mobile" placeholder="e.g. 0871234567" pattern="[0-9]{10}" required>
            </div>

            <div>
                <button type="submit">Create Account</button>
            </div>

            <p>Already have an account? <a href="../index.php">Sign in here</a></p>
        </form>

        <?php
        include "../connection.php";
        //this checks therse is a value entered on each part of the form and gets all the entered information on the form and putes it into veriables
        if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['confpassword']) && isset($_POST['firstname']) && isset($_POST['surname']) && isset($_POST['addressline1']) && isset($_POST['addressline2']) && isset($_POST['city']) && isset($_POST['telephone']) && isset($_POST['mobile'])) {

            $u = $_POST['username'];
            $p = $_POST['password'];
            $cp = $_POST['confpassword'];
            $n = $_POST['firstname'];
            $s = $_POST['surname'];
            $a = $_POST['addressline1'];
            $aa = $_POST['addressline2'];
            $c = $_POST['city'];
            $t = $_POST['telephone'];
            $m = $_POST['mobile'];

            //checkes if the password and conform password are the same if so add the info to users database
            if ($p == $cp) {
                $sql = "INSERT INTO Users (Username, Password, FirstName, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile) VALUES ('$u', '$p', '$n', '$s', '$a', '$aa', '$c', '$t', '$m')";

                if ($conn->query($sql) === TRUE) {
                    echo "<p style='color: green; font-weight: bold;'>New record created successfully</p>";
                } else {
                    echo "<p style='color: red; font-weight: bold;'>Error: " . $sql . "<br>" . $conn->error . "</p>";
                }
            }else{
                echo "<p style='color: red; font-weight: bold;'>Paswords do not match Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
            $conn->close();
        }

        ?>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Book Sanctuary. All rights reserved.</p>
    </footer>

</body>

</html>