<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors',1);

$server = "localhost";
$user = "root";
$pass = "";
$db = "lostandfound_db";

$conn = mysqli_connect($server, $user, $pass, $db);

if(!$conn)
{
    die("connection failed". mysqli_connect_error());
}
?>