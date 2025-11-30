<?php
require_once 'config.php';

// Get pet ID from URL
$pet_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch pet details
$query = "SELECT * FROM pets WHERE id = ? AND availability = 1 AND adoption_status IN ('available', 'pending')";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $pet_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pet = mysqli_fetch_assoc($result);

// If pet not found, redirect to pets page
if (!$pet) {
    header("Location: pets.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pet['name']); ?> - Paws & Hearts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#1d50c4',
                        secondary: '#1325cf',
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
        
        .pet-image {
            transition: transform 0.3s ease;
        }
        
        .pet-image:hover {
            transform: scale(1.02);
        }
        
        .feature-icon {
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <!-- Navbar (Same as other pages) -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="index.html" class="flex items-center">
                        <i class="fas fa-paw text-2xl text-primary mr-2"></i>
                        <span class="text-xl font-bold text-dark dark:text-white">Paws & Hearts</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="index.html" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Home</a>
                    <a href="pets.html" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Pets</a>
                    <a href="quiz.html" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Quiz</a>
                    <a href="donate.php" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Donate</a>
                    <button id="theme-toggle" class="p-2 rounded-lg bg-gray-200 dark:bg-gray-700">
                        <i class="fas fa-sun text-yellow-500 dark:hidden"></i>
                        <i class="fas fa-moon text-blue-300 hidden dark:block"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        <!-- Pet Details Section -->
        <section class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <!-- Pet Image -->
                    <div class="pet-image">
                        <img src="<?php echo htmlspecialchars($pet['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($pet['name']); ?>" 
                             class="w-full h-auto rounded-lg shadow-xl">
                    </div>
                    
                    <!-- Pet Information -->
                    <div class="space-y-6">
                        <h1 class="text-4xl font-bold text-dark dark:text-white"><?php echo htmlspecialchars($pet['name']); ?></h1>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="feature-card p-4 rounded-lg bg-white dark:bg-gray-800 shadow-md">
                                <div class="feature-icon text-2xl text-primary mb-2">
                                    <i class="fas fa-paw"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-dark dark:text-white">Breed</h3>
                                <p class="text-gray-600 dark:text-gray-300"><?php echo htmlspecialchars($pet['breed']); ?></p>
                            </div>
                            
                            <div class="feature-card p-4 rounded-lg bg-white dark:bg-gray-800 shadow-md">
                                <div class="feature-icon text-2xl text-primary mb-2">
                                    <i class="fas fa-birthday-cake"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-dark dark:text-white">Age</h3>
                                <p class="text-gray-600 dark:text-gray-300"><?php echo htmlspecialchars($pet['age']); ?> years old</p>
                            </div>
                            
                            <div class="feature-card p-4 rounded-lg bg-white dark:bg-gray-800 shadow-md">
                                <div class="feature-icon text-2xl text-primary mb-2">
                                    <i class="fas fa-<?php echo $pet['gender'] === 'male' ? 'mars' : 'venus'; ?>"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-dark dark:text-white">Gender</h3>
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <i class="fas fa-<?php echo $pet['gender'] === 'male' ? 'mars' : 'venus'; ?> mr-2"></i>
                                    <?php echo ucfirst($pet['gender']); ?>
                                </div>
                            </div>
                            
                            <div class="feature-card p-4 rounded-lg bg-white dark:bg-gray-800 shadow-md">
                                <div class="feature-icon text-2xl text-primary mb-2">
                                    <i class="fas fa-<?php echo $pet['size'] === 'small' ? 'cat' : ($pet['size'] === 'medium' ? 'dog' : 'horse'); ?>"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-dark dark:text-white">Size</h3>
                                <p class="text-gray-600 dark:text-gray-300"><?php echo ucfirst(htmlspecialchars($pet['size'])); ?></p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <h2 class="text-2xl font-bold text-dark dark:text-white">About <?php echo htmlspecialchars($pet['name']); ?></h2>
                            <p class="text-gray-600 dark:text-gray-300"><?php echo htmlspecialchars($pet['description']); ?></p>
                            
                            <h2 class="text-2xl font-bold text-dark dark:text-white">Personality</h2>
                            <p class="text-gray-600 dark:text-gray-300"><?php echo htmlspecialchars($pet['personality']); ?></p>
                        </div>
                        
                        <a href="#adopt-form" class="bg-primary hover:bg-secondary text-white font-bold py-3 px-8 rounded-full transition duration-300 transform hover:scale-105 inline-block">
                            Adopt <?php echo htmlspecialchars($pet['name']); ?>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Adoption Form Section -->
        <section id="adopt-form" class="py-12 bg-white dark:bg-gray-800">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-center mb-8 text-dark dark:text-white">Adoption Application</h2>
                
                <?php if (isset($_GET['error'])) { ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?php echo htmlspecialchars($_GET['error']); ?></span>
                    </div>
                <?php } ?>
                
                <form action="process_adoption.php" method="POST" class="space-y-6">
                    <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                            <input type="email" id="email" name="email" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone</label>
                            <input type="tel" id="phone" name="phone" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        </div>
                        
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Address</label>
                            <input type="text" id="address" name="address" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        </div>
                    </div>
                    
                    <div>
                        <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Why do you want to adopt <?php echo htmlspecialchars($pet['name']); ?>?</label>
                        <textarea id="reason" name="reason" rows="4" required
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"></textarea>
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" class="bg-primary hover:bg-secondary text-white font-bold py-3 px-8 rounded-full transition duration-300 transform hover:scale-105">
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <!-- Footer (Same as other pages) -->
    <footer class="bg-dark text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Paws & Hearts</h3>
                    <p class="text-gray-300">Making the world a better place for pets, one adoption at a time.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="index.html" class="text-gray-300 hover:text-primary">Home</a></li>
                        <li><a href="pets.html" class="text-gray-300 hover:text-primary">Pets</a></li>
                        <li><a href="quiz.html" class="text-gray-300 hover:text-primary">Quiz</a></li>
                        <li><a href="donate.php" class="text-gray-300 hover:text-primary">Donate</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact Us</h3>
                    <p class="text-gray-300">123 Pet Street, Animal City</p>
                    <p class="text-gray-300">Phone: 7976650215</p>
                    <p class="text-gray-300">Email: yugshrimali82@gmail.com</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-300">&copy; 2024 Paws & Hearts. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Theme Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const html = document.documentElement;

        if (localStorage.getItem('theme') === 'dark' || 
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
        }

        themeToggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        });
    </script>
</body>
</html> 