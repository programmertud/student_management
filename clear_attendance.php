<?php
require_once 'includes/config.php';
try {
    $db->exec("DELETE FROM attendance");
    echo "Attendance cleared successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
unlink(__FILE__); // Delete this script after execution
?>
