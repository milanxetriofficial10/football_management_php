<?php
require './db/config.php'; // include database connection
require './includes/navbar.php';

$result = $conn->query("SELECT * FROM slides ORDER BY id DESC");
$slides = $result->fetch_all(MYSQLI_ASSOC);
// Fetch all news in descending order (latest first)
$result = $conn->query("SELECT * FROM top_news ORDER BY created_at DESC");
$news = $result->fetch_all(MYSQLI_ASSOC);
$newsList = $conn->query("SELECT * FROM news ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="./css/index.css">
<title>Responsive Auto Slider</title>
</head>
<body>

<div class="news-ticker-container">
    <div class="news-ticker">
        <?php foreach($news as $n): ?>
            <span><?= htmlspecialchars($n['title']) ?></span>
        <?php endforeach; ?>
    </div>
</div>
<div class="slider">
    <?php foreach($slides as $slide): ?>
        <div class="slide">
            <!-- FIXED PATH -->
            <img src="<?php echo 'uploads/' . basename($slide['image']); ?>" alt="<?php echo $slide['title']; ?>">
            <div class="text-overlay">
                <h2><?php echo $slide['title']; ?></h2>
                <p><?php echo $slide['description']; ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
let slideIndex = 0;
const slides = document.querySelectorAll(".slide");

function showSlides() {
    slides.forEach(s => s.classList.remove('active'));
    slideIndex++;
    if(slideIndex > slides.length) slideIndex = 1;
    slides[slideIndex-1].classList.add('active');
    setTimeout(showSlides, 4000);
}

showSlides();

</script>
<div class="container">
    <h1>Latest Football News</h1>

    <?php while($row = $newsList->fetch_assoc()): ?>
    <div class="news-card">
        <?php if($row['image']): ?>
            <img src="uploads/<?= $row['image'] ?>" alt="<?= $row['title'] ?>">
        <?php endif; ?>
        <h3><?= $row['title'] ?></h3>
        <p><?= $row['content'] ?></p>
    </div>
    <?php endwhile; ?>

</div>

<script>
const cards = document.querySelectorAll('.news-card');
window.addEventListener('scroll', () => {
    cards.forEach(card => {
        const rect = card.getBoundingClientRect();
        if(rect.top < window.innerHeight - 100){
            card.classList.add('show');
        }
    });
});
</script>
</body>
</html>
<style>
    .container { max-width: 1200px; margin:auto; padding:20px; }
.news-card {
    background:#fff; border-radius:10px; margin-bottom:20px;
    overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1);
    transform: translateY(50px); opacity:0; transition: all 0.7s ease;
}
.news-card img { width:100%; display:block; }
.news-card h3 { padding:15px; margin:0; font-size:1.5em; }
.news-card p { padding:0 15px 15px; color:#555; margin:0; }
.show { transform: translateY(0); opacity:1; }
@media (max-width:768px){ .news-card h3 { font-size:1.2em; } }
</style>
<?php require './includes/footer.php' ?>
