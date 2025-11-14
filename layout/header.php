<!--?php

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "bukutamu";

$db = mysqli_connect($hostname, $username, $password, $database_name);

if ($db->connect_error) {
    echo "koneksi database rusak";
    die("error!");
}

?-->

<header>
    <h2>Website Buku Tamu</h2>
    <hr>
</header>
