<?php

// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the form fields are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are unique
        $query = "SELECT * FROM users WHERE username = :username OR email = :email";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $result = $stmt->fetch();
        if ($result) {
            // If the username or email is already taken, return an error response
            $response = array(
                'status' => 'error',
                'message' => 'Username or email is already taken.'
            );
            echo json_encode($response);
            exit;
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert the user into the database
        $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->execute();

        // Return a success response
        $response = array(
            'status' => 'success',
            'message' => 'User registered successfully.'
        );
        echo json_encode($response);
        exit;
    } else {
        // If the form fields are not set, return an error response
        $response = array(
            'status' => 'error',
            'message' => 'Invalid form submission.'
        );
        echo json_encode($response);
        exit;
    }
}

// Check if the user is trying to login
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the form fields are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and password are valid
        $query = "SELECT * FROM users WHERE username = :username";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $result = $stmt->fetch();
        if ($result) {
            // Verify the password
            if (password_verify($password, $result['password'])) {
                // If the password is correct, log the user in
                $_SESSION['user_id'] = $result['id'];
                $_SESSION['username'] = $result['username'];
                $response = array(
                    'status' => 'logged_in',
                    'user_id' => $_SESSION['user_id'],
                    'username' => $_SESSION['username']
                );
                echo json_encode($response);
                exit;
            } else {
                // If the password is incorrect, return an error response
                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid username or password.'
                );
                echo json_encode($response);
                exit;
            }
        } else {
            // If the username is not found, return an error response
            $response = array(
                'status' => 'error',
                'message' => 'Invalid username or password.'
            );
            echo json_encode($response);
            exit;
        }
    } else {
        // If the form fields are not set, return an error response
        $response = array(
            'status' => 'error',
            'message' => 'Invalid form submission.'
        );
        echo json_encode($response);
        exit;
    }
}

// Check if the user is trying to logout
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    echo json_encode($response);
    exit;
}

// If none of the above conditions are met, return a JSON response with a status of 'not logged in'
$response = array(
    'status' => 'not logged in'
);
echo json_encode($response);
exit;