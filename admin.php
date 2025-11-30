<?php
session_start();
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

// Initialize variables
$success = '';
$error = '';

// Check if adoption_status column exists
$check_column_query = "SHOW COLUMNS FROM pets LIKE 'adoption_status'";
$column_result = mysqli_query($conn, $check_column_query);
$column_exists = mysqli_num_rows($column_result) > 0;

// Handle pet deletion
if (isset($_POST['delete_pet'])) {
    $pet_id = (int)$_POST['pet_id'];
    
    // Simple delete query without status check
    $query = "DELETE FROM pets WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $pet_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Pet deleted successfully!";
    } else {
        $error = "Error deleting pet: " . mysqli_error($conn);
    }
}

// Handle adoption status update
if (isset($_POST['update_status']) && $column_exists) {
    $pet_id = (int)$_POST['pet_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['adoption_status']);
    
    $query = "UPDATE pets SET adoption_status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $new_status, $pet_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Adoption status updated successfully!";
    } else {
        $error = "Error updating status: " . mysqli_error($conn);
    }
}

// Handle pet addition
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_pet'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $species = mysqli_real_escape_string($conn, $_POST['species']);
        $breed = mysqli_real_escape_string($conn, $_POST['breed']);
        $age = (int)$_POST['age'];
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $size = mysqli_real_escape_string($conn, $_POST['size']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $is_vaccinated = isset($_POST['is_vaccinated']) ? 1 : 0;
        
        // Handle image upload
        $image_url = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $file_name = uniqid() . '.' . $file_extension;
                $target_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_url = $target_path;
                }
            }
        }
        
        $query = "INSERT INTO pets (name, species, breed, age, gender, size, description, image_url, is_vaccinated) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssissssi", $name, $species, $breed, $age, $gender, $size, $description, $image_url, $is_vaccinated);
        
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Pet added successfully!";
        } else {
            $error_message = "Error adding pet: " . mysqli_error($conn);
        }
    }
}

// Fetch all pets
$query = "SELECT * FROM pets ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
    $error = "Error fetching pets: " . mysqli_error($conn);
    $pets = array();
} else {
    $pets = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Paws & Hearts</title>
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
        
        .pet-card {
            transition: transform 0.3s ease;
        }
        
        .pet-card:hover {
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
                <div class="flex items-center space-x-4">
                    <a href="admin.php" class="text-primary dark:text-primary">Manage Pets</a>
                    <a href="adoption-requests.php" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Adoption Requests</a>
                    <a href="adoption-management.php" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Adoption Management</a>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Add Pet Form -->
            <section class="mb-12">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-6 text-dark dark:text-white">Add New Pet</h2>
                    
                    <?php if (!empty($success)): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline"><?php echo htmlspecialchars($success); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($error)): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data" class="space-y-6" id="addPetForm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pet Name</label>
                                <input type="text" id="name" name="name" required
                                       class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2">
                            </div>
                            
                            <div>
                                <label for="age" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Age</label>
                                <input type="text" id="age" name="age" required
                                       class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2">
                            </div>
                            
                            <div>
                                <label for="breed" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Breed</label>
                                <input type="text" id="breed" name="breed" required
                                       class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2">
                            </div>
                            
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
                                <select id="type" name="type" required
                                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2">
                                    <option value="dog">Dog</option>
                                    <option value="rabbit">Rabbit</option>
                                    <option value="cat">Cat</option>
                                    <option value="hamster">Hamster</option>
                                    <option value="bird">Bird</option>
                                    <option value="lizard">Lizard</option>
                                    <option value="turtle">Turtle</option>
                                    <option value="fish">Fish</option>
                                    <option value="snake">Snake</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label for="size" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Size</label>
                                <select id="size" name="size" required 
                                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2">
                                    <option value="small">Small</option>
                                    <option value="medium">Medium</option>
                                    <option value="large">Large</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gender</label>
                                <select id="gender" name="gender" required
                                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2">
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                            <textarea id="description" name="description" rows="3" required
                                      class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2"></textarea>
                        </div>
                        
                        <div>
                            <label for="personality" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Personality</label>
                            <textarea id="personality" name="personality" rows="3" required
                                      class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2"></textarea>
                        </div>
                        
                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pet Image</label>
                            <input type="file" id="image" name="image" accept="image/*" required
                                   class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary transition duration-200 px-4 py-2"
                                   onchange="previewImage(this)">
                            <div class="mt-2">
                                <img id="image-preview" class="hidden w-32 h-32 object-cover rounded-lg border border-gray-200 dark:border-gray-600" alt="Image preview">
                            </div>
                        </div>
                        
                        <button type="submit" name="add_pet"
                                class="w-full bg-primary hover:bg-secondary text-white font-bold py-3 px-4 rounded-lg transition duration-300 transform hover:scale-105">
                            Add Pet
                        </button>
                    </form>
                </div>
            </section>
            
            <!-- Pets List -->
            <section>
                <h2 class="text-2xl font-bold mb-6 text-dark dark:text-white">Manage Pets</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($pets as $pet): ?>
                        <div class="pet-card bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                            <?php if (!empty($pet['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($pet['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($pet['name']); ?>"
                                     class="w-full h-48 object-cover">
                            <?php else: ?>
                                <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                    <i class="fas fa-paw text-4xl text-gray-400 dark:text-gray-500"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="p-4">
                                <h3 class="text-xl font-bold text-dark dark:text-white mb-2">
                                    <?php echo htmlspecialchars($pet['name']); ?>
                                </h3>
                                <p class="text-gray-600 dark:text-gray-300 mb-2">
                                    <?php echo htmlspecialchars($pet['breed']); ?> • 
                                    <?php echo htmlspecialchars($pet['age']); ?> years old
                                </p>
                                <p class="text-gray-600 dark:text-gray-300 mb-4">
                                    <?php echo htmlspecialchars($pet['description']); ?>
                                </p>
                                
                                <div class="flex space-x-2">
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this pet?');">
                                        <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">
                                        <button type="submit" name="delete_pet"
                                                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                                            Delete
                                        </button>
                                    </form>
                                    
                                    <a href="edit-pet.php?id=<?php echo $pet['id']; ?>"
                                       class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                                        Edit
                                    </a>
                                </div>
                            </div>
                            <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <i class="fas fa-<?php echo $pet['gender'] === 'male' ? 'mars' : 'venus'; ?> mr-2"></i>
                                <?php echo ucfirst($pet['gender']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </main>

    <script>
        // Image preview functionality
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Form validation
        document.getElementById('addPetForm').addEventListener('submit', function(e) {
            const imageInput = document.getElementById('image');
            if (imageInput.files.length === 0) {
                e.preventDefault();
                alert('Please select an image');
                return false;
            }
        });
    </script>
</body>
</html> 