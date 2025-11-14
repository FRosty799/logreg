<?php

$hostname = "localhost:3306";
$username = "root";
$password = "";
$database_name = "bukutamu";

$db = new mysqli($hostname, $username, $password, $database_name);

if ($db->connect_error) {
    echo "koneksi database rusak";
    die("error!");
}

?>