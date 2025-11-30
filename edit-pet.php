<?php
session_start();
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

// Get pet ID from URL
$pet_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch pet details
$query = "SELECT *, COALESCE(is_vaccinated, 0) as is_vaccinated FROM pets WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $pet_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pet = mysqli_fetch_assoc($result);

if (!$pet) {
    header('Location: admin.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_pet'])) {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';
    $breed = $_POST['breed'] ?? '';
    $type = $_POST['type'] ?? '';
    $description = $_POST['description'] ?? '';
    $personality = $_POST['personality'] ?? '';
    $size = $_POST['size'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $is_vaccinated = isset($_POST['is_vaccinated']) ? 1 : 0;
    
    // Handle image upload if new image is provided
    $image_url = $pet['image_url']; // Keep existing image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Delete old image if it exists
            if ($pet['image_url'] && file_exists($pet['image_url'])) {
                unlink($pet['image_url']);
            }
            $image_url = $target_file;
        }
    }
    
    // Update pet in database
    $query = "UPDATE pets SET name = ?, age = ?, breed = ?, type = ?, description = ?, 
              personality = ?, size = ?, gender = ?, image_url = ?, is_vaccinated = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssssssssii", $name, $age, $breed, $type, $description, 
                          $personality, $size, $gender, $image_url, $is_vaccinated, $pet_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Pet updated successfully!";
        // Refresh pet data
        $query = "SELECT * FROM pets WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $pet_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $pet = mysqli_fetch_assoc($result);
    } else {
        $error = "Error updating pet: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet - Paws & Hearts</title>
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
                <div class="flex items-center space-x-4">
                    <a href="admin.php" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Back to Admin</a>
                    <form method="POST" action="logout.php" class="inline">
                        <button type="submit" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-6 text-dark dark:text-white">Edit Pet</h2>
                
                <?php if (isset($success)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pet Name</label>
                            <input type="text" id="name" name="name" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                                   value="<?php echo htmlspecialchars($pet['name']); ?>">
                        </div>
                        
                        <div>
                            <label for="age" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Age</label>
                            <input type="text" id="age" name="age" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                                   value="<?php echo htmlspecialchars($pet['age']); ?>">
                        </div>
                        
                        <div>
                            <label for="breed" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Breed</label>
                            <input type="text" id="breed" name="breed" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                                   value="<?php echo htmlspecialchars($pet['breed']); ?>">
                        </div>
                        
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
                            <select id="type" name="type" required
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                    <option value="dog" <?php echo $pet['type'] === 'dog' ? 'selected' : ''; ?>>Dog</option>
                                    <option value="rabbit" <?php echo $pet['type'] === 'rabbit' ? 'selected' : ''; ?>>Rabbit</option>
                                    <option value="cat" <?php echo $pet['type'] === 'cat' ? 'selected' : ''; ?>>Cat</option>
                                    <option value="hamster" <?php echo $pet['type'] === 'hamster' ? 'selected' : ''; ?>>Hamster</option>
                                    <option value="bird" <?php echo $pet['type'] === 'bird' ? 'selected' : ''; ?>>Bird</option>
                                    <option value="lizard" <?php echo $pet['type'] === 'lizard' ? 'selected' : ''; ?>>Lizard</option>
                                    <option value="turtle" <?php echo $pet['type'] === 'turtle' ? 'selected' : ''; ?>>Turtle</option>
                                    <option value="fish" <?php echo $pet['type'] === 'fish' ? 'selected' : ''; ?>>Fish</option>
                                    <option value="snake" <?php echo $pet['type'] === 'snake' ? 'selected' : ''; ?>>Snake</option>
                            </select>   
                        </div>
                        
                        <div>
                            <label for="size" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Size</label>
                            <select id="size" name="size" required
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                <option value="small" <?php echo $pet['size'] === 'small' ? 'selected' : ''; ?>>Small</option>
                                <option value="medium" <?php echo $pet['size'] === 'medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="large" <?php echo $pet['size'] === 'large' ? 'selected' : ''; ?>>Large</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gender</label>
                            <select id="gender" name="gender" required
                                    class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2">
                                <option value="male" <?php echo $pet['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo $pet['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>

                        <div id="vaccination-field" class="mb-4" style="display: none;">
                            <label class="flex items-center bg-white dark:bg-gray-700 p-4 rounded-lg border border-gray-200 dark:border-gray-600">
                                <input type="checkbox" name="is_vaccinated" value="1" class="form-checkbox text-primary focus:ring-primary"
                                       <?php echo $pet['is_vaccinated'] ? 'checked' : ''; ?>>
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Vaccinated</span>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                        <textarea id="description" name="description" rows="3" required
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"><?php echo htmlspecialchars($pet['description']); ?></textarea>
                    </div>
                    
                    <div>
                        <label for="personality" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Personality</label>
                        <textarea id="personality" name="personality" rows="3" required
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"><?php echo htmlspecialchars($pet['personality']); ?></textarea>
                    </div>
                    
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pet Image</label>
                        <?php if ($pet['image_url']): ?>
                            <div class="mb-4">
                                <img src="<?php echo htmlspecialchars($pet['image_url']); ?>" 
                                     alt="Current pet image" 
                                     class="w-32 h-32 object-cover rounded-lg">
                            </div>
                        <?php endif; ?>
                        <input type="file" id="image" name="image" accept="image/*"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        <p class="text-sm text-gray-500 mt-1">Leave empty to keep current image</p>
                    </div>
                    
                    <div class="flex space-x-4">
                        <button type="submit" name="update_pet"
                                class="bg-primary hover:bg-secondary text-white font-bold py-3 px-6 rounded-lg transition duration-300 transform hover:scale-105">
                            Update Pet
                        </button>
                        <a href="admin.php"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-6 rounded-lg transition duration-300">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // Function to toggle vaccination field visibility
        function toggleVaccinationField() {
            const typeSelect = document.getElementById('type');
            const vaccinationField = document.getElementById('vaccination-field');
            const selectedType = typeSelect.value;
            
            if (selectedType === 'dog' || selectedType === 'cat') {
                vaccinationField.style.display = 'block';
            } else {
                vaccinationField.style.display = 'none';
                // Uncheck the checkbox when hidden
                document.querySelector('input[name="is_vaccinated"]').checked = false;
            }
        }

        // Add event listener to type select
        document.getElementById('type').addEventListener('change', toggleVaccinationField);
        
        // Run on page load
        document.addEventListener('DOMContentLoaded', toggleVaccinationField);
    </script>
</body>
</html> 