<?php

session_start();

if($_SESSION['role'] != 'user'){
    die("Access Denied");
}

echo "<h1>Welcome User</h1>";

echo "Hello, " . $_SESSION['name'];

echo "<br><br>";

echo "<a href='../profile/edit_profile.php'>Edit Profile</a>";

echo "<br><br>";

echo "<a href='../auth/logout.php'>Logout</a>";

?>