<?php
include 'db_connect.php';

// Fetch departments
$departments = $conn->query("SELECT dep_id, name FROM department");

// Fetch categories
$categories = $conn->query("SELECT cat_id, cat_name FROM category");

// Start output
$response = [
    "departments" => [],
    "categories" => []
];

// Add departments
if ($departments->num_rows > 0) {
    while ($row = $departments->fetch_assoc()) {
        $response["departments"][] = $row;
    }
}

// Add categories
if ($categories->num_rows > 0) {
    while ($row = $categories->fetch_assoc()) {
        $response["categories"][] = $row;
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
