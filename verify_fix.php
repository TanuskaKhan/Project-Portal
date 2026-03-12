<?php
require_once 'config/db.php';

$email = 'admin123@gmail.com';
$password = 'admin123';

$stmt = $conn->prepare("SELECT Password FROM USER WHERE Email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['Password'])) {
        echo "SUCCESS: Password 'admin123' is valid for admin.\n";
    } else {
        echo "FAILURE: Password 'admin123' is INVALID for admin.\n";
    }
} else {
    echo "FAILURE: Admin user not found.\n";
}

$stmt->close();
$conn->close();
?>
