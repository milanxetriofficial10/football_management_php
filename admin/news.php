<?php
require '../db/config.php'; // your existing DB connection

if(isset($_POST['add_news'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($image){
        move_uploaded_file($tmp, "../uploads/$image");
    }

    $sql = "INSERT INTO news (title, content, image) VALUES ('$title', '$content', '$image')";
    if($conn->query($sql)){
        $message = "News added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<h2>Admin - Add Football News</h2>
<?php if(isset($message)) echo "<p style='color:green;'>$message</p>"; ?>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="News Title" required><br><br>
    <textarea name="content" placeholder="News Content" required></textarea><br><br>
    <input type="file" name="image"><br><br>
    <button type="submit" name="add_news">Add News</button>
</form>
