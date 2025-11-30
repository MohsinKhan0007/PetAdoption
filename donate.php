<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donor_name = $_POST['donor_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // Validate input
    if (empty($donor_name) || empty($email) || empty($amount)) {
        $error = "Please fill in all required fields.";
    } else {
        // Insert donation into database
        $query = "INSERT INTO donations (donor_name, email, amount, message) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssds", $donor_name, $email, $amount, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            header('Location: success.html');
            exit;
        } else {
            $error = "Error processing donation. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate - Paws & Hearts</title>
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
        
        .donation-card {
            transition: transform 0.3s ease;
        }
        
        .donation-card:hover {
            transform: translateY(-5px);
        }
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
                <div class="hidden md:flex items-center space-x-8">
                    <a href="index.html" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Home</a>
                    <a href="pets.html" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Browse Pets</a>
                    <a href="quiz.html" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Quiz</a>
                    <a href="donate.php" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Donate</a>
                    <button id="theme-toggle" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="fas fa-sun hidden dark:block"></i>
                    </button>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-dark dark:text-white">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-gray-800">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="index.html" class="block px-3 py-2 text-dark dark:text-white hover:text-primary dark:hover:text-primary">Home</a>
                <a href="pets.html" class="block px-3 py-2 text-dark dark:text-white hover:text-primary dark:hover:text-primary">Browse Pets</a>
                <a href="quiz.html" class="block px-3 py-2 text-dark dark:text-white hover:text-primary dark:hover:text-primary">Quiz</a>
                <a href="donate.php" class="block px-3 py-2 text-dark dark:text-white hover:text-primary dark:hover:text-primary">Donate</a>
                <button id="theme-toggle-mobile" class="block w-full text-left px-3 py-2 text-dark dark:text-white hover:text-primary dark:hover:text-primary">
                    <i class="fas fa-moon dark:hidden"></i>
                    <i class="fas fa-sun hidden dark:block"></i>
                    Toggle Theme
                </button>
            </div>
        </div>
    </nav>

    <!-- Donation Section -->
    <section class="pt-20 pb-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-dark dark:text-white mb-4">Support Our Mission</h1>
                <p class="text-lg text-gray-600 dark:text-gray-300">Your donation helps us provide care, shelter, and love to pets in need.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                <!-- Donation Options -->
                <div class="donation-card bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-dark dark:text-white mb-4">Quick Donation</h2>
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <button class="bg-primary hover:bg-secondary text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            ₹50
                        </button>
                        <button class="bg-primary hover:bg-secondary text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            ₹100
                        </button>
                        <button class="bg-primary hover:bg-secondary text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            ₹500
                        </button>
                        <button class="bg-primary hover:bg-secondary text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            ₹1500
                        </button>
                    </div>
                </div>

                <!-- Impact Info -->
                <div class="donation-card bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-dark dark:text-white mb-4">Your Impact</h2>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <i class="fas fa-paw text-primary text-2xl mr-4"></i>
                            <div>
                                <h3 class="font-semibold text-dark dark:text-white">₹100</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Feeds a pet for a week</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-home text-primary text-2xl mr-4"></i>
                            <div>
                                <h3 class="font-semibold text-dark dark:text-white">₹500</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Provides shelter for a month</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-heart text-primary text-2xl mr-4"></i>
                            <div>
                                <h3 class="font-semibold text-dark dark:text-white">₹1500</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Covers medical expenses</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Donation Form -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-dark dark:text-white mb-6">Donation Details</h2>
                
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                        <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Donation Form -->
                    <div>
                        <form method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="donor_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Full Name *</label>
                                    <input type="text" id="donor_name" name="donor_name" required
                                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email *</label>
                                    <input type="email" id="email" name="email" required
                                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                </div>
                            </div>
                            
                            <div>
                                <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Donation Amount *</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">₹</span>
                                    <input type="number" id="amount" name="amount" required min="1" step="0.01"
                                           class="w-full pl-8 pr-4 py-3 rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                </div>
                            </div>
                            
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Message (Optional)</label>
                                <textarea id="message" name="message" rows="4"
                                          class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"></textarea>
                            </div>
                            
                            <div class="flex items-center">
                                <input type="checkbox" id="newsletter" name="newsletter"
                                       class="rounded border-gray-300 text-primary focus:ring-primary">
                                <label for="newsletter" class="ml-2 text-sm text-gray-600 dark:text-gray-300">
                                    Subscribe to our newsletter for updates
                                </label>
                            </div>
                            
                            <button type="submit" 
                                    class="w-full bg-primary hover:bg-secondary text-white font-bold py-4 px-8 rounded-full transition duration-300 transform hover:scale-105">
                                Donate Now
                                <i class="fas fa-heart ml-2"></i>
                            </button>
                        </form>
                    </div>

                    <!-- QR Code Box -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border-2 border-primary">
                        <h3 class="text-xl font-bold text-dark dark:text-white mb-4 text-center">Scan QR Code to Donate</h3>
                        <div class="text-center">
                            <img src="img/qr.jpeg" alt="UPI QR Code" class="mx-auto mb-4 w-48 h-48">
                            <p class="text-gray-600 dark:text-gray-300 mb-2">Scan this QR code with any UPI app</p>
                            <div class="flex items-center justify-center space-x-2 text-primary">
                                <i class="fas fa-mobile-alt"></i>
                                <span>UPI ID: yugshrimali82-1@oksbi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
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
        const themeToggleMobile = document.getElementById('theme-toggle-mobile');
        const html = document.documentElement;

        // Set default theme to dark
        if (!localStorage.getItem('theme')) {
            html.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else if (localStorage.getItem('theme') === 'dark') {
            html.classList.add('dark');
        }

        function toggleTheme() {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        }

        themeToggle.addEventListener('click', toggleTheme);
        themeToggleMobile.addEventListener('click', toggleTheme);

        // Mobile Menu
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Quick Donation Buttons
        const quickDonationButtons = document.querySelectorAll('.donation-card button');
        const amountInput = document.querySelector('input[name="amount"]');

        quickDonationButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons
                quickDonationButtons.forEach(btn => {
                    btn.classList.remove('bg-secondary');
                    btn.classList.add('bg-primary');
                });
                
                // Add active class to clicked button
                button.classList.remove('bg-primary');
                button.classList.add('bg-secondary');
                
                // Get amount from button text and update input
                const amount = button.textContent.trim().replace('₹', '');
                amountInput.value = amount;
            });
        });

        // Handle amount input changes
        amountInput.addEventListener('input', () => {
            // Remove active class from all buttons when user types custom amount
            quickDonationButtons.forEach(btn => {
                btn.classList.remove('bg-secondary');
                btn.classList.add('bg-primary');
            });
        });
    </script>
</body>
</html> 