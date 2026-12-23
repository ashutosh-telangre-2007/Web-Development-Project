<?php
session_start();

// INPUT VALIDATION FUNCTION
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$login_error = "";
$signup_error = "";

// ----------------------------------
// LOGIN PROCESSING
// ----------------------------------

if (isset($_POST['login'])) {

    $username = test_input($_POST['Username']);
    $password = test_input($_POST['Password']);

    $link = mysqli_connect("db", "root", "root123", "test_db");

    if (!$link) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    $query = "SELECT * FROM usertable
              WHERE Username='$username'
              AND Password='$password'";

    $results = mysqli_query($link, $query);

    if (!$results) {
        die("Query failed: " . mysqli_error($link));
    }

    $row = mysqli_fetch_array($results);

    if ($row) {

        $_SESSION['username'] = $username;
        $_SESSION['mes'] = "true";

        mysqli_close($link);

        header("Location: home.php");
        exit();

    } else {

        $login_error = "Login failed. Invalid username or password.";

    }

    mysqli_close($link);
}

// ----------------------------------
// SIGNUP PROCESSING
// ----------------------------------

if (isset($_POST['signup'])) {

    $usernameSub = test_input($_POST['Username']);
    $password1 = test_input($_POST['Password']);
    $password2 = test_input($_POST['ConfirmPassword']);

    $link = mysqli_connect("db", "root", "root123", "test_db");

    if (!$link) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    if (empty($usernameSub)) {

        $signup_error = "Please fill username";

    } else if (empty($password1)) {

        $signup_error = "Please fill password";

    } else if (empty($password2)) {

        $signup_error = "Please fill confirm password";

    } else if ($password1 != $password2) {

        $signup_error = "Passwords don't match";

    } else {

        $query = "INSERT INTO usertable(Username, Password)
                  VALUES('$usernameSub', '$password1')";

        $results = mysqli_query($link, $query);

        if ($results) {

            mysqli_close($link);

            header("Location: login.php");
            exit();

        } else {

            $signup_error = "Registration failed: " . mysqli_error($link);

        }
    }

    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>College Shiksha</title>

    <link rel="stylesheet" type="text/css" href="Login.css">

    <link rel="icon" href="jagran_logo1.jpg" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css?family=Quicksand&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" type="text/css"
          href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body>

<div>

    <!-- LOGIN SECTION -->

    <div class="form" id="login">

        <div class="box">

            <h3>LOGIN</h3>

            <div class="social-container">

                <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>

                <a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a>

                <a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a>

            </div>

            <?php
                if (!empty($login_error)) {
                    echo $login_error;
                }
            ?>

            <form action="login.php" method="POST">

                <input class="input" type="text"
                       name="Username"
                       placeholder="Username"
                       required>
                <br>

                <input class="input" type="password"
                       name="Password"
                       placeholder="Password"
                       required>
                <br>

                <input class="button" type="submit"
                       name="login"
                       value="LOGIN">
                <br>

                <a id="oksignup">Sign Up here</a> |
                <a href="#">Forgot Password?</a>

            </form>

        </div>

    </div>


    <!-- SIGNUP SECTION -->

    <div class="form reg" id="signup">

        <div class="box">

            <h3>SIGN UP</h3>

            <div class="social-container">

                <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>

                <a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a>

                <a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a>

            </div>

            <?php
                if (!empty($signup_error)) {
                    echo $signup_error;
                }
            ?>

            <form action="login.php" method="POST">

                <input class="input" type="text"
                       name="Username"
                       placeholder="Username"
                       required>
                <br>

                <input class="input" type="password"
                       name="Password"
                       placeholder="Password"
                       required>
                <br>

                <input class="input" type="password"
                       name="ConfirmPassword"
                       placeholder="Confirm Password"
                       required>
                <br>

                <input class="button" type="submit"
                       name="signup"
                       value="SIGN UP">
                <br>

                <a id="oklogin">Login Here</a>

            </form>

        </div>

    </div>

</div>


<script
    src="https://code.jquery.com/jquery-3.3.1.min.js"
    integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8="
    crossorigin="anonymous">
</script>

<script type="text/javascript" src="Login.js"></script>

</body>
</html>
