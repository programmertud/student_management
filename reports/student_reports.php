<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

checkLogin();

$students = getAllStudents();

if (isset($_GET['export'])) {
    $type = $_GET['export'];
    if ($type === 'csv') {
        $headers = array('ID', 'Student ID', 'Full Name', 'Course', 'Year', 'Section', 'Email');
        $data = array();
        foreach ($students as $s) {
            $data[] = array($s['id'], $s['student_id'], $s['fullname'], $s['course'], $s['year_level'], $s['section'], $s['email']);
        }
        $file = exportToCSV('students_report_' . date('Ymd') . '.csv', $data, $headers);
        header('Content-Type: application/csv');
        header('Content-Disposition: attachment; filename="'.basename($file).'";');
        readfile($file);
        exit();
    } elseif ($type === 'txt') {
        backupDatabase();
        $file = __DIR__ . '/../data/backup.txt';
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="system_backup.txt";');
        readfile($file);
        exit();
    }
}

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">System Reports</h3>
        <div class="btn-group">
            <a href="?export=csv" class="btn btn-success"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
            <a href="?export=txt" class="btn btn-dark"><i class="bi bi-file-earmark-text"></i> Download Backup (TXT)</a>
            <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Print</button>
        </div>
    </div>

    <div class="card p-4">
        <div class="text-center mb-4 printable-header d-none d-print-block">
            <h2 class="fw-bold">Student Management System</h2>
            <h5>Student Master List Report</h5>
            <p class="text-muted">Generated on: <?php echo date('F j, Y, g:i a'); ?></p>
            <hr>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Course</th>
                        <th>Year & Section</th>
                        <th>GPA</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($students as $student): 
                        $gpa = computeGPA($student['student_id']);
                        $remarks = getRemarks($gpa);
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                        <td><?php echo htmlspecialchars($student['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($student['course']); ?></td>
                        <td><?php echo htmlspecialchars($student['year_level']); ?> - <?php echo htmlspecialchars($student['section']); ?></td>
                        <td><?php echo number_format($gpa, 2); ?></td>
                        <td><?php echo $remarks; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4 text-center d-none d-print-block">
            <div class="row mt-5">
                <div class="col-6">
                    <p class="mb-0">__________________________</p>
                    <p>Prepared By</p>
                </div>
                <div class="col-6">
                    <p class="mb-0">__________________________</p>
                    <p>Verified By</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .sidebar, .navbar, .btn-group, .breadcrumb {
        display: none !important;
    }
    .main-content {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .d-print-block {
        display: block !important;
    }
}
</style>

<?php include '../includes/footer.php'; ?>
