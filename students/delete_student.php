<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

checkLogin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $db->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute(array($id));
}

header("Location: view_students.php?msg=deleted");
exit();
?>
