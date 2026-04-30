<?php
/**
 * Core Functions for Student Management System
 * Demonstrating academic modules: Arrays, File Processing, Recursion, and Algorithms.
 */

require_once 'config.php';

// --- MODULE 2: APPLIED ARRAYS & STRUCTURED DATA ---

/**
 * Fetch all students and return as an array
 */
function getAllStudents() {
    global $db;
    $stmt = $db->query("SELECT * FROM students ORDER BY fullname ASC");
    return $stmt->fetchAll();
}

/**
 * Fetch a single student by ID
 */
function getStudentById($student_id) {
    global $db;
    $stmt = $db->prepare("SELECT * FROM students WHERE student_id = ?");
    $stmt->execute(array($student_id));
    return $stmt->fetch();
}

// --- MODULE 4: RECURSION & ALGORITHMIC THINKING ---

/**
 * Recursive function to calculate the average of an array of grades
 * Satisfies Module 4 requirements.
 */
function recursiveAverage($grades, $index = 0, $sum = 0) {
    // Base case: if we've processed all elements
    if ($index === count($grades)) {
        return count($grades) > 0 ? $sum / count($grades) : 0;
    }
    // Recursive step: add current grade to sum and move to next index
    return recursiveAverage($grades, $index + 1, $sum + $grades[$index]);
}

/**
 * Compute GPA based on subject grades
 */
function computeGPA($student_id) {
    global $db;
    $stmt = $db->prepare("SELECT grade FROM grades WHERE student_id = ?");
    $stmt->execute(array($student_id));
    $grades = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($grades)) return 0;
    
    // Using recursion for average calculation as required
    return recursiveAverage($grades);
}

/**
 * Get Academic Remarks based on GPA
 */
function getRemarks($score) {
    if ($score >= 1.0 && $score <= 1.5) return "Excellent";
    if ($score > 1.5 && $score <= 2.0) return "Very Good";
    if ($score > 2.0 && $score <= 2.5) return "Good";
    if ($score > 2.5 && $score <= 3.0) return "Passed";
    return "Failed";
}

// --- MODULE 5: ALGORITHM SELECTION & CODE OPTIMIZATION ---

/**
 * Bubble Sort Algorithm
 * Sorts an array of students by a specific key.
 */
function bubbleSort(&$array, $key) {
    $n = count($array);
    $start_time = microtime(true);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($array[$j][$key] > $array[$j + 1][$key]) {
                // Swap
                $temp = $array[$j];
                $array[$j] = $array[$j + 1];
                $array[$j + 1] = $temp;
            }
        }
    }
    return microtime(true) - $start_time;
}

/**
 * Selection Sort Algorithm
 * Sorts an array of students by a specific key.
 */
function selectionSort(&$array, $key) {
    $n = count($array);
    $start_time = microtime(true);
    for ($i = 0; $i < $n - 1; $i++) {
        $min_idx = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            if ($array[$j][$key] < $array[$min_idx][$key]) {
                $min_idx = $j;
            }
        }
        // Swap
        $temp = $array[$min_idx];
        $array[$min_idx] = $array[$i];
        $array[$i] = $temp;
    }
    return microtime(true) - $start_time;
}

/**
 * Linear Search Algorithm
 */
function linearSearch($array, $key, $value) {
    $start_time = microtime(true);
    $results = array();
    foreach ($array as $item) {
        if (strpos(strtolower($item[$key]), strtolower($value)) !== false) {
            $results[] = $item;
        }
    }
    $execution_time = microtime(true) - $start_time;
    return array('results' => $results, 'time' => $execution_time);
}

/**
 * Binary Search Algorithm (Requires sorted array)
 */
function binarySearch($array, $key, $value) {
    // First, ensure array is sorted by the key
    selectionSort($array, $key);
    
    $start_time = microtime(true);
    $low = 0;
    $high = count($array) - 1;
    $result = null;

    while ($low <= $high) {
        $mid = floor(($low + $high) / 2);
        if (strtolower($array[$mid][$key]) == strtolower($value)) {
            $result = $array[$mid];
            break;
        }
        if (strtolower($array[$mid][$key]) < strtolower($value)) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    $execution_time = microtime(true) - $start_time;
    return array('result' => $result, 'time' => $execution_time);
}

// --- MODULE 3: FILE PROCESSING & PERSISTENT DATA ---

/**
 * Export data to CSV
 */
function exportToCSV($filename, $data, $headers) {
    $filepath = __DIR__ . '/../exports/' . $filename;
    $f = fopen($filepath, 'w');
    fputcsv($f, $headers);
    foreach ($data as $row) {
        fputcsv($f, $row);
    }
    fclose($f);
    return $filepath;
}

/**
 * Backup Database to TXT
 */
function backupDatabase() {
    global $db;
    $backup_file = __DIR__ . '/../data/backup.txt';
    $handle = fopen($backup_file, 'w');
    
    // Simplified backup: Export student records as text
    $students = getAllStudents();
    fwrite($handle, "STUDENT RECORDS BACKUP - " . date('Y-m-d H:i:s') . "\n");
    fwrite($handle, str_repeat("-", 50) . "\n");
    foreach ($students as $s) {
        fwrite($handle, "ID: {$s['student_id']} | Name: {$s['fullname']} | Course: {$s['course']}\n");
    }
    fclose($handle);
}
?>
