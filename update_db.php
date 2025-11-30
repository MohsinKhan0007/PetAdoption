<?php
require_once 'config.php';

// Create users table if it doesn't exist
$query = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (mysqli_query($conn, $query)) {
    echo "Users table created successfully!<br>";
} else {
    echo "Error creating users table: " . mysqli_error($conn) . "<br>";
}

// Add adoption_status column to pets table if it doesn't exist
$query = "ALTER TABLE pets ADD COLUMN IF NOT EXISTS adoption_status ENUM('available', 'pending', 'adopted') DEFAULT 'available'";
if (mysqli_query($conn, $query)) {
    echo "Pets table updated successfully!<br>";
} else {
    echo "Error updating pets table: " . mysqli_error($conn) . "<br>";
}

// Drop existing adoption_requests table if it exists
$query = "DROP TABLE IF EXISTS adoption_requests";
if (mysqli_query($conn, $query)) {
    echo "Old adoption_requests table dropped successfully!<br>";
} else {
    echo "Error dropping adoption_requests table: " . mysqli_error($conn) . "<br>";
}

// Create adoption_requests table with updated schema
$query = "CREATE TABLE adoption_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'approved', 'declined') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES pets(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
if (mysqli_query($conn, $query)) {
    echo "Adoption requests table created successfully!";
} else {
    echo "Error creating adoption requests table: " . mysqli_error($conn);
}
?> 