<?php
// File: /admin/reset_password.php
require_once '../config/database.php';

// Password baru yang diinginkan
$new_password = 'admin123';
$username = 'admin';

// Enkripsi password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

try {
    // Update database
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
    $stmt->execute([$hashed_password, $username]);
    
    echo "<h1>Sukses!</h1>";
    echo "Password untuk user <b>$username</b> berhasil direset menjadi: <b>$new_password</b><br>";
    echo "Hash baru: $hashed_password<br><br>";
    echo "<a href='login.php'>Klik di sini untuk Login</a>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>