<?php
include '../config.php';

$username = "adminisykariman";
$password = "isykarimanjaya";
$password_hashed = password_hash($password, PASSWORD_DEFAULT);

// Hapus data admin lama dan masukkan yang baru
mysqli_query($conn, "TRUNCATE TABLE admin");
$query = mysqli_query($conn, "INSERT INTO admin (user, pass) VALUES ('$username', '$password_hashed')");

if($query){
    echo "Berhasil! Username: <b>$username</b> dan Password berhasil diperbarui.<br>";
    echo "<a href='index.php'>Klik di sini untuk Login</a>";
} else {
    echo "Gagal memperbarui database.";
}
?>