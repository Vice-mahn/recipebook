<?php

// Start session
session_start();

// Include helper functions
require_once __DIR__ . '/../includes/functions.php';

// DESTROY SESSION

// Unset all session variables
$_SESSION = [];

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
  setcookie(
    session_name(),
    '',
    time() - 3600,      
    '/'                  
  );
}

// Destroy the session
session_destroy();

// Start a new session for the flash message
session_start();

// Set logout message
set_flash_message('success', 'You have been logged out successfully');

// Redirect to login page
redirect('login.php');
