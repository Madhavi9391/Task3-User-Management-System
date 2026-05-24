<?php

include("../config/db.php");

$result = mysqli_query($conn,"SELECT * FROM users");

?>

<h2>User List</h2>

<a href="add_user.php">Add User</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['role']; ?></td>

<td>

<a href="edit_user.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a href="delete_user.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>