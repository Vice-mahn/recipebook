<?php
date_default_timezone_set('Africa/Lagos');


/**
 * HELPER FUNCTIONS
 * ================
 * Reusable functions for validation, sanitization, and common tasks
 */

/**
 * Sanitize input data
 * Removes whitespace and converts special characters to HTML entities
 * 
 * @param string $data The input data to sanitize
 * @return string The sanitized data
 */
function sanitize_input(string $data): string
{
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
  return $data;
}

/**
 * Validate email format\
 * 
 * @param string $email The email to validate
 * @return bool True if valid, false otherwise
 */
function is_valid_email(string $email): bool
{
  // filter_var with FILTER_VALIDATE_EMAIL checks if email format is correct
  return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 * Password must be at least 8 characters
 * 
 * @param string $password The password to validate
 * @return array ['valid' => bool, 'message' => string]
 */
function validate_password(string $password): array
{
  // Check minimum length
  if (strlen($password) < 8) {
    return [
      'valid' => false,
      'message' => 'Password must be at least 8 characters long'
    ];
  }

  // Check if password contains at least one letter
  if (!preg_match('/[a-zA-Z]/', $password)) {
    return [
      'valid' => false,
      'message' => 'Password must contain at least one letter'
    ];
  }

  // Check if password contains at least one number
  if (!preg_match('/[0-9]/', $password)) {
    return [
      'valid' => false,
      'message' => 'Password must contain at least one number'
    ];
  }

  return [
    'valid' => true,
    'message' => 'Password is valid'
  ];
}

/**
 * Redirect to another page
 * 
 * @param string $url The URL to redirect to
 * @return void
 */
function redirect(string $url): void
{
  header("Location: $url");
  exit();
}

/**
 * Set flash message in session
 * 
 * @param string $type The type of message (success, error, info)
 * @param string $message The message content
 * @return void
 */
function set_flash_message(string $type, string $message): void
{
    if (!isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'] = [];
    }
    
    $_SESSION['flash_messages'][] = [
        'type' => $type,    // success, error, info
        'message' => $message
    ];}

/**
 * Get all flash messages (for manual handling if needed)
 * 
 * @return array - Array of flash messages
 */
function get_flash_message() : array
{
    if (!isset($_SESSION['flash_messages'])) {
        return [];
    }
    
    $messages = $_SESSION['flash_messages'];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/**
 * Escape output for safe HTML display
 * Prevents XSS (Cross-Site Scripting) attacks
 * 
 * @param string $string The string to escape
 * @return string The escaped string
 */
function esc(string $string): string
{
  return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Check if user is logged in
 * 
 * @return bool True if logged in, false otherwise
 */
function is_logged_in(): bool
{
  return isset($_SESSION['user_id']);
}

/**
 * Require user to be logged in
 * Redirects to login page if not logged in
 * 
 * @return void
 */
function require_login(): void
{
  if (!is_logged_in()) {
    $_SESSION['error'] = 'Please login to access this page';
    redirect('../auth/login.php');
  }
}

/**
 * Require user to be logged out
 * Redirects to dashboard if already logged in
 * 
 * @return void
 */
function require_logout(): void
{
  if (is_logged_in()) {
    redirect('../recipes/index.php');
  }
}


/**
 * Format datetime as "time ago" string
 * 
 * @param string $datetime The datetime string
 * @return string The formatted "time ago" string
 */
function timeAgo(string $datetime): string
{
    $timestamp = strtotime($datetime);

    if (!$timestamp) {
        return '';
    }

    $diff = time() - $timestamp;

    if ($diff < 60) {
        return 'Just now';
    }

    if ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
    }

    if ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    }

    if ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    }

    return date('M j, Y', $timestamp);
}