<?php

include("../config/db.php");

$id = (int)$_GET['id'];

mysqli_query($conn,
"DELETE FROM users
 WHERE id='$id'
 AND role!='admin'");

header("Location: users.php");
exit();

?>