<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

checkLogin();

$students = getAllStudents();

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Grade Management</h3>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Mathematics</th>
                    <th>Science</th>
                    <th>English</th>
                    <th>Programming</th>
                    <th>Electronics</th>
                    <th>GPA</th>
                    <th>Remarks</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): 
                    // Fetch individual subject grades
                    $stmt = $db->prepare("SELECT subject_name, grade FROM grades WHERE student_id = ?");
                    $stmt->execute(array($student['student_id']));
                    $subject_grades = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
                    
                    $subjects = array('Mathematics', 'Science', 'English', 'Programming', 'Electronics');
                    $gpa = computeGPA($student['student_id']);
                    $remarks = getRemarks($gpa);
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                    <td><?php echo htmlspecialchars($student['fullname']); ?></td>
                    <?php foreach ($subjects as $sub): ?>
                        <td class="text-center">
                            <?php echo isset($subject_grades[$sub]) ? number_format($subject_grades[$sub], 1) : '<span class="text-muted">-</span>'; ?>
                        </td>
                    <?php endforeach; ?>
                    <td class="fw-bold"><?php echo number_format($gpa, 2); ?></td>
                    <td>
                        <span class="status-badge bg-<?php echo $remarks == 'Failed' ? 'danger' : ($remarks == 'Excellent' ? 'primary' : 'success'); ?> bg-opacity-10 text-<?php echo $remarks == 'Failed' ? 'danger' : ($remarks == 'Excellent' ? 'primary' : 'success'); ?>">
                            <?php echo $remarks; ?>
                        </span>
                    </td>
                    <td>
                        <a href="add_grade.php?student_id=<?php echo $student['student_id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-plus-circle"></i> Update
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
