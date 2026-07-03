<?php
// Start the session to handle user authentication
session_start();

// Import the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return their user ID
    echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    exit;
}

// Check if the user is attempting to register
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if all required fields are present
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password'])) {
        echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields'));
        exit;
    }

    // Sanitize user input
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and email are unique
    $query = $db->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
    $query->bindParam(':username', $username);
    $query->bindParam(':email', $email);
    $query->execute();
    if ($query->rowCount() > 0) {
        echo json_encode(array('status' => 'error', 'message' => 'Username or email already taken'));
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert the new user into the database
    $query = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
    $query->bindParam(':username', $username);
    $query->bindParam(':email', $email);
    $query->bindParam(':password', $hashed_password);
    $query->execute();

    // Log the user in after registration
    $query = $db->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
    $query->bindParam(':username', $username);
    $query->bindParam(':password', $hashed_password);
    $query->execute();
    $user = $query->fetch();
    $_SESSION['user_id'] = $user['id'];
    echo json_encode(array('status' => 'success', 'message' => 'User created and logged in'));
    exit;
}

// Check if the user is attempting to login
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if all required fields are present
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields'));
        exit;
    }

    // Sanitize user input
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and password are correct
    $query = $db->prepare("SELECT * FROM users WHERE username = :username");
    $query->bindParam(':username', $username);
    $query->execute();
    $user = $query->fetch();
    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(array('status' => 'error', 'message' => 'Invalid username or password'));
        exit;
    }

    // Log the user in
    $_SESSION['user_id'] = $user['id'];
    echo json_encode(array('status' => 'success', 'message' => 'User logged in'));
    exit;
}

// Check if the user is attempting to logout
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(array('status' => 'success', 'message' => 'User logged out'));
    exit;
}

// If no action is specified, return an error
echo json_encode(array('status' => 'error', 'message' => 'Invalid action'));
exit;