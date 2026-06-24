<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    'GET' => array(
        '/projects' => 'getProjects',
        '/projects/:id' => 'getProject'
    ),
    'POST' => array(
        '/projects' => 'createProject'
    ),
    'PUT' => array(
        '/projects/:id' => 'updateProject'
    ),
    'DELETE' => array(
        '/projects/:id' => 'deleteProject'
    )
);

// Route request
$method = $_SERVER['REQUEST_METHOD'];
$route = $_SERVER['REQUEST_URI'];
$parts = explode('/', $route);
$parts = array_filter($parts);
$parts = array_map('intval', $parts);

// Check if route exists
if (!isset($routes[$method][$route])) {
    http_response_code(404);
    echo json_encode(array('error' => 'Not found'));
    exit;
}

// Call route handler
$handler = $routes[$method][$route];
$handler();

// Route handlers
function getProjects() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM مشاريع');
    $stmt->execute();
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($projects);
}

function getProject() {
    global $db;
    $id = $_GET['id'];
    $stmt = $db->prepare('SELECT * FROM مشاريع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $project = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$project) {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($project);
}

function createProject() {
    global $db;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $description = htmlspecialchars($input['description']);
    // Insert project
    $stmt = $db->prepare('INSERT INTO مشاريع (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    $id = $db->lastInsertId();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $id));
}

function updateProject() {
    global $db;
    $id = $_GET['id'];
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $description = htmlspecialchars($input['description']);
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    // Update project
    $stmt = $db->prepare('UPDATE مشاريع SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Project updated successfully'));
}

function deleteProject() {
    global $db;
    $id = $_GET['id'];
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    // Delete project
    $stmt = $db->prepare('DELETE FROM مشاريع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Project deleted successfully'));
}