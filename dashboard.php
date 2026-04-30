<?php
require_once 'includes/config.php';
$db->exec("DELETE FROM attendance");
require_once 'includes/auth.php';
require_once 'includes/functions.php';

checkLogin();

// Fetch statistics
$total_students = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_courses = $db->query("SELECT COUNT(DISTINCT course) FROM students")->fetchColumn();
$total_attendance = $db->query("SELECT COUNT(*) FROM attendance")->fetchColumn();
$total_sections = $db->query("SELECT COUNT(DISTINCT section) FROM students")->fetchColumn();

// GPA Stats (Module 4 Recursion applied)
$students = getAllStudents();
$total_gpa = 0;
$counts = array(
    'Excellent' => 0,
    'Very Good' => 0,
    'Good' => 0,
    'Passed' => 0,
    'Failed' => 0
);

foreach ($students as $student) {
    $gpa = computeGPA($student['student_id']);
    if ($gpa > 0) {
        $total_gpa += $gpa;
        $remark = getRemarks($gpa);
        if (isset($counts[$remark])) {
            $counts[$remark]++;
        }
    }
}

$avg_gpa = count($students) > 0 && array_sum($counts) > 0 ? $total_gpa / array_sum($counts) : 0;
$honor_students = $counts['Excellent'];
$failed_students = $counts['Failed'];

include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card p-3 mb-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3 text-primary">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Total Students</h6>
                        <h4 class="fw-bold mb-0"><?php echo $total_students; ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 mb-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3 text-success">
                        <i class="bi bi-mortarboard fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Courses</h6>
                        <h4 class="fw-bold mb-0"><?php echo $total_courses; ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 mb-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3 text-info">
                        <i class="bi bi-graph-up fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Average GPA</h6>
                        <h4 class="fw-bold mb-0"><?php echo number_format($avg_gpa, 2); ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 mb-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3 text-warning">
                        <i class="bi bi-star fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Honor Students</h6>
                        <h4 class="fw-bold mb-0"><?php echo $honor_students; ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card p-4 mb-4" style="position: relative;">
                <h5 class="fw-bold mb-4">Grade Distribution</h5>
                <?php if (array_sum($counts) == 0): ?>
                    <div class="d-flex align-items-center justify-content-center" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.8); border-radius: 15px; z-index: 10;">
                        <div class="text-center">
                            <i class="bi bi-bar-chart-steps fs-1 text-muted"></i>
                            <p class="text-muted mt-2">No academic data available yet.</p>
                        </div>
                    </div>
                <?php endif; ?>
                <canvas id="gradeChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-4">Quick Stats</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                        Failed Students
                        <span class="badge bg-danger rounded-pill"><?php echo $failed_students; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                        Attendance Records
                        <span class="badge bg-primary rounded-pill"><?php echo $total_attendance; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                        Sections
                        <span class="badge bg-info rounded-pill"><?php echo $total_sections; ?></span>
                    </li>
                </ul>
            </div>
            <div class="card p-4">
                <h5 class="fw-bold mb-3">System Actions</h5>
                <a href="/data/backup.txt" class="btn btn-outline-primary btn-sm mb-2 w-100" download>
                    <i class="bi bi-download"></i> Download Backup
                </a>
                <a href="/students/add_student.php" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-plus-lg"></i> Add New Student
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('gradeChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Excellent', 'Very Good', 'Good', 'Passed', 'Failed'],
                datasets: [{
                    label: 'Academic Performance',
                    data: [
                        <?php echo $counts['Excellent']; ?>, 
                        <?php echo $counts['Very Good']; ?>, 
                        <?php echo $counts['Good']; ?>, 
                        <?php echo $counts['Passed']; ?>, 
                        <?php echo $counts['Failed']; ?>
                    ],
                    backgroundColor: [
                        '#6366f1', '#a855f7', '#3b82f6', '#10b981', '#ef4444'
                    ],
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
