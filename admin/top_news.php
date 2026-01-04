<?php
require '../db/config.php';
$message = "";

// ===== Add News =====
if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    if(!empty($title)){
        $sql = "INSERT INTO top_news (title) VALUES ('$title')";
        if(mysqli_query($conn, $sql)){
            $message = "News added successfully!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// ===== Update News =====
if(isset($_POST['update'])){
    $id = intval($_POST['id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $sql = "UPDATE top_news SET title='$title' WHERE id=$id";
    if(mysqli_query($conn, $sql)){
        $message = "News updated successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// ===== Delete News =====
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM top_news WHERE id=$id";
    if(mysqli_query($conn, $sql)){
        $message = "News deleted successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// ===== Fetch all news =====
$result = $conn->query("SELECT * FROM top_news ORDER BY created_at DESC");
$news_list = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Top News Management</title>
<style>
body {font-family: Arial, sans-serif; background:#f2f2f2; padding:30px;}
.container {max-width: 800px; margin:auto;}
form {background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); margin-bottom:20px;}
input[type=text] {width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;}
button {padding:10px 20px; border:none; border-radius:5px; cursor:pointer;}
button.add {background:#007bff; color:#fff;}
button.update {background:#28a745; color:#fff;}
button.delete {background:#dc3545; color:#fff;}
.message {text-align:center; color:green; margin-bottom:15px;}
table {width:100%; border-collapse: collapse; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 0 10px rgba(0,0,0,0.1);}
table th, table td {padding:12px; text-align:left; border-bottom:1px solid #ddd;}
table th {background:#007bff; color:#fff;}
a {text-decoration:none;}
</style>
</head>
<body>

<div class="container">
<h2 style="text-align:center;">Top News Management</h2>
<?php if($message) echo "<p class='message'>$message</p>"; ?>

<!-- ===== Add / Update Form ===== -->
<form method="POST">
    <input type="hidden" name="id" id="news_id">
    <input type="text" name="title" id="news_title" required placeholder="Enter news here">
    <button type="submit" name="submit" class="add" id="add_btn">Add News</button>
    <button type="submit" name="update" class="update" id="update_btn" style="display:none;">Update News</button>
</form>

<!-- ===== News List ===== -->
<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Added On</th>
        <th>Action</th>
    </tr>
    <?php foreach($news_list as $n): ?>
    <tr>
        <td><?= $n['id'] ?></td>
        <td><?= htmlspecialchars($n['title']) ?></td>
        <td><?= date('d M Y, h:i A', strtotime($n['created_at'])) ?></td>
        <td>
            <button onclick="editNews(<?= $n['id'] ?>, '<?= htmlspecialchars(addslashes($n['title'])) ?>')">Edit</button>
            <a href="?delete=<?= $n['id'] ?>" onclick="return confirm('Are you sure?');">
                <button class="delete">Delete</button>
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>

<script>
// ===== Populate form for editing =====
function editNews(id, title){
    document.getElementById('news_id').value = id;
    document.getElementById('news_title').value = title;
    document.getElementById('add_btn').style.display = 'none';
    document.getElementById('update_btn').style.display = 'inline-block';
}
</script>

</body>
</html>
