<?php
require_once 'config.php';

// Start secure session
start_secure_session();

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Get request method and endpoint
$method = $_SERVER['REQUEST_METHOD'];
$endpoint = $_GET['endpoint'] ?? '';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// If JSON parsing failed, try POST data
if (!$input) {
    $input = $_POST;
}

$db = Database::getInstance();

// Route the request
switch ($endpoint) {
    case 'profile':
        handle_profile($method, $input);
        break;
    case 'courses':
        handle_courses($method, $input);
        break;
    case 'grades':
        handle_grades($method, $input);
        break;
    case 'fees':
        handle_fees($method, $input);
        break;
    case 'timetable':
        handle_timetable($method, $input);
        break;
    case 'library':
        handle_library($method, $input);
        break;
    case 'notifications':
        handle_notifications($method, $input);
        break;
    default:
        send_json_response(['error' => 'Invalid endpoint'], 404);
}

// Profile management
function handle_profile($method, $input) {
    if (!is_logged_in()) {
        send_json_response(['error' => 'Authentication required'], 401);
    }

    $user_id = $_SESSION['user_id'];
    $db = Database::getInstance();

    switch ($method) {
        case 'GET':
            $student = $db->fetch(
                "SELECT * FROM students WHERE id = ?",
                [$user_id]
            );
            
            if ($student) {
                unset($student['id']); // Don't expose internal ID
                send_json_response(['success' => true, 'data' => $student]);
            } else {
                send_json_response(['error' => 'Student not found'], 404);
            }
            break;

        case 'PUT':
            $allowed_fields = ['phone', 'address', 'emergency_contact_name', 'emergency_contact_phone', 'emergency_contact_email', 'emergency_contact_relationship'];
            $update_data = array_intersect_key($input, array_flip($allowed_fields));
            
            if (empty($update_data)) {
                send_json_response(['error' => 'No valid fields to update'], 400);
            }

            $result = $db->update('students', $update_data, 'id = ?', [$user_id]);
            
            if ($result !== false) {
                log_activity($user_id, 'profile_update', 'Profile updated');
                send_json_response(['success' => true, 'message' => 'Profile updated successfully']);
            } else {
                send_json_response(['error' => 'Failed to update profile'], 500);
            }
            break;

        default:
            send_json_response(['error' => 'Method not allowed'], 405);
    }
}

// Courses management
function handle_courses($method, $input) {
    if (!is_logged_in()) {
        send_json_response(['error' => 'Authentication required'], 401);
    }

    $user_id = $_SESSION['user_id'];
    $db = Database::getInstance();

    switch ($method) {
        case 'GET':
            $courses = $db->fetchAll(
                "SELECT c.*, e.status, e.grade, e.gpa, cs.day_of_week, cs.start_time, cs.end_time, cs.room, cs.building, i.full_name as instructor_name
                 FROM course_enrollments e
                 JOIN courses c ON e.course_id = c.id
                 LEFT JOIN course_schedules cs ON c.id = cs.course_id
                 LEFT JOIN instructors i ON cs.instructor_id = i.id
                 WHERE e.student_id = ? AND e.academic_year = '2024-2025' AND e.semester = 'Fall'
                 ORDER BY cs.day_of_week, cs.start_time",
                [$user_id]
            );
            
            send_json_response(['success' => true, 'data' => $courses]);
            break;

        default:
            send_json_response(['error' => 'Method not allowed'], 405);
    }
}

// Grades management
function handle_grades($method, $input) {
    if (!is_logged_in()) {
        send_json_response(['error' => 'Authentication required'], 401);
    }

    $user_id = $_SESSION['user_id'];
    $db = Database::getInstance();

    switch ($method) {
        case 'GET':
            $grades = $db->fetchAll(
                "SELECT g.*, c.course_code, c.course_name, e.semester, e.academic_year
                 FROM grades g
                 JOIN course_enrollments e ON g.enrollment_id = e.id
                 JOIN courses c ON e.course_id = c.id
                 WHERE e.student_id = ?
                 ORDER BY g.created_at DESC",
                [$user_id]
            );
            
            // Calculate GPA
            $gpa_data = $db->fetch(
                "SELECT AVG(e.gpa) as current_gpa, COUNT(*) as total_courses
                 FROM course_enrollments e
                 WHERE e.student_id = ? AND e.status = 'Completed'",
                [$user_id]
            );
            
            send_json_response([
                'success' => true, 
                'data' => [
                    'grades' => $grades,
                    'gpa' => $gpa_data
                ]
            ]);
            break;

        default:
            send_json_response(['error' => 'Method not allowed'], 405);
    }
}

// Fees management
function handle_fees($method, $input) {
    if (!is_logged_in()) {
        send_json_response(['error' => 'Authentication required'], 401);
    }

    $user_id = $_SESSION['user_id'];
    $db = Database::getInstance();

    switch ($method) {
        case 'GET':
            $fees = $db->fetchAll(
                "SELECT * FROM fees WHERE student_id = ? ORDER BY due_date DESC",
                [$user_id]
            );
            
            // Calculate summary
            $summary = $db->fetch(
                "SELECT 
                    SUM(amount) as total_fees,
                    SUM(paid_amount) as total_paid,
                    SUM(amount - paid_amount) as outstanding
                 FROM fees 
                 WHERE student_id = ?",
                [$user_id]
            );
            
            send_json_response([
                'success' => true, 
                'data' => [
                    'fees' => $fees,
                    'summary' => $summary
                ]
            ]);
            break;

        default:
            send_json_response(['error' => 'Method not allowed'], 405);
    }
}

// Timetable management
function handle_timetable($method, $input) {
    if (!is_logged_in()) {
        send_json_response(['error' => 'Authentication required'], 401);
    }

    $user_id = $_SESSION['user_id'];
    $db = Database::getInstance();

    switch ($method) {
        case 'GET':
            $timetable = $db->fetchAll(
                "SELECT cs.*, c.course_code, c.course_name, i.full_name as instructor_name
                 FROM course_schedules cs
                 JOIN courses c ON cs.course_id = c.id
                 JOIN course_enrollments e ON c.id = e.course_id
                 LEFT JOIN instructors i ON cs.instructor_id = i.id
                 WHERE e.student_id = ? AND cs.semester = 'Fall' AND cs.academic_year = '2024-2025'
                 ORDER BY FIELD(cs.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), cs.start_time",
                [$user_id]
            );
            
            send_json_response(['success' => true, 'data' => $timetable]);
            break;

        default:
            send_json_response(['error' => 'Method not allowed'], 405);
    }
}

// Library management
function handle_library($method, $input) {
    if (!is_logged_in()) {
        send_json_response(['error' => 'Authentication required'], 401);
    }

    $user_id = $_SESSION['user_id'];
    $db = Database::getInstance();

    switch ($method) {
        case 'GET':
            $action = $_GET['action'] ?? 'borrowed';
            
            if ($action === 'borrowed') {
                $books = $db->fetchAll(
                    "SELECT bb.*, lb.title, lb.author, lb.isbn, lb.cover_image
                     FROM book_borrowings bb
                     JOIN library_books lb ON bb.book_id = lb.id
                     WHERE bb.student_id = ?
                     ORDER BY bb.borrow_date DESC",
                    [$user_id]
                );
            } else {
                $books = $db->fetchAll(
                    "SELECT * FROM library_books 
                     WHERE available_copies > 0
                     ORDER BY title",
                    []
                );
            }
            
            send_json_response(['success' => true, 'data' => $books]);
            break;

        default:
            send_json_response(['error' => 'Method not allowed'], 405);
    }
}

// Notifications management
function handle_notifications($method, $input) {
    if (!is_logged_in()) {
        send_json_response(['error' => 'Authentication required'], 401);
    }

    $user_id = $_SESSION['user_id'];
    $db = Database::getInstance();

    switch ($method) {
        case 'GET':
            // Get various notifications
            $notifications = [];
            
            // Overdue books
            $overdue_books = $db->fetchAll(
                "SELECT COUNT(*) as count FROM book_borrowings 
                 WHERE student_id = ? AND status = 'Overdue'",
                [$user_id]
            );
            if ($overdue_books[0]['count'] > 0) {
                $notifications[] = [
                    'type' => 'overdue_books',
                    'message' => 'You have ' . $overdue_books[0]['count'] . ' overdue book(s)',
                    'count' => $overdue_books[0]['count']
                ];
            }
            
            // Outstanding fees
            $outstanding_fees = $db->fetchAll(
                "SELECT COUNT(*) as count FROM fees 
                 WHERE student_id = ? AND status = 'Pending' AND due_date < CURDATE()",
                [$user_id]
            );
            if ($outstanding_fees[0]['count'] > 0) {
                $notifications[] = [
                    'type' => 'outstanding_fees',
                    'message' => 'You have ' . $outstanding_fees[0]['count'] . ' overdue fee(s)',
                    'count' => $outstanding_fees[0]['count']
                ];
            }
            
            // Upcoming exams
            $upcoming_exams = $db->fetchAll(
                "SELECT COUNT(*) as count FROM grades 
                 JOIN course_enrollments e ON grades.enrollment_id = e.id
                 WHERE e.student_id = ? AND grades.assignment_type IN ('Midterm', 'Final') 
                 AND grades.submitted_at IS NULL",
                [$user_id]
            );
            if ($upcoming_exams[0]['count'] > 0) {
                $notifications[] = [
                    'type' => 'upcoming_exams',
                    'message' => 'You have ' . $upcoming_exams[0]['count'] . ' upcoming exam(s)',
                    'count' => $upcoming_exams[0]['count']
                ];
            }
            
            send_json_response(['success' => true, 'data' => $notifications]);
            break;

        default:
            send_json_response(['error' => 'Method not allowed'], 405);
    }
}

// Helper function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true;
}
?> 