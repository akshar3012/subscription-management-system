<?php
include("config/db.php");

$message = "";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

   if(mysqli_query($conn,$sql))
{
    $user_id = mysqli_insert_id($conn);

    mysqli_query($conn,"
        INSERT INTO activities(user_id,activity)
        VALUES('$user_id','User Registered')
    ");

    $message = "Registration Successful!";
}
    else
    {
        $message = "Email Already Exists!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
        }

        .container{
            width:350px;
            margin:80px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
        }

        input{
            width:100%;
            padding:10px;
            margin:8px 0;
        }

        button{
            width:100%;
            padding:10px;
            background:green;
            color:white;
            border:none;
            cursor:pointer;
        }

        h2{
            text-align:center;
        }

        p{
            text-align:center;
            color:green;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>User Registration</h2>

    <p><?php echo $message; ?></p>

    <form method="POST">

        <input type="text"
               name="name"
               placeholder="Enter Name"
               required>

        <input type="email"
               name="email"
               placeholder="Enter Email"
               required>

        <input type="password"
               name="password"      
               placeholder="Enter Password"
               required>

        <button type="submit" name="register">
            Register
        </button>

    </form>

</div>

</body>
</html>