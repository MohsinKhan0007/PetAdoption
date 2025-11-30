<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get the pet ID from the session if it exists
$pet_id = isset($_SESSION['adoption_pet_id']) ? $_SESSION['adoption_pet_id'] : null;
unset($_SESSION['adoption_pet_id']); // Clear the session variable

// If no pet ID, redirect to pets page
if (!$pet_id) {
    header('Location: pets.html');
    exit;
}

// Get pet details
$query = "SELECT name, image_url FROM pets WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $pet_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pet = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoption Request Submitted - Paws & Hearts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#8ECAE6',
                        secondary: '#219EBC',
                        accent: '#FFB703',
                        dark: '#023047',
                        light: '#FB8500',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="index.html" class="flex items-center">
                        <i class="fas fa-paw text-2xl text-primary mr-2"></i>
                        <span class="text-xl font-bold text-dark dark:text-white">Paws & Hearts</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16 min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 text-center">
                <div class="mb-6">
                    <i class="fas fa-check-circle text-6xl text-green-500"></i>
                </div>
                
                <h1 class="text-2xl font-bold text-dark dark:text-white mb-4">Adoption Request Submitted!</h1>
                
                <?php if ($pet): ?>
                <div class="mb-6">
                    <img src="<?php echo htmlspecialchars($pet['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($pet['name']); ?>"
                         class="w-32 h-32 object-cover rounded-full mx-auto mb-4">
                    <p class="text-lg text-gray-700 dark:text-gray-300">
                        You've requested to adopt <span class="font-semibold"><?php echo htmlspecialchars($pet['name']); ?></span>
                    </p>
                </div>
                <?php endif; ?>
                
                <p class="text-gray-600 dark:text-gray-400 mb-6">
                    Thank you for your adoption request! Our team will review your application and contact you soon.
                </p>
                
                <div class="space-y-4">
                    <a href="pets.html" 
                       class="block w-full bg-primary hover:bg-secondary text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                        View More Pets
                    </a>
                    <a href="index.html" 
                       class="block w-full bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                        Return to Home
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html> 