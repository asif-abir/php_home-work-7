<?php

//database connert
$servername = 'localhost'; //server host
$username   = 'root'; //myadmin username
$password   = ''; // password
$dbname     = 'my_database'; //database name

$connecction = mysqli_connect($servername,$username,$password,$dbname);
if(!$connecction){
    die("connection failed". mysqli_connect_error());
}
$recv = $_REQUEST['id'];
$query = "DELETE FROM users WHERE id = $recv";
$run_delete_query = mysqli_query($connecction,$query);

if($run_delete_query){
    header("location: index.php?deleted");
}
?>