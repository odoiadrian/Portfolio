<!--  asks the user to post a blog entry. -->
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$title = isset($_GET['title']) ? $_GET['title'] : "";
$post = isset($_GET['post']) ? $_GET['post'] : "";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Blog Entry</title>

    <link rel="stylesheet" href="../Phase2/CSS2/reset.css">
    <link rel="stylesheet" href="../Phase2/CSS2/all.css">
    <link rel="stylesheet" href="../Phase2/CSS2/addEntry.css?v=1">
    <link rel="stylesheet" href="../Phase2/CSS2/mobile.css" media="screen and (max-width: 768px)">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
    <script src="js/addEntry.js"></script>
</head>

<body>

    <header>

        <h1>Portfolio Blog</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="viewBlog.php">View Blog</a>
            <a href="logout.php">Logout</a>
        </nav>

    </header>

    <main>

        <section class="entry-section">
            <h2>Add New Blog Post</h2>
            <form action="previewPost.php" method="POST">

                <div class="form-group">
                    <label for="title">Post Title</label>
                    <input type="text" id="title" name="title" value="<?php echo $title; ?>" required>
                </div>

                <div class="form-group">
                    <label for="post">Blog Content</label>
                    <textarea id="post" name="post" required><?php echo $post; ?></textarea>
                </div>

                <div class="form-buttons">
                    <button type="submit" name="action" value="preview">Preview</button>
                    <button type="button" id="clearBtn">Clear</button>
                </div>
            </form>
        </section>

    </main>

    <footer>
        <p>©Adrian Odoi 2026</p>
    </footer>

</body>
</html>