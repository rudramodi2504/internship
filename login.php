<?php
session_start();
    $con = mysqli_connect('localhost','root','','internship');

    if(isset($_POST['click']))
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $qry = "SELECT * FROM `signup` WHERE `email`='$email' AND `password`='$password'";
        $run = mysqli_query($con,$qry);
        
        if(mysqli_num_rows($run) > 0)
        {
        $row = mysqli_fetch_assoc($run);
        $_SESSION['user_email'] = $row['email'];

        
            header("location:home.php");
            exit();
        }
        else
        {
            echo "<p style='color:red; text-align:center;'>Invalid email or password</p>";
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body{
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .box{
            background: white;
            padding: 25px;
            width: 300px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        input{
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #999;
            border-radius: 5px;
        }

        button{
            width: 100%;
            padding: 8px;
            background: #4a3aff;
            border: none;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover{
            background: #3322ee;
        }

        h3{
            text-align:center;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="box">
    <h3>Login</h3>

    <form action="" method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="click">Submit</button>
    </form>
</div>

</body>
</html>
