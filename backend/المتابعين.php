<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all followers
    $stmt = $pdo->prepare('SELECT * FROM المتابعين');
    $stmt->execute();
    $followers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return followers
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($followers);
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate input data
    if (!isset($inputData['userID']) || !isset($inputData['followedID'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $userID = (int) $inputData['userID'];
    $followedID = (int) $inputData['followedID'];

    // Check if user is following someone
    $stmt = $pdo->prepare('SELECT * FROM المتابعين WHERE userID = :userID AND followedID = :followedID');
    $stmt->bindParam(':userID', $userID);
    $stmt->bindParam(':followedID', $followedID);
    $stmt->execute();
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(array('error' => 'User is already following'));
        exit;
    }

    // Insert new follower
    $stmt = $pdo->prepare('INSERT INTO المتابعين (userID, followedID) VALUES (:userID, :followedID)');
    $stmt->bindParam(':userID', $userID);
    $stmt->bindParam(':followedID', $followedID);
    $stmt->execute();

    // Return success
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Follower added successfully'));
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['userID']) || !isset($inputData['followedID'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $id = (int) $inputData['id'];
    $userID = (int) $inputData['userID'];
    $followedID = (int) $inputData['followedID'];

    // Check if follower exists
    $stmt = $pdo->prepare('SELECT * FROM المتابعين WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    if (!$follower = $stmt->fetch()) {
        http_response_code(404);
        echo json_encode(array('error' => 'Follower not found'));
        exit;
    }

    // Update follower
    $stmt = $pdo->prepare('UPDATE المتابعين SET userID = :userID, followedID = :followedID WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':userID', $userID);
    $stmt->bindParam(':followedID', $followedID);
    $stmt->execute();

    // Return success
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Follower updated successfully'));
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $id = (int) $inputData['id'];

    // Check if follower exists
    $stmt = $pdo->prepare('SELECT * FROM المتابعين WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    if (!$follower = $stmt->fetch()) {
        http_response_code(404);
        echo json_encode(array('error' => 'Follower not found'));
        exit;
    }

    // Delete follower
    $stmt = $pdo->prepare('DELETE FROM المتابعين WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return success
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Follower deleted successfully'));
}