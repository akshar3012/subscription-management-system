<?php
include("config/db.php");

$result = mysqli_query($conn,"SELECT * FROM plans");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Subscription Plans</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
            text-align:center;
        }

        h1{
            margin-top:30px;
        }

        .container{
            display:flex;
            justify-content:center;
            gap:30px;
            margin-top:50px;
        }

        .card{
            width:250px;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
        }

        .price{
            font-size:30px;
            color:green;
        }

        button{
            background:blue;
            color:white;
            border:none;
            padding:10px 20px;
            cursor:pointer;
            border-radius:5px;
        }
    </style>
</head>
<body>

<h1>Choose Your Plan</h1>

<div class="container">

<?php
while($row = mysqli_fetch_assoc($result))
{
?>
    <div class="card">

        <h2><?php echo $row['plan_name']; ?></h2>

        <p class="price">
            ₹<?php echo $row['price']; ?>
        </p>

        <a href="payment.php?plan_id=<?php echo $row['id']; ?>">
            <button>Subscribe</button>
        </a>

    </div>

<?php
}
?>

</div>

</body>
</html>