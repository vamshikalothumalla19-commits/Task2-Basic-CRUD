<?php
include 'db.php';

$id = $_GET['id'];

if(isset($_POST['update'])){
    $title = $_POST['title'];

    mysqli_query($conn,
    "UPDATE posts SET title='$title' WHERE id=$id");

    echo "Updated Successfully";
}
?>

<form method="POST">
Title: <input type="text" name="title"><br><br>
<input type="submit" name="update" value="Update">
</form>