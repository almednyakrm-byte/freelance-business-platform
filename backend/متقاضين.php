<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON or POST request
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate input data
if (!isset($inputData['id']) && !isset($inputData['name']) && !isset($inputData['email']) && !isset($inputData['role'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Sanitize input data
$inputData['name'] = trim($inputData['name']);
$inputData['email'] = filter_var($inputData['email'], FILTER_VALIDATE_EMAIL);

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    // Select all rows from table
    $stmt = $db->prepare('SELECT * FROM متقاضين');
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($rows);
    exit;
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    // Select one row from table by ID
    $stmt = $db->prepare('SELECT * FROM متقاضين WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($row);
        exit;
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
        exit;
    }
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    // Insert new row into table
    $stmt = $db->prepare('INSERT INTO متقاضين (name, email, role) VALUES (:name, :email, :role)');
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':email', $inputData['email']);
    $stmt->bindParam(':role', $inputData['role']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Created successfully'));
    exit;
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    // Update existing row in table
    $stmt = $db->prepare('UPDATE متقاضين SET name = :name, email = :email, role = :role WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':email', $inputData['email']);
    $stmt->bindParam(':role', $inputData['role']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Updated successfully'));
    exit;
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    // Delete row from table by ID
    $stmt = $db->prepare('DELETE FROM متقاضين WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Deleted successfully'));
    exit;
}

// Return 404 Not Found if no action is specified
http_response_code(404);
echo json_encode(array('error' => 'Not found'));
exit;