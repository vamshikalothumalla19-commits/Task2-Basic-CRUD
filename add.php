<form method="POST">
Title: <input type="text" name="title"><br><br>
Content: <textarea name="content"></textarea><br><br>
<input type="submit" name="save" value="Save">
</form>

<?php
include 'db.php';

if(isset($_POST['save'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    mysqli_query($conn,
    "INSERT INTO posts(title,content)
    VALUES('$title','$content')");

    echo "Post Added Successfully";
}
?>