<?php
if ($_POST) {
    $con = mysqli_connect(
        "sql302.infinityfree.com",
        "if0_39976213",
        "dwQaIAGLWC",
        "if0_39976213_user"
    );

    if ($con) {
        echo "Database Connected";
    } else {
        echo "Try again!";
    }

    if ($_POST['email'] == '') {
        echo "<p>Email required!!</p>";
    } else if ($_POST['password'] == '') {
        echo "<p>Password required!!</p>";
    } else {
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $password = mysqli_real_escape_string($con, $_POST['password']);

        $query = "SELECT `id` FROM `record` WHERE `email` = '$email'";
        $result = mysqli_query($con, $query);

        if (mysqli_num_rows($result) > 0) {
            echo "<p>That email address has already been taken!!</p>";
        } else {
            $query = "INSERT INTO `record` (`email`, `password`) VALUES ('$email', '$password')";

            if (mysqli_query($con, $query)) {
                echo "<p>You have been signed up!</p>";
            } else {
                echo "<p>There was a problem signing you up - please try again later.</p>";
            }
        }
    }
}
?>

<form method = "post">
    <input type ="text" name ="email" placeholder = "Enter Your Email">
    <input type ="password" name ="password" placeholder = "Enter Your Password">
    <input type ="submit" value= "Login">
</form>
    