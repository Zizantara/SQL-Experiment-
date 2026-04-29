<?php
// Menggunakan PDO untuk keamanan lebih tinggi
$pdo = new PDO("mysql:host=localhost;dbname=db_latihan", "root", "");

$username = $_POST['username'];
$password = $_POST['password'];

// MENGGUNAKAN PREPARED STATEMENT
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
$stmt->execute([$username, $password]);

if ($stmt->rowCount() > 0) {
    echo "<h3>Login Berhasil (Safe Mode)!</h3>";
} else {
    echo "<h3>Login Gagal!</h3>";
}
?>