<!-- asks the user to input an email address and password (Alternatively, this can also be included with index.php within the <aside> element). -->
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link rel="stylesheet" href="../Phase2/CSS2/reset.css">
    <link rel="stylesheet" href="../Phase2/CSS2/all.css">
    <link rel="stylesheet" href="../Phase2/CSS2/login.css?v=2">
    <link rel="stylesheet" href="../Phase2/CSS2/mobile.css" media="screen and (max-width: 768px)">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">

</head>

<body>
    <header>
        <h1>Login</h1>
        <nav>
            <a href = "index.php">Home</a>
            <a href = "viewBlog.php">Blog</a>
        </nav>
    </header>
    <main>
        <section class="login-section">
            <h2>Blogger Login</h2>
            <form action="loginProcess.php" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name ="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" minlength="8" required>
                </div>

                <div class="form-buttons">
                    <button type="submit">Login</button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>©Adrian Odoi 2026</p>
    </footer>

</body>

</html>