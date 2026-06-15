<?php
session_start();
include("config/db.php");

$plan_id = $_GET['plan_id'];

$plan = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM plans WHERE id='$plan_id'")
);

$message = "";

if(isset($_POST['pay']))

    $user_id = $_SESSION['user_id'];

$check = mysqli_query($conn,"
SELECT *
FROM subscriptions
WHERE user_id='$user_id'
AND status='Active'
");

if(mysqli_num_rows($check) > 0)
{
    $message = "You already have an active subscription!";
}
else
{
{
    $method = $_POST['payment_method'];

    $user_id = $_SESSION['user_id'];

    $start_date = date("Y-m-d");
    $end_date = date("Y-m-d", strtotime("+30 days"));

    $amount = $plan['price'];

    // payment table
    mysqli_query($conn,"
    INSERT INTO payments
    (user_id,plan_id,amount,payment_method,payment_status)
    VALUES
    ('$user_id','$plan_id','$amount','$method','Success')
    ");

    // subscription table
    mysqli_query($conn,"
    INSERT INTO subscriptions
    (user_id,plan_id,start_date,end_date,status)
    VALUES
    ('$user_id','$plan_id','$start_date','$end_date','Active')
    ");

    mysqli_query($conn,"
INSERT INTO activities(user_id,activity)
VALUES(
'$user_id',
'User Purchased {$plan['plan_name']} Plan'
)
");

    header("Location: dashboard.php");
    exit();
}
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
        }

        .box{
            width:400px;
            margin:80px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
        }

        h2{
            text-align:center;
        }

        button{
            width:100%;
            padding:10px;
            background:green;
            color:white;
            border:none;
            margin-top:15px;
        }

        p{
            color:green;
            text-align:center;
        }
    </style>
</head>
<body>

<div class="box">

<h2>Payment Page</h2>

<p><?php echo $message; ?></p>

<h3>Plan: <?php echo $plan['plan_name']; ?></h3>

<h3>Amount: ₹<?php echo $plan['price']; ?></h3>

<form method="POST">    

<label>
<input type="radio" name="payment_method"
value="UPI" required>
UPI
</label>

<br><br>

<label>
<input type="radio" name="payment_method"
value="Card">
Card
</label>

<br><br>

<label>
<input type="radio" name="payment_method"
value="Net Banking">
Net Banking
</label>

<br><br>

<button type="submit" name="pay">
    Pay Now
</button>

</form>

</div>

</body>
</html>