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

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// If JSON parsing failed, try POST data
if (!$input) {
    $input = $_POST;
}

// Validate required fields
if (!isset($input['student_id']) || !isset($input['password'])) {
    send_json_response(['error' => 'Student ID and password are required'], 400);
}

$student_id = sanitize_input($input['student_id']);
$password = $input['password'];
$remember_me = isset($input['remember_me']) ? true : false;

// Validate Student ID format
if (!preg_match('/^STU\d{7}$/', $student_id)) {
    send_json_response(['error' => 'Invalid Student ID format'], 400);
}

// Check for brute force attempts
$ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
$db = Database::getInstance();

// Check if IP is locked out
$lockout_check = $db->fetch(
    "SELECT COUNT(*) as attempts, MAX(created_at) as last_attempt 
     FROM login_attempts 
     WHERE ip_address = ? AND success = 0 AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)",
    [$ip_address, LOCKOUT_TIME]
);

if ($lockout_check && $lockout_check['attempts'] >= MAX_LOGIN_ATTEMPTS) {
    $time_diff = time() - strtotime($lockout_check['last_attempt']);
    if ($time_diff < LOCKOUT_TIME) {
        $remaining_time = LOCKOUT_TIME - $time_diff;
        send_json_response([
            'error' => "Too many failed attempts. Please try again in " . ceil($remaining_time / 60) . " minutes"
        ], 429);
    }
}

// Get student data
$student = $db->fetch(
    "SELECT s.*, p.password_hash, p.last_login, p.login_attempts, p.is_active 
     FROM students s 
     LEFT JOIN student_passwords p ON s.id = p.student_id 
     WHERE s.student_id = ?",
    [$student_id]
);

if (!$student) {
    log_failed_attempt($student_id, $ip_address, 'Student not found');
    send_json_response(['error' => 'Invalid Student ID or Password'], 401);
}

// Check if account is active
if (!$student['is_active']) {
    log_failed_attempt($student_id, $ip_address, 'Account deactivated');
    send_json_response(['error' => 'Account is deactivated. Please contact administration.'], 403);
}

// Verify password
if (!verify_password($password, $student['password_hash'])) {
    log_failed_attempt($student_id, $ip_address, 'Invalid password');
    
    // Update failed login attempts
    $new_attempts = ($student['login_attempts'] ?? 0) + 1;
    $db->update('student_passwords', 
        ['login_attempts' => $new_attempts], 
        'student_id = ?', 
        [$student['id']]
    );
    
    send_json_response(['error' => 'Invalid Student ID or Password'], 401);
}

// Reset login attempts on successful login
$db->update('student_passwords', 
    ['login_attempts' => 0, 'last_login' => date('Y-m-d H:i:s')], 
    'student_id = ?', 
    [$student['id']]
);

// Log successful login
log_successful_attempt($student_id, $ip_address);

// Create session data
$session_data = [
    'student_id' => $student['student_id'],
    'user_id' => $student['id'],
    'full_name' => $student['full_name'],
    'email' => $student['email'],
    'program' => $student['program'],
    'year_of_study' => $student['year_of_study'],
    'login_time' => date('Y-m-d H:i:s'),
    'ip_address' => $ip_address
];

// Set session variables
$_SESSION['user_id'] = $student['id'];
$_SESSION['student_id'] = $student['student_id'];
$_SESSION['full_name'] = $student['full_name'];
$_SESSION['email'] = $student['email'];
$_SESSION['program'] = $student['program'];
$_SESSION['year_of_study'] = $student['year_of_study'];
$_SESSION['login_time'] = date('Y-m-d H:i:s');
$_SESSION['is_logged_in'] = true;

// Regenerate session ID for security
regenerate_session();

// Set remember me cookie if requested
if ($remember_me) {
    $token = generate_token();
    $expires = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60)); // 30 days
    
    $db->insert('remember_tokens', [
        'student_id' => $student['id'],
        'token' => $token,
        'expires_at' => $expires,
        'created_at' => date('Y-m-d H:i:s')
    ]);
    
    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', true, true);
}

// Log activity
log_activity($student['id'], 'login', 'Successful login from ' . $ip_address);

// Return success response
send_json_response([
    'success' => true,
    'message' => 'Login successful',
    'user' => [
        'student_id' => $student['student_id'],
        'full_name' => $student['full_name'],
        'email' => $student['email'],
        'program' => $student['program'],
        'year_of_study' => $student['year_of_study']
    ],
    'redirect_url' => SITE_URL . '/portal.html'
]);

// Helper functions
function log_failed_attempt($student_id, $ip_address, $reason) {
    $db = Database::getInstance();
    $db->insert('login_attempts', [
        'student_id' => $student_id,
        'ip_address' => $ip_address,
        'success' => 0,
        'reason' => $reason,
        'created_at' => date('Y-m-d H:i:s')
    ]);
}

function log_successful_attempt($student_id, $ip_address) {
    $db = Database::getInstance();
    $db->insert('login_attempts', [
        'student_id' => $student_id,
        'ip_address' => $ip_address,
        'success' => 1,
        'reason' => 'Successful login',
        'created_at' => date('Y-m-d H:i:s')
    ]);
}
?> 