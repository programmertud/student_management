<?php
/**
 * Database Configuration and Connection
 * Using PDO SQLite
 */

define('DB_PATH', __DIR__ . '/../data/database.db');

// Dynamically determine the base URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$base_url = $protocol . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
// Normalize base URL (ensure it doesn't end with a subdirectory if we are deep in one)
// A better way is to use a fixed project folder name or just relative paths with ../
define('BASE_URL', '/Student Management System/'); 

try {
    $db = new PDO('sqlite:' . DB_PATH);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}

// Start session if not already started
if (session_id() == '') {
    session_start();
}

// Auto-initialize database tables if they don't exist
try {
    $db->query("SELECT 1 FROM students LIMIT 1");
} catch (Exception $e) {
    // If table doesn't exist, run setup logic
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

    $db->exec("CREATE TABLE IF NOT EXISTS grades (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id TEXT,
        subject_name TEXT,
        grade REAL,
        FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS attendance (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id TEXT,
        attendance_date DATE,
        status TEXT,
        FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
    )");
}
?>
