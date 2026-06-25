<?php
require_once 'db.php';

// Get the HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the user role
$user_role = $_SESSION['user_role'];

// Handle GET request
if ($method === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM venues');
    $stmt->execute();
    $venues = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($venues);
    exit;
}

// Handle POST request
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (empty($input)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $name = trim($input['name']);
    $address = trim($input['address']);
    $city = trim($input['city']);
    $state = trim($input['state']);
    $zip = trim($input['zip']);

    if (empty($name) || empty($address) || empty($city) || empty($state) || empty($zip)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO venues (name, address, city, state, zip) VALUES (:name, :address, :city, :state, :zip)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':city', $city);
    $stmt->bindParam(':state', $state);
    $stmt->bindParam(':zip', $zip);
    $stmt->execute();

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Venue created successfully']);
    exit;
}

// Handle PUT request
if ($method === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (empty($input)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $id = (int) $input['id'];
    $name = trim($input['name']);
    $address = trim($input['address']);
    $city = trim($input['city']);
    $state = trim($input['state']);
    $zip = trim($input['zip']);

    if (empty($name) || empty($address) || empty($city) || empty($state) || empty($zip)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    $stmt = $pdo->prepare('UPDATE venues SET name = :name, address = :address, city = :city, state = :state, zip = :zip WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':city', $city);
    $stmt->bindParam(':state', $state);
    $stmt->bindParam(':zip', $zip);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Venue updated successfully']);
    exit;
}

// Handle DELETE request
if ($method === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (empty($input)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $id = (int) $input['id'];

    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    $stmt = $pdo->prepare('DELETE FROM venues WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Venue deleted successfully']);
    exit;
}