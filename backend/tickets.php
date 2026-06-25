<?php
require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Check if the user is an admin
if ($method === 'PUT' || $method === 'DELETE') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Get the request body
$body = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($method === 'GET') {
    try {
        // Prepare the SQL query
        $stmt = $pdo->prepare('SELECT * FROM tickets');
        $stmt->execute();
        $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the tickets
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($tickets);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle POST request
if ($method === 'POST') {
    try {
        // Validate the request body
        if (!isset($body['title']) || !isset($body['description'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
        
        // Sanitize the request body
        $title = $pdo->quote($body['title']);
        $description = $pdo->quote($body['description']);
        
        // Prepare the SQL query
        $stmt = $pdo->prepare('INSERT INTO tickets (title, description) VALUES (:title, :description)');
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->execute();
        
        // Return the created ticket
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Ticket created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle PUT request
if ($method === 'PUT') {
    try {
        // Validate the request body
        if (!isset($body['id']) || !isset($body['title']) || !isset($body['description'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
        
        // Sanitize the request body
        $id = (int) $body['id'];
        $title = $pdo->quote($body['title']);
        $description = $pdo->quote($body['description']);
        
        // Prepare the SQL query
        $stmt = $pdo->prepare('UPDATE tickets SET title = :title, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->execute();
        
        // Return the updated ticket
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Ticket updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle DELETE request
if ($method === 'DELETE') {
    try {
        // Validate the request body
        if (!isset($body['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
        
        // Sanitize the request body
        $id = (int) $body['id'];
        
        // Prepare the SQL query
        $stmt = $pdo->prepare('DELETE FROM tickets WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        // Return a success message
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Ticket deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}