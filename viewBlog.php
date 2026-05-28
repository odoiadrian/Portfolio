<!-- displays blog posts stored in your table within the MySQL database on your server, and redirects the user to login.php if there is no entry. -->

<?php
session_start();
include("db.php");

$sql = "SELECT * FROM posts";
$result = $conn->query($sql);

$posts = [];
$swapped = false;

//Checks whether this is a preview
$previewMode = isset($_GET['preview']);

$previewTitle = "";
$previewContent = "";

if ($previewMode) {
    $previewTitle = $_SESSION['preview_title'];
    $previewContent = $_SESSION['preview_content'];
}

//Fetching posts
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

$months = [];

//Setting an array of months for the dropdown menu
foreach ($posts as $post) {
    $month = date("Y-m", strtotime($post['created_at']));
    $months[$month] = true; 
}

if (isset($_GET['month']) && $_GET['month'] != "") {
    $selectedMonth = $_GET['month'];

    $filteredPosts = [];

    foreach ($posts as $post) {
        if (strpos($post['created_at'], $selectedMonth) === 0) {
            $filteredPosts[] = $post;
        }
    }

    $posts = $filteredPosts;
}

//Sorting Algorithm
$conn->close();
for ($i = 0; $i < count($posts); $i++) {
    $swapped = false;
    for ($j = 0; $j < count($posts) - $i - 1; $j++) {
        if (strtotime($posts[$j]['created_at']) < strtotime($posts[$j + 1]['created_at'])) {
            $temp = $posts[$j];
            $posts[$j] = $posts[$j + 1];
            $posts[$j + 1] = $temp;
            $swapped = true;
        }
    }
    if (!$swapped) {
        break;
    }
}
?>

<!DOCTYPE html>
<html lang = "en">

<head>

    <meta charset = "UTF-8">
    <meta name = "viewport" content = "width=device-width, initial-scale=1.0">

    <title>Blog</title>

    <link rel="stylesheet" href="../Phase2/CSS2/reset.css">
    <link rel="stylesheet" href="../Phase2/CSS2/all.css">
    <link rel="stylesheet" href="../Phase2/CSS2/viewBlog.css">
    <link rel="stylesheet" href="../Phase2/CSS2/mobile.css" media="screen and (max-width: 768px)">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins&display=swap">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">

</head>

<body>

    <header>
        <h1>Blog</h1>
        <!-- Navigation to the rest of the pages-->
        <nav>
            <a href = "index.php">Home</a>
            <a href = "addEntry.php">Add Entry</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

        <?php if ($previewMode): ?>
            <h2>Preview</h2>

            <article class="blog-post">
                <p class="date"><?php echo date("Y-m-d H:i:s"); ?></p>
                <h2 class="title"><?php echo $previewTitle; ?></h2>
                <p class="content"><?php echo $previewContent; ?></p>
            </article>

            <form action="addPost.php" method="POST">

                <input type="hidden" name="title"
                    value="<?php echo $previewTitle; ?>">

                <input type="hidden" name="post"
                    value="<?php echo $previewContent; ?>">

                <button type="submit" class="button-style">Confirm Post</button>

            </form>

            <a class="button-style" href="addEntry.php?title=<?php echo urlencode($previewTitle); ?>&post=<?php echo urlencode($previewContent); ?>">
                Edit Post
            </a>

            <hr>

        <?php endif; ?>


        <form method="GET">
            <select class="button-style" name="month">
                <option value="">All Months</option>

                <?php foreach ($months as $month => $_): ?>
                    <option value="<?php echo $month; ?>">
                        <?php echo date("F Y", strtotime($month)); ?>
                    </option>
                <?php endforeach; ?>

            </select>
            <button class="button-style" type="submit">Filter</button>
        </form>

        <?php foreach ($posts as $post): ?>
            <article class="blog-post">
                <p class="date"><?php echo $post['created_at']; ?></p>
                <h2 class="title"><?php echo $post['title']; ?></h2>
                <p class="content"><?php echo $post['content']; ?></p>
            </article>
            <hr>
        <?php endforeach; ?>


    </main>

    <footer>
        <p>©Adrian Odoi 2026</p>
    </footer>

</body>

</html>