<?php
include("../config/db.php");

$result = mysqli_query($conn,
SELECT activities.*, users.name
FROM activities
JOIN users ON activities.user_id = users.id
ORDER BY activities.id DESC);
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
<title>Activity Logs</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<h1 class="mb-4">📋 Activity Logs</h1>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover">

<thead class="table-warning">

<tr>
<th>ID</th>
<th>User ID</th>
<th>Activity</th>
<th>Date</th>
</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td>
<span class="badge bg-primary">
<?php echo $row['activity']; ?>
</span>
</td>

<td><?php echo $row['activity_date']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>