<?php
// Generate password hashes for demo users
$passwords = [
    'admin123' => 'Admin',
    'teacher123' => 'Teacher',
    'student123' => 'Student',
    'parent123' => 'Parent'
];

foreach ($passwords as $pwd => $label) {
    $hash = password_hash($pwd, PASSWORD_BCRYPT, ['cost' => 10]);
    echo "$label ($pwd): $hash\n";
}
?>
