<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$_SESSION['preview_title'] = $_POST['title'];
$_SESSION['preview_content'] = $_POST['post'];

header("Location: viewBlog.php?preview=true");
exit();