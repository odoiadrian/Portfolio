<!-- loads the home page for your website. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="../Phase2/CSS2/reset.css">
    <link rel="stylesheet" href="../Phase2/CSS2/all.css">
    <link rel="stylesheet" href="../Phase2/CSS2/index.css">
    <link rel="stylesheet" href="../Phase2/CSS2/mobile.css" media="screen and (max-width: 768px)">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
</head>

<body>
    <header>
        <h1>Home</h1>
        <!-- Navigation to the rest of the pages-->
        <nav>
            <a href="aboutMe.php">About Me</a>
            <a href="portfolio.php">Portfolio</a>
            <a href="education.php">Education</a>
            <a href="skills.php">Skills</a>
            <a href="viewBlog.php">Blog</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <section class="welcome">
            <h2>Welcome to My Portfolio</h2>
            <p>Explore my projects, education, and skills. Check out my blog for insights and updates.</p>
        </section>
    </main>

    <footer>
        <h3>Contact Me</h3>
        <nav>
            <a href="mailto:odoiadrian07@gmail.com"><img src="../Phase2/Images/Gmail.jpg" alt="Email"></a>
            <a href="https://www.linkedin.com/in/adrian-odoi-546829374/"><img src="../Phase2/Images/LinkedIn.jpg" alt="LinkedIn"></a>
            <a href="https://github.com/odoiadrian"><img src="../Phase2/Images/GitHub.jpg" alt="GitHub"></a>
        </nav>
        <p>©Adrian Odoi 2026</p>
    </footer>
</body>
</html>