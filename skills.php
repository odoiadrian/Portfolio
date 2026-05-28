<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills</title>
    <link rel="stylesheet" href="../Phase2/CSS2/reset.css">
    <link rel="stylesheet" href="../Phase2/CSS2/all.css">
    <link rel="stylesheet" href="../Phase2/CSS2/skills.css?v=2">
    <link rel="stylesheet" href="../Phase2/CSS2/mobile.css" media="screen and (max-width: 768px)">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins&display=swap">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
</head>

<body>
        <!-- Header 
     This includes the main heading and the nav links to the rest of the website.-->
    <header>
        <h1>Skills</h1>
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
        <section class="skills">

            <h2>My Skills</h2>
            <p class="subtitle">Technologies and tools I use to build projects</p>

            <div class="skills-container">

                <div class="skill-category">
                    <h2>Programming</h2>

                    <div class="skill">
                        <span>Python</span>
                        <div class="bar"><div class="progress python"></div></div>
                    </div>

                    <div class="skill">
                        <span>Java</span>
                        <div class="bar"><div class="progress java"></div></div>
                    </div>

                    <div class="skill">
                        <span>JavaScript</span>
                        <div class="bar"><div class="progress js"></div></div>
                    </div>
                </div>


                <div class="skill-category">
                    <h2>Web Development</h2>

                    <div class="skill">
                        <span>HTML</span>
                        <div class="bar"><div class="progress html"></div></div>
                    </div>

                    <div class="skill">
                        <span>CSS</span>
                        <div class="bar"><div class="progress css"></div></div>
                    </div>
                </div>


                <div class="skill-category">
                    <h2>Tools</h2>

                    <div class="skill">
                        <span>Git</span>
                        <div class="bar"><div class="progress git"></div></div>
                    </div>
                </div>


                <div class="skill-category">
                    <h2>Concepts</h2>

                    <div class="skill">
                        <span>Data Structures</span>
                        <div class="bar"><div class="progress ds"></div></div>
                    </div>

                    <div class="skill">
                        <span>Algorithms</span>
                        <div class="bar"><div class="progress algo"></div></div>
                    </div>

                    <div class="skill">
                        <span>OOP</span>
                        <div class="bar"><div class="progress oop"></div></div>
                    </div>
                </div>

            </div>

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