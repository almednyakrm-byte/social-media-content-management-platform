<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if user is logged in
    if (!$userRole) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Get all statistics
    try {
        $stmt = $pdo->prepare('SELECT * FROM الإحصائيات');
        $stmt->execute();
        $statistics = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($statistics);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if user is logged in
    if (!$userRole) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['value'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $name = trim($inputData['name']);
    $value = trim($inputData['value']);

    // Insert new statistic
    try {
        $stmt = $pdo->prepare('INSERT INTO الإحصائيات (name, value) VALUES (:name, :value)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':value', $value);
        $stmt->execute();
        http_response_code(201);
        echo json_encode(['message' => 'Statistic created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if user is logged in and has admin role
    if (!$userRole || $userRole != 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['value'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = (int) $inputData['id'];
    $name = trim($inputData['name']);
    $value = trim($inputData['value']);

    // Update statistic
    try {
        $stmt = $pdo->prepare('UPDATE الإحصائيات SET name = :name, value = :value WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':value', $value);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(['message' => 'Statistic updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if user is logged in and has admin role
    if (!$userRole || $userRole != 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = (int) $inputData['id'];

    // Delete statistic
    try {
        $stmt = $pdo->prepare('DELETE FROM الإحصائيات WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(['message' => 'Statistic deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}