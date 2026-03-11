<?php
include("../config/db.php");

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
                                                     
$user = mysqli_fetch_assoc($result);


if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $query = "UPDATE users SET name='$name', email='$email' WHERE id=$id";
    mysqli_query($conn, $query);

    header("Location: ../dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="POST">
    <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>
    <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>
    <button name="update">Update</button>
</form>

</body>
</html>
