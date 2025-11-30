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

// Handle status updates
if (isset($_POST['update_status'])) {
    $pet_id = (int)$_POST['pet_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $query = "UPDATE pets SET adoption_status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $new_status, $pet_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Pet status updated successfully!";
    } else {
        $error = "Error updating pet status: " . mysqli_error($conn);
    }
}

// Fetch all pets with their adoption status
$query = "SELECT p.*, 
          COUNT(ar.id) as total_requests,
          SUM(CASE WHEN ar.status = 'pending' THEN 1 ELSE 0 END) as pending_requests
          FROM pets p
          LEFT JOIN adoption_requests ar ON p.id = ar.pet_id
          GROUP BY p.id
          ORDER BY p.created_at DESC";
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
    <title>Adoption Management - Paws & Hearts</title>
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
                    <a href="admin.php" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Manage Pets</a>
                    <a href="adoption-requests.php" class="text-dark dark:text-white hover:text-primary dark:hover:text-primary">Adoption Requests</a>
                    <a href="adoption-management.php" class="text-primary dark:text-primary">Adoption Management</a>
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
            <h1 class="text-3xl font-bold mb-8 text-dark dark:text-white">Adoption Management</h1>
            
            <?php if (!empty($success)) { ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php } ?>
            
            <?php if (!empty($error)) { ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php } ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($pets as $pet) { ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                        <div class="relative">
                            <?php if (!empty($pet['image_url'])) { ?>
                                <img src="<?php echo htmlspecialchars($pet['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($pet['name']); ?>"
                                     class="w-full h-48 object-cover">
                            <?php } else { ?>
                                <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                    <i class="fas fa-paw text-4xl text-gray-400 dark:text-gray-500"></i>
                                </div>
                            <?php } ?>
                            <div class="absolute top-2 right-2">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    <?php if ($pet['adoption_status'] === 'available') { 
                                        echo 'bg-green-100 text-green-800';
                                    } else if ($pet['adoption_status'] === 'pending') {
                                        echo 'bg-yellow-100 text-yellow-800';
                                    } else {
                                        echo 'bg-red-100 text-red-800';
                                    } ?>">
                                    <?php echo ucfirst($pet['adoption_status']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h2 class="text-xl font-bold text-dark dark:text-white mb-2">
                                <?php echo htmlspecialchars($pet['name']); ?>
                            </h2>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">
                                <?php echo htmlspecialchars($pet['breed']); ?> • 
                                <?php echo htmlspecialchars($pet['age']); ?> years old
                            </p>
                            
                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Adoption Requests</p>
                                <div class="flex items-center space-x-4 mt-1">
                                    <span class="text-sm text-gray-600 dark:text-gray-300">
                                        <i class="fas fa-clock text-yellow-500"></i>
                                        <?php echo $pet['pending_requests']; ?> Pending
                                    </span>
                                    <span class="text-sm text-gray-600 dark:text-gray-300">
                                        <i class="fas fa-list text-primary"></i>
                                        <?php echo $pet['total_requests']; ?> Total
                                    </span>
                                </div>
                            </div>
                            
                            <form method="POST" class="mt-4">
                                <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">
                                <select name="status" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                    <option value="available" <?php echo $pet['adoption_status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                                    <option value="pending" <?php echo $pet['adoption_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="adopted" <?php echo $pet['adoption_status'] === 'adopted' ? 'selected' : ''; ?>>Adopted</option>
                                </select>
                                <button type="submit" name="update_status"
                                        class="mt-2 w-full bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                                    Update Status
                                </button>
                            </form>
                            
                            <a href="adoption-requests.php?pet_id=<?php echo $pet['id']; ?>" 
                               class="mt-2 block text-center text-primary hover:text-secondary">
                                View Adoption Requests
                            </a>
                        </div>
                    </div>
                <?php } ?>
                
                <?php if (empty($pets)) { ?>
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-paw text-4xl text-gray-400 dark:text-gray-500 mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400">No pets found.</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </main>
</body>
</html> 