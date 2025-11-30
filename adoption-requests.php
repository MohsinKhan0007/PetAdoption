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

// Handle request status update
if (isset($_POST['update_request_status'])) {
    $request_id = (int)$_POST['request_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $pet_id = (int)$_POST['pet_id'];
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Update request status
        $query = "UPDATE adoption_requests SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $new_status, $request_id);
        mysqli_stmt_execute($stmt);
        
        // Update pet status if request is approved
        if ($new_status === 'approved') {
            // Update the approved pet to 'adopted'
            $query = "UPDATE pets SET adoption_status = 'adopted' WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "i", $pet_id);
            mysqli_stmt_execute($stmt);
            
            // Update all other pending requests for this pet to 'declined'
            $query = "UPDATE adoption_requests SET status = 'declined' 
                     WHERE pet_id = ? AND id != ? AND status = 'pending'";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ii", $pet_id, $request_id);
            mysqli_stmt_execute($stmt);
        }
        
        mysqli_commit($conn);
        $success = "Request status updated successfully!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Error updating request status: " . $e->getMessage();
    }
}

// Fetch all adoption requests with pet and user details
$query = "SELECT ar.*, p.name as pet_name, p.image_url, p.adoption_status,
          COALESCE(u.username, 'Guest') as username 
          FROM adoption_requests ar 
          JOIN pets p ON ar.pet_id = p.id 
          LEFT JOIN users u ON ar.user_id = u.id 
          ORDER BY ar.created_at DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
    $error = "Error fetching adoption requests: " . mysqli_error($conn);
    $requests = array();
} else {
    $requests = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoption Requests - Paws & Hearts</title>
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
                    <a href="adoption-requests.php" class="text-primary dark:text-primary">Adoption Requests</a>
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
            <h1 class="text-3xl font-bold mb-8 text-dark dark:text-white">Adoption Requests</h1>
            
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
            
            <div class="grid grid-cols-1 gap-6">
                <?php foreach ($requests as $request) { ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                        <div class="p-6">
                            <div class="flex flex-col md:flex-row gap-6">
                                <!-- Pet Image -->
                                <div class="w-full md:w-1/4">
                                    <?php if (!empty($request['image_url'])) { ?>
                                        <img src="<?php echo htmlspecialchars($request['image_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($request['pet_name']); ?>"
                                             class="w-full h-48 object-cover rounded-lg">
                                    <?php } else { ?>
                                        <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center rounded-lg">
                                            <i class="fas fa-paw text-4xl text-gray-400 dark:text-gray-500"></i>
                                        </div>
                                    <?php } ?>
                                </div>
                                
                                <!-- Request Details -->
                                <div class="w-full md:w-3/4">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h2 class="text-xl font-bold text-dark dark:text-white">
                                                <?php echo htmlspecialchars($request['pet_name']); ?>
                                            </h2>
                                            <p class="text-gray-600 dark:text-gray-300">
                                                Requested by: <?php echo htmlspecialchars($request['username']); ?>
                                            </p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                Pet Status: <?php echo ucfirst($request['adoption_status']); ?>
                                            </p>
                                        </div>
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                                            <?php if ($request['status'] === 'pending') { 
                                                echo 'bg-yellow-100 text-yellow-800';
                                            } else if ($request['status'] === 'approved') {
                                                echo 'bg-green-100 text-green-800';
                                            } else {
                                                echo 'bg-red-100 text-red-800';
                                            } ?>">
                                            <?php echo ucfirst($request['status']); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                                            <p class="text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($request['email']); ?></p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Phone</p>
                                            <p class="text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($request['phone']); ?></p>
                                        </div>
                                        <div class="md:col-span-2">
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Address</p>
                                            <p class="text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($request['address']); ?></p>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Reason for Adoption</p>
                                        <p class="text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($request['reason']); ?></p>
                                    </div>
                                    
                                    <?php if ($request['status'] === 'pending' && $request['adoption_status'] !== 'adopted') { ?>
                                        <form method="POST" class="flex space-x-2">
                                            <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                            <input type="hidden" name="pet_id" value="<?php echo $request['pet_id']; ?>">
                                            <select name="status" class="rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                                <option value="approved">Approve</option>
                                                <option value="declined">Decline</option>
                                            </select>
                                            <button type="submit" name="update_request_status"
                                                    class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                                                Update Status
                                            </button>
                                        </form>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                
                <?php if (empty($requests)) { ?>
                    <div class="text-center py-12">
                        <i class="fas fa-inbox text-4xl text-gray-400 dark:text-gray-500 mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400">No adoption requests found.</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </main>
</body>
</html> 