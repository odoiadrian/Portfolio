<!-- adds a new post to a simple table within a MySQL database and redirects to
viewBlog.php.  -->
<?php
session_start();
include("db.php");

// optional: block access if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$title = $_POST['title'];
$post = $_POST['post'];
$date = date("Y-m-d H:i:s");

$sql = "INSERT INTO posts (title, content, created_at)
        VALUES ('$title', '$post', '$date')";

if ($conn->query($sql) === TRUE) {
    header("Location: /FWT/Phase2/viewBlog.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}