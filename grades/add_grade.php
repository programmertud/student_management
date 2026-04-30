<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

checkLogin();

$student_id = isset($_GET['student_id']) ? $_GET['student_id'] : '';
$student = getStudentById($student_id);

if (!$student) {
    header("Location: view_grades.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjects = array('Mathematics', 'Science', 'English', 'Programming', 'Electronics');
    
    foreach ($subjects as $sub) {
        $grade = $_POST[str_replace(' ', '_', $sub)];
        if ($grade !== '') {
            // Check if grade exists
            $stmt = $db->prepare("SELECT id FROM grades WHERE student_id = ? AND subject_name = ?");
            $stmt->execute(array($student_id, $sub));
            $exists = $stmt->fetch();

            if ($exists) {
                $stmt = $db->prepare("UPDATE grades SET grade = ? WHERE student_id = ? AND subject_name = ?");
                $stmt->execute(array($grade, $student_id, $sub));
            } else {
                $stmt = $db->prepare("INSERT INTO grades (student_id, subject_name, grade) VALUES (?, ?, ?)");
                $stmt->execute(array($student_id, $sub, $grade));
            }
        }
    }
    header("Location: view_grades.php?msg=updated");
    exit();
}

// Fetch existing grades
$stmt = $db->prepare("SELECT subject_name, grade FROM grades WHERE student_id = ?");
$stmt->execute(array($student_id));
$current_grades = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="card max-width-600 mx-auto">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold m-0">Update Grades for <?php echo htmlspecialchars($student['fullname']); ?></h5>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <?php 
                $subjects = array('Mathematics', 'Science', 'English', 'Programming', 'Electronics');
                foreach ($subjects as $sub): 
                    $field_name = str_replace(' ', '_', $sub);
                    $val = isset($current_grades[$sub]) ? $current_grades[$sub] : '';
                ?>
                <div class="mb-3">
                    <label class="form-label"><?php echo $sub; ?></label>
                    <input type="number" step="0.25" name="<?php echo $field_name; ?>" class="form-control" value="<?php echo $val; ?>" min="1.0" max="5.0" required>
                    <div class="form-text">College Scale: 1.0 (Highest) to 5.0 (Failed)</div>
                </div>
                <?php endforeach; ?>

                <div class="d-flex justify-content-end mt-4">
                    <a href="view_grades.php" class="btn btn-light me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">Save Grades</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
