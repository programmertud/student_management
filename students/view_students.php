<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

checkLogin();

$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'fullname';
$algo = isset($_GET['algo']) ? $_GET['algo'] : '';
$students = getAllStudents();

// Apply search if query exists
if (!empty($search)) {
    $searchResult = linearSearch($students, 'fullname', $search);
    $students = $searchResult['results'];
    $searchTime = $searchResult['time'];
}

// Apply sorting if algorithm is selected (Module 5)
$sortTime = 0;
if (!empty($algo)) {
    if ($algo === 'bubble') {
        $sortTime = bubbleSort($students, $sort_by);
    } elseif ($algo === 'selection') {
        $sortTime = selectionSort($students, $sort_by);
    }
}

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Student Directory</h3>
        <a href="add_student.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Student</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search by name..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="sort_by" class="form-select">
                        <option value="fullname" <?php echo $sort_by == 'fullname' ? 'selected' : ''; ?>>Sort by Name</option>
                        <option value="student_id" <?php echo $sort_by == 'student_id' ? 'selected' : ''; ?>>Sort by ID</option>
                        <option value="course" <?php echo $sort_by == 'course' ? 'selected' : ''; ?>>Sort by Course</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="algo" class="form-select">
                        <option value="">No Sorting</option>
                        <option value="bubble" <?php echo $algo == 'bubble' ? 'selected' : ''; ?>>Bubble Sort</option>
                        <option value="selection" <?php echo $algo == 'selection' ? 'selected' : ''; ?>>Selection Sort</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">Apply</button>
                </div>
            </form>
            <div class="mt-2 small text-muted d-flex justify-content-between">
                <?php if (!empty($search)): ?>
                    <span>Found <?php echo count($students); ?> results in <?php echo number_format($searchTime, 6); ?>s (Linear Search)</span>
                <?php endif; ?>
                <?php if (!empty($algo)): ?>
                    <span class="ms-auto text-success">Sorted in <?php echo number_format($sortTime, 6); ?>s using <?php echo ucfirst($algo); ?> Sort</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Course</th>
                    <th>Year & Section</th>
                    <th>Email</th>
                    <th>GPA</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): 
                    $gpa = computeGPA($student['student_id']);
                ?>
                <tr>
                    <td class="fw-bold"><?php echo htmlspecialchars($student['student_id']); ?></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($student['fullname']); ?>&background=random" class="rounded-circle me-2" width="30">
                            <?php echo htmlspecialchars($student['fullname']); ?>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($student['course']); ?></td>
                    <td><?php echo htmlspecialchars($student['year_level']); ?> - <?php echo htmlspecialchars($student['section']); ?></td>
                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                    <td>
                        <span class="badge bg-<?php echo $gpa <= 2.5 ? 'success' : 'danger'; ?> bg-opacity-10 text-<?php echo $gpa <= 2.5 ? 'success' : 'danger'; ?>">
                            <?php echo number_format($gpa, 2); ?>
                        </span>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-pencil"></i></a>
                            <a href="delete_student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($students)): ?>
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No students found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
