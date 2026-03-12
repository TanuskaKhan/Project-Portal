<?php
require_once 'config/db.php';

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE USER SET Password = ? WHERE Email = 'admin123@gmail.com'");
$stmt->bind_param("s", $hash);

if ($stmt->execute()) {
    echo "Admin password reset successfully.\n";
    echo "New Hash: " . $hash . "\n";
} else {
    echo "Error resetting password: " . $conn->error . "\n";
}

$stmt->close();
$conn->close();
?>