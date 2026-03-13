<?php
session_start();

include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");

    exit;
}


$result = mysqli_query($conn, "SELECT * FROM users");

?>



<h1>Welcome to Dashboard</h1>
<a href="auth/logout.php">Logout</a>

<hr>

<h2>All Users</h2>

<a href="crud/add.php"> Add New User</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>do it again</th> <!--- add this -->
        <th>do it</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <!-- $row['id'] -->
        <!-- $row['name'] -->
        <!-- $row['email'] -->
        <tr>
            <td> <?php echo $row['id']; ?> </td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td>
                <img src="data:image/jpeg;base64,<?php echo base64_encode($row['image']); ?>" width="80">
            </td>
            <td>
                <a href="crud/edit.php?id=<?php echo $row['id']; ?>">Edit |</a>

                <a href="crud/delete.php?id=<?php echo $row['id']; ?>"
                    onclick="return confirm('Are you sure?');">
                    Delete
                </a>
            </td>
        </tr>
    <?php } ?>

</table>

</body>

</html>