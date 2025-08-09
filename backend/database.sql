-- International College Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS international_college CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE international_college;

-- Students table
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(10) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    nationality VARCHAR(50),
    address TEXT,
    program VARCHAR(100),
    school VARCHAR(100),
    year_of_study INT,
    semester INT,
    enrollment_date DATE,
    expected_graduation DATE,
    academic_status ENUM('Active', 'Suspended', 'Graduated', 'Withdrawn') DEFAULT 'Active',
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    emergency_contact_email VARCHAR(100),
    emergency_contact_relationship VARCHAR(50),
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Student passwords table
CREATE TABLE student_passwords (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    last_login TIMESTAMP NULL,
    login_attempts INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    password_reset_token VARCHAR(255),
    password_reset_expires TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Login attempts table
CREATE TABLE login_attempts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(10),
    ip_address VARCHAR(45),
    success BOOLEAN DEFAULT FALSE,
    reason VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Remember tokens table
CREATE TABLE remember_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    token VARCHAR(255) UNIQUE NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Activity logs table
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Schools table
CREATE TABLE schools (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    dean VARCHAR(100),
    contact_email VARCHAR(100),
    contact_phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_code VARCHAR(10) UNIQUE NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    description TEXT,
    credits INT NOT NULL,
    school_id INT,
    duration VARCHAR(50),
    fee DECIMAL(10,2),
    prerequisites TEXT,
    syllabus TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id)
);

-- Instructors table
CREATE TABLE instructors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    department VARCHAR(100),
    title VARCHAR(100),
    specialization TEXT,
    bio TEXT,
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Course enrollments table
CREATE TABLE course_enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    semester VARCHAR(20),
    academic_year VARCHAR(10),
    enrollment_date DATE,
    status ENUM('Enrolled', 'Completed', 'Dropped', 'Failed') DEFAULT 'Enrolled',
    grade VARCHAR(2),
    gpa DECIMAL(3,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id, semester, academic_year)
);

-- Course schedules table
CREATE TABLE course_schedules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    instructor_id INT,
    day_of_week ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
    start_time TIME,
    end_time TIME,
    room VARCHAR(50),
    building VARCHAR(50),
    semester VARCHAR(20),
    academic_year VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (instructor_id) REFERENCES instructors(id)
);

-- Grades table
CREATE TABLE grades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    enrollment_id INT NOT NULL,
    assignment_type ENUM('Assignment', 'Quiz', 'Midterm', 'Final', 'Project') NOT NULL,
    title VARCHAR(100),
    score DECIMAL(5,2),
    max_score DECIMAL(5,2),
    percentage DECIMAL(5,2),
    grade VARCHAR(2),
    comments TEXT,
    submitted_at TIMESTAMP,
    graded_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (enrollment_id) REFERENCES course_enrollments(id) ON DELETE CASCADE
);

-- Fees table
CREATE TABLE fees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    fee_type ENUM('Tuition', 'Registration', 'Library', 'Technology', 'Activity', 'Other') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE,
    paid_amount DECIMAL(10,2) DEFAULT 0,
    paid_date DATE,
    status ENUM('Pending', 'Paid', 'Overdue', 'Waived') DEFAULT 'Pending',
    description TEXT,
    academic_year VARCHAR(10),
    semester VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Payments table
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    fee_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('Cash', 'Bank Transfer', 'Credit Card', 'Mobile Money', 'Check') NOT NULL,
    reference_number VARCHAR(100),
    transaction_id VARCHAR(100),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'Completed', 'Failed', 'Refunded') DEFAULT 'Pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_id) REFERENCES fees(id) ON DELETE SET NULL
);

-- Library books table
CREATE TABLE library_books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    isbn VARCHAR(20) UNIQUE,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100),
    publisher VARCHAR(100),
    publication_year INT,
    category VARCHAR(100),
    subject VARCHAR(100),
    description TEXT,
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    location VARCHAR(100),
    call_number VARCHAR(50),
    cover_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Book borrowings table
CREATE TABLE book_borrowings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    status ENUM('Borrowed', 'Returned', 'Overdue', 'Lost') DEFAULT 'Borrowed',
    fine_amount DECIMAL(10,2) DEFAULT 0,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES library_books(id) ON DELETE CASCADE
);

-- News and events table
CREATE TABLE news_events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    image VARCHAR(255),
    event_date DATE,
    event_time TIME,
    location VARCHAR(255),
    category ENUM('News', 'Event', 'Announcement', 'Academic') DEFAULT 'News',
    status ENUM('Draft', 'Published', 'Archived') DEFAULT 'Draft',
    author_id INT,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('New', 'Read', 'Replied', 'Closed') DEFAULT 'New',
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admissions applications table
CREATE TABLE admissions_applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    nationality VARCHAR(50),
    address TEXT,
    program VARCHAR(100) NOT NULL,
    previous_education TEXT,
    documents_submitted TEXT,
    status ENUM('Pending', 'Under Review', 'Approved', 'Rejected', 'Waitlisted') DEFAULT 'Pending',
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_by INT,
    reviewed_at TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE SET NULL
);

-- Insert sample data

-- Schools
INSERT INTO schools (name, description, dean, contact_email, contact_phone) VALUES
('School of Informatics', 'Computer Science, IT, and related programs', 'Dr. John Mwangi', 'informatics@internationalcollege.edu', '+254 700 123 456'),
('School of Health Sciences', 'Nursing, Pharmacy, and Public Health programs', 'Prof. Sarah Muthoni', 'health@internationalcollege.edu', '+254 700 123 457'),
('School of Business', 'Business Administration, Finance, and Management programs', 'Dr. Peter Kamau', 'business@internationalcollege.edu', '+254 700 123 458'),
('School of Engineering', 'Civil, Electrical, and Mechanical Engineering programs', 'Prof. Mary Wanjiku', 'engineering@internationalcollege.edu', '+254 700 123 459'),
('School of Education', 'Teaching and Educational Leadership programs', 'Dr. James Ochieng', 'education@internationalcollege.edu', '+254 700 123 460');

-- Sample student
INSERT INTO students (student_id, full_name, email, phone, date_of_birth, gender, nationality, address, program, school, year_of_study, semester, enrollment_date, expected_graduation) VALUES
('STU2024001', 'Nelson Kimethu', 'nelson.kimethu@student.internationalcollege.edu', '+254 743 869 564', '2000-03-15', 'Male', 'Kenyan', 'P.O. Box 12345, Nairobi, Kenya', 'Diploma in Computer Science', 'School of Informatics', 2, 1, '2023-09-01', '2025-06-30');

-- Sample student password
INSERT INTO student_passwords (student_id, password_hash, is_active) VALUES
(1, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', TRUE); -- password: password123

-- Sample courses
INSERT INTO courses (course_code, course_name, description, credits, school_id, duration, fee) VALUES
('CS201', 'Web Development Fundamentals', 'Learn HTML, CSS, and JavaScript for web development', 3, 1, '2 Years', 900.00),
('CS202', 'Database Systems', 'Introduction to database design and SQL', 4, 1, '2 Years', 900.00),
('CS203', 'Computer Networks', 'Network protocols and infrastructure', 3, 1, '2 Years', 900.00),
('CS204', 'Software Engineering', 'Software development methodologies and practices', 4, 1, '2 Years', 900.00),
('CS205', 'Data Structures & Algorithms', 'Advanced programming concepts and problem solving', 4, 1, '2 Years', 900.00);

-- Sample instructors
INSERT INTO instructors (full_name, email, phone, department, title, specialization) VALUES
('Dr. Wycliffe Wakoli', 'w.wakoli@internationalcollege.edu', '+254 700 123 461', 'Computer Science', 'Senior Lecturer', 'Web Development, Software Engineering'),
('Prof. Sarah Muthoni', 's.muthoni@internationalcollege.edu', '+254 700 123 462', 'Computer Science', 'Associate Professor', 'Database Systems, Data Science'),
('Dr. James Ochieng', 'j.ochieng@internationalcollege.edu', '+254 700 123 463', 'Computer Science', 'Lecturer', 'Computer Networks, Cybersecurity'),
('Prof. Mary Wanjiku', 'm.wanjiku@internationalcollege.edu', '+254 700 123 464', 'Computer Science', 'Associate Professor', 'Software Engineering, Project Management'),
('Dr. Peter Kamau', 'p.kamau@internationalcollege.edu', '+254 700 123 465', 'Computer Science', 'Lecturer', 'Data Structures, Algorithms, Programming');

-- Sample course enrollments
INSERT INTO course_enrollments (student_id, course_id, semester, academic_year, enrollment_date, status) VALUES
(1, 1, 'Fall', '2024-2025', '2024-09-01', 'Enrolled'),
(1, 2, 'Fall', '2024-2025', '2024-09-01', 'Enrolled'),
(1, 3, 'Fall', '2024-2025', '2024-09-01', 'Enrolled'),
(1, 4, 'Fall', '2024-2025', '2024-09-01', 'Enrolled'),
(1, 5, 'Fall', '2024-2025', '2024-09-01', 'Enrolled');

-- Sample course schedules
INSERT INTO course_schedules (course_id, instructor_id, day_of_week, start_time, end_time, room, building, semester, academic_year) VALUES
(1, 1, 'Monday', '09:00:00', '10:30:00', '301', 'Computer Lab', 'Fall', '2024-2025'),
(1, 1, 'Wednesday', '09:00:00', '10:30:00', '301', 'Computer Lab', 'Fall', '2024-2025'),
(1, 1, 'Friday', '09:00:00', '10:30:00', '301', 'Computer Lab', 'Fall', '2024-2025'),
(2, 2, 'Tuesday', '11:00:00', '12:30:00', '205', 'Database Lab', 'Fall', '2024-2025'),
(2, 2, 'Thursday', '11:00:00', '12:30:00', '205', 'Database Lab', 'Fall', '2024-2025'),
(3, 3, 'Monday', '14:00:00', '15:30:00', '401', 'Network Lab', 'Fall', '2024-2025'),
(3, 3, 'Wednesday', '14:00:00', '15:30:00', '401', 'Network Lab', 'Fall', '2024-2025'),
(4, 4, 'Tuesday', '16:00:00', '17:30:00', '302', 'Software Lab', 'Fall', '2024-2025'),
(4, 4, 'Thursday', '16:00:00', '17:30:00', '302', 'Software Lab', 'Fall', '2024-2025'),
(5, 5, 'Friday', '13:00:00', '16:00:00', '303', 'Programming Lab', 'Fall', '2024-2025');

-- Sample fees
INSERT INTO fees (student_id, fee_type, amount, due_date, paid_amount, status, description, academic_year, semester) VALUES
(1, 'Tuition', 4500.00, '2025-01-31', 4050.00, 'Pending', 'Tuition fees for Fall 2024 semester', '2024-2025', 'Fall'),
(1, 'Registration', 200.00, '2024-09-15', 200.00, 'Paid', 'Semester registration fee', '2024-2025', 'Fall'),
(1, 'Library', 100.00, '2024-09-15', 100.00, 'Paid', 'Library access and resources', '2024-2025', 'Fall'),
(1, 'Technology', 150.00, '2024-09-15', 150.00, 'Paid', 'Computer lab and IT services', '2024-2025', 'Fall'),
(1, 'Activity', 50.00, '2024-09-15', 50.00, 'Paid', 'Student organizations and events', '2024-2025', 'Fall');

-- Sample library books
INSERT INTO library_books (isbn, title, author, publisher, publication_year, category, subject, total_copies, available_copies, location) VALUES
('978-0123456789', 'Introduction to Computer Science', 'John Smith', 'Tech Books Inc.', 2023, 'Computer Science', 'Programming', 5, 3, 'Computer Science Section'),
('978-0987654321', 'Database Management Systems', 'Sarah Johnson', 'Data Press', 2022, 'Computer Science', 'Databases', 3, 1, 'Database Section'),
('978-1122334455', 'Web Development Fundamentals', 'Michael Brown', 'Web Publishing', 2024, 'Computer Science', 'Web Development', 4, 2, 'Web Development Section'),
('978-5566778899', 'Artificial Intelligence: A Modern Approach', 'Stuart Russell', 'AI Publications', 2023, 'Computer Science', 'Artificial Intelligence', 2, 2, 'AI Section'),
('978-9988776655', 'Machine Learning Basics', 'Andrew Ng', 'ML Press', 2023, 'Computer Science', 'Machine Learning', 3, 3, 'ML Section');

-- Sample book borrowings
INSERT INTO book_borrowings (student_id, book_id, borrow_date, due_date, return_date, status, fine_amount) VALUES
(1, 1, '2024-12-01', '2025-01-10', NULL, 'Overdue', 5.00),
(1, 2, '2024-12-15', '2025-01-25', NULL, 'Borrowed', 0.00),
(1, 3, '2024-12-20', '2025-01-30', NULL, 'Borrowed', 0.00);

-- Sample news and events
INSERT INTO news_events (title, content, excerpt, category, status, views) VALUES
('Annual Graduation Ceremony 2025', 'Join us as we celebrate the achievements of our graduating class of 2025. The ceremony will be held at the main campus auditorium.', 'Annual graduation ceremony for the class of 2025', 'Event', 'Published', 150),
('New Computer Science Lab Opening', 'We are excited to announce the opening of our new state-of-the-art computer science laboratory equipped with the latest technology.', 'New computer science lab opening with latest technology', 'News', 'Published', 89),
('Midterm Examination Schedule', 'Midterm examinations for the Fall 2024 semester will begin on January 20, 2025. Please check your timetable for specific dates and times.', 'Midterm examination schedule for Fall 2024', 'Academic', 'Published', 234);

-- Create indexes for better performance
CREATE INDEX idx_student_id ON students(student_id);
CREATE INDEX idx_student_email ON students(email);
CREATE INDEX idx_course_code ON courses(course_code);
CREATE INDEX idx_enrollment_student ON course_enrollments(student_id);
CREATE INDEX idx_enrollment_course ON course_enrollments(course_id);
CREATE INDEX idx_fees_student ON fees(student_id);
CREATE INDEX idx_borrowings_student ON book_borrowings(student_id);
CREATE INDEX idx_borrowings_book ON book_borrowings(book_id);
CREATE INDEX idx_login_attempts_ip ON login_attempts(ip_address);
CREATE INDEX idx_activity_logs_user ON activity_logs(user_id); 