<?php

$name = $_POST["name"];
$email = $_POST["email"];
$feedback = $_POST["feedback"];
$type = $_POST["type"];

$host = "localhost";
$dbname = "form_db";
$username = "root";
$password = "";

$conn = mysqli_connect($host,$username,$password,$dbname);
if (mysqli_connect_error())
{
    die("connection error : " . mysqli_connect_error());
}
echo "connection was successful.";

?>
