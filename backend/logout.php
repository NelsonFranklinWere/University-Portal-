<?php
require_once 'config.php';

// Start secure session
start_secure_session();

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json_response(['error' => 'Method not allowed'], 405);
}

// Check if user is logged in
if (!isset($_SESSION['is_logged_in']) || !$_SESSION['is_logged_in']) {
    send_json_response(['error' => 'Not logged in'], 401);
}

$user_id = $_SESSION['user_id'] ?? null;
$student_id = $_SESSION['student_id'] ?? null;

// Log the logout activity
if ($user_id) {
    log_activity($user_id, 'logout', 'User logged out from ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown IP'));
}

// Clear remember me token if exists
if (isset($_COOKIE['remember_token'])) {
    $db = Database::getInstance();
    $db->delete('remember_tokens', 'token = ?', [$_COOKIE['remember_token']]);
    setcookie('remember_token', '', time() - 3600, '/', '', true, true);
}

// Destroy session
destroy_session();

// Return success response
send_json_response([
    'success' => true,
    'message' => 'Logout successful',
    'redirect_url' => SITE_URL . '/login.html'
]);
?> 