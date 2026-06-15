<?php
include("../config/db.php");

$result = mysqli_query($conn,SELECT payments.*, users.name
FROM payments
JOIN users ON payments.user_id = users.id
ORDER BY payments.id DESC);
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
<title>Payment History</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<h1 class="mb-4">💳 Payment History</h1>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover">

<thead class="table-success">

<tr>
<th>ID</th>
<th>User ID</th>
<th>Plan ID</th>
<th>Amount</th>
<th>Method</th>
<th>Status</th>
<th>Date</th>
</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['plan_id']; ?></td>
<td>₹<?php echo $row['amount']; ?></td>
<td><?php echo $row['payment_method']; ?></td>

<td>
<span class="badge bg-success">
<?php echo $row['payment_status']; ?>
</span>
</td>

<td><?php echo $row['payment_date']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>