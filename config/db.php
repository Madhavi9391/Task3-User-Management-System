<?php
echo "PHP Working";
$conn = mysqli_connect("localhost","root","","apex_db");

if(!$conn){
    die("Connection Failed");
}
echo "<br>Database Connected";
?>