<?php
include("../config/db.php");

$users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));

$payments = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM payments"));

$subscriptions = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM subscriptions"));

$activities = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM activities"));
?>

<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin')
{
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

h1{
    text-align:center;
    margin-top:30px;
}

.custom-container{
    display:flex;
    justify-content:center;
    gap:20px;
    margin-top:50px;
    flex-wrap:wrap;
}

.dashboard-cards{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
    margin-top:50px;
}

.card{
    width:250px;
    height:180px;
    background:white;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    transition:.3s;
}

.number{
    font-size:40px;
    color:blue;
}

a{
    text-decoration:none;
}

.card{
    height:220px;
    border:none;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
}

.dashboard-cards a{
    text-decoration:none;
    color:inherit;
}

.logout-btn{
    background:red;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
}

.card h2{
    font-size:35px;
    margin-bottom:20px;
    color:#333;
}

.card p{
    font-size:60px;
    margin-top:15px;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.number{
    font-size:40px;
    font-weight:bold;
    color:#007bff;
}

.users p{
    color:#2563eb;
}

.payments p{
    color:#16a34a;
}

.subscriptions p{
    color:#f59e0b;
}

.activities p{
    color:#dc2626;
}

</style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand" href="dashboard.php">
🚀 Admin Panel
</a>

<div>

<a class="btn btn-outline-light me-2" href="users.php">
Users
</a>

<a class="btn btn-outline-light me-2" href="payments.php">
Payments
</a>

<a class="btn btn-outline-light me-2" href="subscriptions.php">
Subscriptions
</a>

<a class="btn btn-outline-light me-2" href="activities.php">
Activities
</a>

<a class="btn btn-danger" href="../logout.php">
Logout
</a>

</div>

</div>
</nav>

<div class="container py-5">

    <h1 class="text-center fw-bold mb-5">
    Admin Dashboard 🚀
</h1>

    <div class="row g-4">

        <div class="col-md-3">
           <a href="users.php" style="text-decoration:none;">
<div class="card users">
        <h2>👥 Users</h2>
    <p><?php echo $users; ?></p>
</div>
</a>    
        </div>

       <div class="col-lg-3 col-md-6">
          <a href="payments.php" style="text-decoration:none;">
<div class="card payments">
    <h2>💳 Payments</h2>
    <p><?php echo $payments; ?></p>
</div>
</a>
        </div>

        <div class="col-md-3">
           <a href="subscriptions.php" style="text-decoration:none;">
<div class="card subscriptions">
        <h2>📦 Subscriptions</h2>
    <p><?php echo $subscriptions; ?></p>
</div>
</a>
        </div>

        <div class="col-md-3">
            <a href="activities.php" style="text-decoration:none;">
<div class="card activities">
    <h2>📊 Activities</h2>
    <p><?php echo $activities; ?></p>
</div>
</a>
        </div>

    </div>

</div>

</body>
</html>