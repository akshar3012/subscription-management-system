<?php
include("../config/db.php");

$id = (int)$_GET['id'];

$result = mysqli_query($conn,
"SELECT * FROM users WHERE id='$id'");

$user = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    mysqli_query($conn,"
    UPDATE users
    SET
    name='$name',
    email='$email',
    role='$role'
    WHERE id='$id'
    ");

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container py-5">

<div class="card shadow">

<div class="card-body">

<h2>Edit User</h2>

<form method="POST">

<label>Name</label>
<input type="text"
name="name"
class="form-control mb-3"
value="<?php echo $user['name']; ?>">

<label>Email</label>
<input type="email"
name="email"
class="form-control mb-3"
value="<?php echo $user['email']; ?>">

<label>Role</label>

<select name="role"
class="form-control mb-3">

<option value="user"
<?php if($user['role']=="user") echo "selected"; ?>>
User
</option>

<option value="admin"
<?php if($user['role']=="admin") echo "selected"; ?>>
Admin
</option>

</select>

<button type="submit"
name="update"
class="btn btn-success">
Update User
</button>

</form>

</div>

</div>

</div>

</body>
</html>