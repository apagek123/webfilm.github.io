<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "sistem_login");

$username = $_POST['username'];
$password = $_POST['password'];

// Ambil data user berdasarkan username
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

// Cek apakah username ada
if ($user) {

    // Verifikasi password hash
    if (password_verify($password, $user['password'])) {

        // Simpan session
        $_SESSION['username'] = $user['username'];

        // Redirect ke halaman utama
        header("Location: index.php");
        exit();

    } else {
        // Password salah
        echo "<script>
                alert('Password salah!');
                window.location='login.html';
              </script>";
    }

} else {
    // Username tidak ditemukan
    echo "<script>
            alert('Username tidak ditemukan!');
            window.location='login.html';
          </script>";
}
?>
