<form method="POST">
Title: <input type="text" name="title"><br>
Content: <textarea name="content"></textarea><br>
<input type="submit" name="save">
</form>

<?php
include 'db.php';

if(isset($_POST['save'])){
    $title=$_POST['title'];
    $content=$_POST['content'];

    mysqli_query($conn,
    "INSERT INTO posts(title,content)
    VALUES('$title','$content')");

    echo "Post Added";
}
?>