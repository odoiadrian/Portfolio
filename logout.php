<!-- Resets all the $_SESSION variables and redirects to the homepage.  -->
<?php
session_start();
session_destroy();
header("Location: login.php");
exit();