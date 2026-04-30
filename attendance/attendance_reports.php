<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

checkLogin();

// Mark attendance logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_attendance'])) {
    $student_id = $_POST['student_id'];
    $date = $_POST['attendance_date'];
    $status = $_POST['status'];

    $stmt = $db->prepare("INSERT INTO attendance (student_id, attendance_date, status) VALUES (?, ?, ?)");
    $stmt->execute(array($student_id, $date, $status));
    header("Location: attendance_reports.php?msg=marked");
    exit();
}

$students = getAllStudents();
$attendance_logs = $db->query("SELECT a.*, s.fullname FROM attendance a JOIN students s ON a.student_id = s.student_id ORDER BY a.attendance_date DESC LIMIT 50")->fetchAll();

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3">Mark Attendance</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">Select Student</option>
                            <?php foreach ($students as $s): ?>
                                <option value="<?php echo $s['student_id']; ?>"><?php echo htmlspecialchars($s['fullname']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="attendance_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="present" value="Present" checked>
                                <label class="form-check-label" for="present">Present</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="absent" value="Absent">
                                <label class="form-check-label" for="absent">Absent</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="late" value="Late">
                                <label class="form-check-label" for="late">Late</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="mark_attendance" class="btn btn-primary w-100">Submit Attendance</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Recent Attendance History</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Student Name</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendance_logs as $log): ?>
                            <tr>
                                <td><?php echo date('M j, Y', strtotime($log['attendance_date'])); ?></td>
                                <td><?php echo htmlspecialchars($log['fullname']); ?></td>
                                <td>
                                    <?php 
                                    $color = 'success';
                                    if ($log['status'] == 'Absent') $color = 'danger';
                                    if ($log['status'] == 'Late') $color = 'warning';
                                    ?>
                                    <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?>">
                                        <?php echo $log['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($attendance_logs)): ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No records found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
