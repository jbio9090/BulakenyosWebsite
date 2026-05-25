<?php

// mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$name = "root";
$password = "";
$db = "bulakenyosDB";

$name = "root";
$password = "";


$con = new mysqli($host, $name, $password, $db);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}