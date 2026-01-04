<?php
require '../db/config.php'; // include database connection

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    
    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];
    $targetDir = "../uploads/" . $imageName; // <-- fixed path
    
    if (move_uploaded_file($imageTmp, $targetDir)) {
        $stmt = $conn->prepare("INSERT INTO slides (title, description, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $description, $targetDir);
        $stmt->execute();
        $stmt->close();
        echo "<p style='color:green;'>Slide added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Failed to upload image.</p>";
    }
}
?>

<h2>Admin: Add Slide</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>
    
    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>
    
    <label>Image:</label><br>
    <input type="file" name="image" accept="image/*" required><br><br>
    
    <button type="submit" name="submit">Add Slide</button>
</form>
