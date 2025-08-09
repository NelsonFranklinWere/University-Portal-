<?php
// admissions-process.php
header('Content-Type: application/json');

// Validate input
$errors = [];
$requiredFields = ['full_name', 'email', 'phone', 'course', 'education'];

foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        $errors[$field] = 'This field is required';
    }
}

// Validate email
if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address';
}

// If there are errors, return them
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// Sanitize input
$full_name = htmlspecialchars(trim($_POST['full_name']));
$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$phone = htmlspecialchars(trim($_POST['phone']));
$course = htmlspecialchars(trim($_POST['course']));
$education = htmlspecialchars(trim($_POST['education']));
$message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

// Process file uploads
$uploads = [];
if (!empty($_FILES['documents'])) {
    $uploadDir = 'uploads/admissions/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    foreach ($_FILES['documents']['tmp_name'] as $key => $tmp_name) {
        if ($_FILES['documents']['error'][$key] === UPLOAD_ERR_OK) {
            $filename = basename($_FILES['documents']['name'][$key]);
            $targetPath = $uploadDir . uniqid() . '_' . $filename;
            
            if (move_uploaded_file($tmp_name, $targetPath)) {
                $uploads[] = $targetPath;
            }
        }
    }
}

// Save to database (example using PDO)
try {
    $pdo = new PDO('mysql:host=localhost;dbname=college_db', 'username', 'password');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("INSERT INTO applications 
                          (full_name, email, phone, course, education, message, documents, application_date) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    
    $documentsStr = !empty($uploads) ? implode(',', $uploads) : null;
    $stmt->execute([$full_name, $email, $phone, $course, $education, $message, $documentsStr]);
    
    // Send email notification
    $to = 'admissions@college.edu';
    $subject = 'New Application: ' . $course;
    $emailBody = "New application received:\n\n";
    $emailBody .= "Name: $full_name\n";
    $emailBody .= "Email: $email\n";
    $emailBody .= "Phone: $phone\n";
    $emailBody .= "Course: $course\n";
    $emailBody .= "Education: $education\n";
    $emailBody .= "Message: $message\n";
    
    mail($to, $subject, $emailBody);
    
    // Send confirmation to applicant
    $applicantSubject = 'Application Received - Premier College';
    $applicantBody = "Dear $full_name,\n\n";
    $applicantBody .= "Thank you for your application to our $course program.\n";
    $applicantBody .= "We have received your documents and will review your application shortly.\n\n";
    $applicantBody .= "Best regards,\nAdmissions Team\nPremier College";
    
    mail($email, $applicantSubject, $applicantBody);
    
    echo json_encode(['success' => true, 'message' => 'Application submitted successfully!']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}