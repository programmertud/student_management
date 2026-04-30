<?php
/**
 * Database Setup Script
 * Initializes the SQLite database and tables.
 */

require_once 'includes/config.php';

try {
    // Students table
    $db->exec("CREATE TABLE IF NOT EXISTS students (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id TEXT UNIQUE,
        fullname TEXT,
        course TEXT,
        year_level TEXT,
        section TEXT,
        address TEXT,
        contact_number TEXT,
        email TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Grades table
    $db->exec("CREATE TABLE IF NOT EXISTS grades (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id TEXT,
        subject_name TEXT,
        grade REAL,
        FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
    )");

    // Attendance table
    $db->exec("CREATE TABLE IF NOT EXISTS attendance (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id TEXT,
        attendance_date DATE,
        status TEXT,
        FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
    )");

    echo "Database setup successfully!";
} catch (PDOException $e) {
    die("Setup Failed: " . $e->getMessage());
}
?>
