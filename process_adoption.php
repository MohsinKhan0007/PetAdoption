<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Initialize variables
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $pet_id = (int)$_POST['pet_id'];
    $user_id = (int)$_SESSION['user_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    
    // Check if pet exists and is available
    $query = "SELECT id, adoption_status FROM pets WHERE id = ? AND availability = 1";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $pet_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $pet = mysqli_fetch_assoc($result);
    
    if (!$pet) {
        $error = "Pet not found.";
    } else if ($pet['adoption_status'] === 'adopted') {
        $error = "This pet has already been adopted.";
    } else {
        // Insert adoption request
        $query = "INSERT INTO adoption_requests (pet_id, user_id, name, email, phone, address, reason) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "iisssss", $pet_id, $user_id, $name, $email, $phone, $address, $reason);
        
        if (mysqli_stmt_execute($stmt)) {
            // Update pet status to pending if it's currently available
            if ($pet['adoption_status'] === 'available') {
                $query = "UPDATE pets SET adoption_status = 'pending' WHERE id = ?";
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "i", $pet_id);
                mysqli_stmt_execute($stmt);
            }
            
            // Store pet ID in session for success page
            $_SESSION['adoption_pet_id'] = $pet_id;
            
            // Redirect to success page
            header('Location: adoption-success.php');
            exit;
        } else {
            $error = "Error submitting adoption request: " . mysqli_error($conn);
        }
    }
}

// If there was an error, redirect back to pet details page with error message
$redirect_url = "pet-details.php?id=" . $pet_id;
if (!empty($error)) {
    $redirect_url .= "&error=" . urlencode($error);
}
header("Location: " . $redirect_url);
exit;
?> 