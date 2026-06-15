<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "subscription_system"
);

if(!$conn){
    die("Database Connection Failed!");
}

// echo "Connected Successfully";

?>