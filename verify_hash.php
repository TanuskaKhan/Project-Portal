<?php
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
$candidates = ['admin123', 'user123', 'password', '123456', 'Admin123'];

foreach ($candidates as $pass) {
    if (password_verify($pass, $hash)) {
        echo "Match found: '$pass'\n";
        exit;
    }
}
echo "No match found among candidates.\n";
echo "Hash info: " . print_r(password_get_info($hash), true) . "\n";
?>
