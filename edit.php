<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM posts WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $title = $_POST['title'];

    mysqli_query($conn,
    "UPDATE posts SET title='$title' WHERE id=$id");

    header("Location:index.php");
}
?>

<form method="POST">
<input type="text" name="title" value="<?php echo $row['title']; ?>">
<input type="submit" name="update" value="Update">
</form>