<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get user role
$user_role = $_SESSION['user_role'];

// Get input data
$input_data = json_decode(file_get_contents('php://input'), true);

// Function to validate input data
function validate_input($data) {
    $errors = array();
    if (!isset($data['title']) || empty($data['title'])) {
        $errors[] = 'Title is required';
    }
    if (!isset($data['content']) || empty($data['content'])) {
        $errors[] = 'Content is required';
    }
    return $errors;
}

// Function to sanitize input data
function sanitize_input($data) {
    $sanitized_data = array();
    $sanitized_data['title'] = htmlspecialchars($data['title']);
    $sanitized_data['content'] = htmlspecialchars($data['content']);
    return $sanitized_data;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all content
    try {
        $stmt = $pdo->prepare('SELECT * FROM المحتوى');
        $stmt->execute();
        $content = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($content);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle POST request
else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input data
    $errors = validate_input($input_data);
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(array('error' => $errors));
        exit;
    }

    // Sanitize input data
    $sanitized_data = sanitize_input($input_data);

    // Insert new content
    try {
        $stmt = $pdo->prepare('INSERT INTO المحتوى (title, content) VALUES (:title, :content)');
        $stmt->execute($sanitized_data);
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Content created successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle PUT request
else if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input data
    $errors = validate_input($input_data);
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(array('error' => $errors));
        exit;
    }

    // Sanitize input data
    $sanitized_data = sanitize_input($input_data);

    // Update existing content
    try {
        $stmt = $pdo->prepare('UPDATE المحتوى SET title = :title, content = :content WHERE id = :id');
        $stmt->execute(array_merge($sanitized_data, array('id' => $input_data['id'])));
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Content updated successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle DELETE request
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get content ID
    $content_id = $input_data['id'];

    // Delete content
    try {
        $stmt = $pdo->prepare('DELETE FROM المحتوى WHERE id = :id');
        $stmt->execute(array('id' => $content_id));
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Content deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}