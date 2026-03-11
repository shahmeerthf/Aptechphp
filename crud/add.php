<?php
include("../config/db.php");

if (isset($_POST['add'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));

    $query = "INSERT INTO users (name, email, password, image)
              VALUES ('$name', '$email', '$pass', '$image')";

    mysqli_query($conn, $query);
    header("Location: ../dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
</head>
<body>

<h2>Add User</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="name" placeholder="Name" required><br><br>

    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="password" name="password" placeholder="Password" required><br><br>

    <input type="file" name="image" required><br><br>
    
    <button name="add">Add</button>
</form>

</body>
</html>
