<?php
// Start the session
session_start();

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    // Dummy user data for demonstration (replace with database query in production)
    $dummy_user = [
        'email' => 'user@example.com',
        'password' => 'password123' // In production, use hashed passwords
    ];

    // Validate user credentials
    if ($email === $dummy_user['email'] && $password === $dummy_user['password']) {
        // Set session variables
        $_SESSION['user'] = $email;
        header('Location: ../welcome.html'); // Redirect to a welcome page
        exit;
    } else {
        // Invalid credentials
        echo '<p style="color: red; text-align: center;">Invalid email or password. Please try again.</p>';
    }
} else {
    // Method not allowed
    http_response_code(405);
    echo '<p style="color: red; text-align: center;">Method Not Allowed. Please submit the form correctly.</p>';
}
?>