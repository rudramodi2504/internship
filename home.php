<?php
    session_start();

    if(!isset($_SESSION['user_email']))
    {
        header("location:login.php");
        exit();
    }
?>

<h1>welcome to my website <?php echo $_SESSION['user_email'];?></h1>

<a href="logout.php">logout</a>