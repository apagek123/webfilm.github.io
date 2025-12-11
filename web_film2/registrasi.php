<?php
$koneksi = mysqli_connect("localhost", "root", "", "sistem_login");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$username = $_POST['username'];
$password = $_POST['password'];

$hashed = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password) VALUES ('$username', '$hashed')";

if (mysqli_query($koneksi, $query)) {
    echo "Registrasi berhasil! <a href='login.html'>Login sekarang</a>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>
