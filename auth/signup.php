<?php
include("../config/db.php");

if (isset ($_POST['signup'] ) ) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'],PASSWORD_DEFAULT);

    $query = "INSERT INTO users (name, email, password )
    VALUES ('$name', '$email', '$pass')";

    mysqli_query($conn, $query);
    header("Location: login.php");
}
?>
<form method="POST">

    <h2>Sign Up </h2>

    <input type="text" name="name" placeholder="Enter your Name" required >
    <br> 
    <br>

    <input type="Email" name="email" placeholder="Enter you Email" required >
    <br>
    <br>

    <input type="password" name="password" placeholder="...." required >

    <button name="signup">Register</button>

<a href="login.php" style="text-decoration: none; color: black; border: 1px solid black; padding: 5px;">Login</a>
</form>
