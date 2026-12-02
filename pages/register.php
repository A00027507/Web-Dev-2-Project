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
                <input type="text" id="addressline2" name="addressline2" placeholder="Apartment, suite, etc." required>
            </div>
            <div>
                <label for="city">City: </label>
                <input type="text" id="city" name="city" placeholder="City" required>
            </div>
            <div>
                <label for="telephone">Telephone: </label>
                <input type="number" id="telephone" min="0" name="telephone" placeholder="Landline number" required>
            </div>
            <div>
                <label for="mobile">Mobile (10 digits): </label>
                <input type="tel" id="mobile" name="mobile" minlength="10" maxlength="10" inputmode="numeric"
                    pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    title="Mobile number must be 10 digits" placeholder="e.g. 0871234567" required>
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
            // Validate mobile is exactly 10 digits
            if (!preg_match('/^[0-9]{10}$/', $m)) {
                echo "<p style='color: red; font-weight: bold;'>Mobile number must be numeric and 10 characters.</p>";
            } elseif (strlen($p) !== 6) {
                echo "<p style='color: red;'>Password must be exactly 6 characters.</p>";
            } elseif ($p === $cp) {
                //this prevents sql injection
                $checkStmt = $conn->prepare("SELECT Username FROM Users WHERE Username = ?");
                $checkStmt->bind_param("s", $u);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();

                if ($checkResult->num_rows > 0) {
                    echo "<p style='color: red; font-weight: bold;'>Username already exists. Please choose another.</p>";
                } else {
                    //Insert new user safely with a prepared statement
                    $insertStmt = $conn->prepare("INSERT INTO Users (Username, Password, FirstName, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $insertStmt->bind_param("sssssssss", $u, $p, $n, $s, $a, $aa, $c, $t, $m);

                    if ($insertStmt->execute()) {
                        echo "<p style='color: green; font-weight: bold;'>New record created successfully</p>";
                    } else {
                        echo "<p style='color: red; font-weight: bold;'>Error creating account: " . $insertStmt->error . "</p>";
                    }

                    $insertStmt->close();
                }

                $checkStmt->close();
            } else {
                echo "<p style='color: red; font-weight: bold;'>Passwords do not match.</p>";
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