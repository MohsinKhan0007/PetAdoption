<?php
require_once 'config.php';

// Get filter parameters
$type = isset($_GET['type']) ? $_GET['type'] : 'all';
$age = isset($_GET['age']) ? $_GET['age'] : 'all';
$size = isset($_GET['size']) ? $_GET['size'] : 'all';
$gender = isset($_GET['gender']) ? $_GET['gender'] : 'all';

// Build the query
$query = "SELECT * FROM pets WHERE availability = 1 AND adoption_status IN ('available', 'pending')";

// Add filters
if ($type !== 'all') {
    $query .= " AND type = '" . mysqli_real_escape_string($conn, $type) . "'";
}

if ($age !== 'all') {
    switch ($age) {
        case '0-1':
            $query .= " AND age <= 1";
            break;
        case '1-3':
            $query .= " AND age > 1 AND age <= 3";
            break;
        case '3+':
            $query .= " AND age > 3";
            break;
    }
}

if ($size !== 'all') {
    $query .= " AND size = '" . mysqli_real_escape_string($conn, $size) . "'";
}

if ($gender !== 'all') {
    $query .= " AND gender = '" . mysqli_real_escape_string($conn, $gender) . "'";
}

// Execute the query
$result = mysqli_query($conn, $query);

if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
    exit;
}

// Fetch all pets
$pets = [];
while ($row = mysqli_fetch_assoc($result)) {
    $pets[] = $row;
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($pets);

// Close connection
mysqli_close($conn);
?> 