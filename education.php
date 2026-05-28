<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education</title>
    <link rel="stylesheet" href="../Phase2/CSS2/reset.css">
    <link rel="stylesheet" href="../Phase2/CSS2/all.css">
    <link rel="stylesheet" href="../Phase2/CSS2/education.css?v=2">
    <link rel="stylesheet" href="../Phase2/CSS2/mobile.css" media="screen and (max-width: 768px)">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins&display=swap">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">

</head>
<body>
    <header>
        <h1>Education</h1>
        <!-- Navigation to the rest of the pages-->
        <nav>
            <a href = "index.php">Home</a>
            <a href = "viewBlog.php">Blog</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <section id = "level2">
            <h2>Level 2 Education</h2>
            <strong>Haberdashers' Aske's Crayford Academy - </strong><p>September 2016 - June 2020</p></br>
            <strong>Beths Grammar School - </strong><p>January 2020 - June 2023</p>
            <strong class = "edutype">GCSEs:</strong>
            <ul>
                <li>Biology - 9</li>
                <li>Chemistry - 9</li>
                <li>Computer Science - 9</li>
                <li>English Language - 9</li>
                <li>Physics - 9</li>
                <li>French - 8</li>
                <li>Mathematics - 8</li>
                <li>Economics - 7</li>
                <li>Geography - 7</li>
                <li>English Literature - 6</li>
            </ul>
        </section>

        <section id = "level3">
            <h2>Level 3 Education</h2>
            <strong>Beths Grammar School - </strong><p>September 2023 - June 2025</p>
            <strong class = "edutype">A-Levels:</strong>
            <ul>
                <li>Mathematics - A*</li>
                <li>Further Mathematics - A</li>
                <li>Physics - A</li>
                <li>Computer Science - B</li>
            </ul>
        </section>

        <section id = "level6">
            <h2>Level 6 Education</h2>
            <strong>Queen Mary University of London - </strong><p>September 2025 - To Date</p>
            <strong class = "edutype">Bachelor's Degree:</strong>
            <ul>
                <li>BSc FT Computer Science and Artificial Intelligence (AI)</li>
            </ul>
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