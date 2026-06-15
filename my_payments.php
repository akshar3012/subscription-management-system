<?php
session_start();
include("config/db.php");

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"
SELECT *
FROM payments
WHERE user_id='$user_id'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Payments</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">
<div style="margin-bottom:20px;">
    <a href="dashboard.php">← Back to Dashboard</a>
</div>
<div class="container mt-5">

<h2>💳 My Payment History</h2>

<table class="table table-bordered mt-4">

<tr>
<th>ID</th>
<th>Amount</th>
<th>Method</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>₹<?php echo $row['amount']; ?></td>

<td><?php echo $row['payment_method']; ?></td>


<td><?php echo $row['payment_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>