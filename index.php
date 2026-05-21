<a href="add.php">Add New Post</a><br><br>

<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM posts");

while($row = mysqli_fetch_assoc($result)){
    echo $row['title']." ";
    echo "<a href='edit.php?id=".$row['id']."'>Edit</a> ";
    echo "<a href='delete.php?id=".$row['id']."'>Delete</a><br>";
}
?>