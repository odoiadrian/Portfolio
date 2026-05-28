<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <link rel="stylesheet" href="../Phase2/CSS2/reset.css">
    <link rel="stylesheet" href="../Phase2/CSS2/all.css">
    <link rel="stylesheet" href="../Phase2/CSS2/portfolio.css?v=2">
    <link rel="stylesheet" href="../Phase2/CSS2/mobile.css" media="screen and (max-width: 768px)">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins&display=swap">
    <link rel = "stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
</head>

<body>
    <header>
        <h1>Portfolio</h1>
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
        <section>
            <p>Currently, I have not been able to work on many projects outside of my university coursework. However, I plan to work on more projects in the future to further develop my skills and showcase my abilities.</p>

            <h2><a href="Python Chess.zip" download>A-Level NEA Coursework: Dice Chess</a></h2>

            <h3>Project Description</h3>
            <p>For my A-Level NEA coursework, I developed a game called Dice Chess in Python. The game is a variation of traditional chess, where players roll a die to determine which piece they can move. The number rolled corresponds to the piece they were able to move. For example, you could only move pawns if you rolled a 1, only move knights if you rolled a 2, and so on. The idea of the game was to add a nice twist to the classic game. This project allowed me to explore PyGame and NumPy, which were new to me at the time. It also helped me gain a deeper level of understanding in Object-Oriented Programming. Thanks to the project, I was able to refine my skills in Python.</p>

            <h3>Methodology Used</h3>
            <p>When developing, decided to use explanatory programming to create it. I looked at the structure of my design and what needed to be implemented, then started repeatedly coding and testing it until it was suitable to be use in the overall project. This allowed me to learn at an incredible rate and generate code quickly. However, it was a very inefficient methodology. Since I was learning while building, this lead to a lot of bugs in the code that could have been avoided had I taken a more structural approach. The trail and error approach also caused me to waste an unnecessary amount of time on testing and fixing bugs rather than adding better features. If I were to start this project from the beginning, I would use an agile approach. Whilst my explanatory approach and an agile approach are both iterative, the agile approach would allow for more planning beforehand. This could have reduced the amount of bugs and improved the maintainability of my code.</p>
        
            <h3>Challenges Faced</h3>
            <p>One of the main challenges I faced was learning how to use PyGame and NumPy for the first time. As mentioned previously, I used an explanatory approach, allowing me to learn as I code. However, this lead to me having to go back and implement the things I learnt in previous parts of the code, which was quite inefficient. To avoid this hurdle in the future, I will get a grasp of any unfamiliar concepts before I start coding. This will allow me to implement them correctly the first time, rather than having to go back and fix them later on. One way I may do this is use my explanatory approach on a seperate project to get a grasp of how to use the concept.</p> 
            <p>Another challenge I faced was managing the complexity of the project as it grew. Balancing the need for functionality with the desire for clean, maintainable code proved to be a significant challenge throughout the development process. This was because I needed to ensure the code worked with the appropriate features, while maintaining its readability and scalability, in case I would like to add more features in the future. Whilst this was managed well with comments, indentation, paragraphing and using separate files for different classes, I believe that I could have improved the readability further. I will need to refine the use of my comments and paragraphing in order to do so.</p>
            <p>The main challenged I faced was actually outside of my coding. I tried to add too many features at once, such as a login, different game modes and colour schemes. This distracted me from the main issue, which was building the actual game. The simple fix for this is explicitly seperating the main functionality from the additional features, ensuring the primary game was fully built first.</p>
        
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