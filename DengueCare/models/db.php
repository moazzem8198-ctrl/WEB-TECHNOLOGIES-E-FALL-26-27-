<?php

$conn = mysqli_connect("127.0.0.1", "root", "root", "project", 8889);

if(!$conn)
{
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>
