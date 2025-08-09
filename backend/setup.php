<?php
// Database Setup Script for International College
// Run this script once to set up the database

echo "Setting up International College Database...\n";

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Create connection without database
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to MySQL server successfully.\n";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS international_college CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql);
    echo "Database 'international_college' created successfully.\n";
    
    // Select the database
    $pdo->exec("USE international_college");
    
    // Read and execute SQL file
    $sql_file = 'database.sql';
    if (file_exists($sql_file)) {
        $sql_content = file_get_contents($sql_file);
        
        // Split SQL into individual statements
        $statements = array_filter(array_map('trim', explode(';', $sql_content)));
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                try {
                    $pdo->exec($statement);
                    echo "Executed SQL statement successfully.\n";
                } catch (PDOException $e) {
                    echo "Error executing statement: " . $e->getMessage() . "\n";
                }
            }
        }
        
        echo "Database setup completed successfully!\n";
        echo "Sample data has been inserted.\n";
        
        // Display setup summary
        echo "\n=== SETUP SUMMARY ===\n";
        echo "Database: international_college\n";
        echo "Tables created: students, courses, instructors, enrollments, etc.\n";
        echo "Sample student: STU2024001 (Nelson Kimethu)\n";
        echo "Sample password: password123\n";
        echo "Login URL: http://localhost:8000/login.html\n";
        
    } else {
        echo "Error: database.sql file not found!\n";
    }
    
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
    echo "Please make sure MySQL is running and credentials are correct.\n";
}

echo "\nSetup script completed.\n";
?> 