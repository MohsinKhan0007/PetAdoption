<?php
require_once 'config.php';

// Default admin credentials
$username = 'admin';
$email = 'admin@pawsandhearts.org';
$password = password_hash('admin123', PASSWORD_DEFAULT); // Change this password after first login

// Check if admin user already exists
$query = "SELECT id FROM users WHERE username = ? OR email = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ss", $username, $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    // Create admin user
    $query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "Admin user created successfully!<br>";
        echo "Username: admin<br>";
        echo "Password: admin123<br>";
        echo "Please change the password after first login.";
    } else {
        echo "Error creating admin user: " . mysqli_error($conn);
    }
} else {
    echo "Admin user already exists.";
}
?> 