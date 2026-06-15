<?php
include("../config/db.php");

$search = "";

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $result = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE name LIKE '%$search%'
    OR email LIKE '%$search%'
    ");
}
else
{
   
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    if($search != '')
    {
        $sql = "SELECT * FROM users
                WHERE name LIKE '%$search%'
                OR email LIKE '%$search%'";
    }
    else
    {
        $sql = "SELECT * FROM users";
    }

    $result = mysqli_query($conn, $sql);
}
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
<title>Manage Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<h1 class="mb-4">👥 Manage Users</h1>

<form method="GET" style="margin:20px 0;">
    <input type="text"
           name="search"
           placeholder="Search by name or email"
           value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>"
           style="padding:10px;width:300px;border:1px solid #ccc;border-radius:5px;">

    <button type="submit"
            style="padding:10px 15px;background:#007bff;color:white;border:none;border-radius:5px;">
        Search
    </button>
</form>

<div class="card shadow">

<div class="card-body">

<form method="GET" style="margin-bottom:20px;">
    <input type="text"
           name="search"
           placeholder="Search user by name or email"
           style="padding:10px;width:300px;">

    <button type="submit"
            style="padding:10px 15px;">
        Search
    </button>
</form>

<table class="table table-hover">

<thead class="table-primary">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Actions</th>
</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td>
<span class="badge bg-<?php echo $row['role']=='admin' ? 'danger' : 'success'; ?>">
<?php echo $row['role']; ?>
<td>

<a href="edit_user.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_user.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure?')"
class="btn btn-danger btn-sm">
Delete
</a>

</td>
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