<?php

session_start();

include("../config/db.php");

$id = $_SESSION['user_id'];

$result = mysqli_query($conn,
"SELECT * FROM users WHERE id=$id");

$user = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $name = $_POST['name'];

    if($_FILES['image']['name']){

        $image = $_FILES['image']['name'];

        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp,
        "uploads/".$image);

        mysqli_query($conn,
        "UPDATE users SET
        name='$name',
        profile_pic='$image'
        WHERE id=$id");

    }else{

        mysqli_query($conn,
        "UPDATE users SET
        name='$name'
        WHERE id=$id");
    }

    echo "Profile Updated";
}

?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name"
value="<?php echo $user['name']; ?>">

<br><br>

<input type="file" name="image">

<br><br>

<button name="update">Update Profile</button>

</form>

<br>

<?php

if($user['profile_pic']){

echo "<img src='uploads/".$user['profile_pic']."' width='120'>";

}

?>