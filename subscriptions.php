<?php
include("../config/db.php");

$result = mysqli_query($conn,
SELECT subscriptions.*, users.name
FROM subscriptions
JOIN users ON subscriptions.user_id = users.id
ORDER BY subscriptions.id DESC);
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
<title>Subscriptions</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<h1 class="mb-4">📦 Subscription Management</h1>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover">

<thead class="table-primary">

<tr>
<th>ID</th>
<th>User ID</th>
<th>Plan ID</th>
<th>Start Date</th>
<th>End Date</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['plan_id']; ?></td>
<td><?php echo $row['start_date']; ?></td>
<td><?php echo $row['end_date']; ?></td>

<td>
<span class="badge bg-success">
<?php echo $row['status']; ?>
</span>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>