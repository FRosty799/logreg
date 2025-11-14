<?php
include "service/database.php";

session_start();

if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
}

// $register_message = "";

if (isset($_POST['register'])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Algoritma sha256 menghasilkan hash sepanjang 64 karakter heksadesimal
    $hash_password = hash('sha256', $password);

    try {
        // Tambahkan User Baru kedatabase
        $sql = "INSERT INTO user (username, password) VALUES ('$username', '$hash_password')";

        // Cek Konfirmasi Password
        if ($db->query($sql)) {
            // $register_message = "User Baru Berhasil ditambahkan";
            echo "<script>";
            echo "alert('User Baru berhasil ditambahkan!');
                  window.location.href = 'index.php';";
            echo "</script>";
            
            // KEMBALI KE INDEX
            //header("Location: index.php");
            //exit;
        } else {
            echo "<script>";
            echo "alert('User Baru GAGAL, Silahkan Coba lagi!');";
            echo "</script>";
            // $register_message = "User Baru GAGAL, Silahkan Coba lagi!";
        }
    } catch (mysqli_sql_exception $e) {
        echo "<script>";
        echo "alert('User Sudah Ada, Silahkan Ganti yang lain!');";
        echo "</script>";
    }
    $db->close();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<?php include "service/database.php";?>
</head>
<body>
<?php include "layout/header.php";?>
<h3>DAFTAR AKUN</h3>
<?php
// $register_message
?>
<form action="register.php" method="POST">
    <input type="text" placeholder="username" name="username"/>
    <input type="password" placeholder="password" name="password"/>
    <button type="submit" name="register">Register</button>
    <button type="button" onclick="window.location.href='index.php'">Cancel</button>
</form>
<?php include "layout/footer.php";?>
</body>
</html>