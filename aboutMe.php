<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me</title>
    <link rel = "stylesheet" href = "../Phase2/CSS2/reset.css">
    <link rel = "stylesheet" href = "../Phase2/CSS2/all.css">
    <link rel = "stylesheet" href = "../Phase2/CSS2/aboutMe.css">
    <link rel="stylesheet" href="../Phase2/CSS2/mobile.css" media="screen and (max-width: 768px)">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins&display=swap">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
</head>
<body>

    <!-- Header 
     This includes the main heading and the nav links to the rest of the website.-->
    <header>
        <h1>About Me</h1>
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

    <!-- Main content -->
    <main>
        <figure id="profile">
            <img src="../Phase2/Images/Adrian Odoi.jpg" alt="Me">
        </figure>
        <section class="about-section" id = "intro">
            <h2>Welcome to Adrian Odoi's website!</h2>
            <p>This is my website where I will be sharing my portfolio, education, skills and blog posts. I am a student at Queen Mary University of London studying Computer Science and Artificial Intelligence (AI). I am passionate about AI and I am excited to share my journey with you through this website.</p>
        </section>
        <section class="about-section" id = "about">
            <h2>About Me</h2>          
            <strong>Student at Queen Mary University of London studying Computer Science and Artificial Intelligence (AI). Currently on track of a First Class degree.</strong>
            <p>My aim is to gain expertise within the field of AI. In order to achieve my goal, I am aiming for a First Class in my bachelor's degree in Computer Science and AI. After a few additional years of education, I will then support my education with a Master's degree. This should equip me with the necessary skills, education and knowledge to excel and add value to the field.</p>
         </section>
    </main>

    <aside>
        <section class="about-section" id = "experience">
            <h2>Experience</h2>
            <div>
                <h3>Tuition Centre Administrator</h3>
                <p>As an Administrator at Tarich Tuition Centre, I was responsible for managing the day-to-day operations of the centre, including scheduling classes, managing student records, and communicating with parents. I also assisted with marketing and promotional activities to attract new students to the centre.</p>
            </div>
        </section>
    </aside>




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