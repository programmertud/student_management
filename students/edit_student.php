<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

checkLogin();

$id = isset($_GET['id']) ? $_GET['id'] : '';
$stmt = $db->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute(array($id));
$student = $stmt->fetch();

if (!$student) {
    header("Location: view_students.php");
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $section = $_POST['section'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    try {
        $stmt = $db->prepare("UPDATE students SET fullname = ?, course = ?, year_level = ?, section = ?, address = ?, contact_number = ?, email = ? WHERE id = ?");
        $stmt->execute(array($fullname, $course, $year_level, $section, $address, $contact, $email, $id));
        header("Location: view_students.php?msg=updated");
        exit();
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

include '../includes/header.php';
?>

<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="view_students.php">Students</a></li>
            <li class="breadcrumb-item active">Edit Student</li>
        </ol>
    </nav>

    <div class="card max-width-800 mx-auto">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold m-0">Edit Student: <?php echo htmlspecialchars($student['student_id']); ?></h5>
        </div>
        <div class="card-body p-4">
            <?php if ($message): ?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="fullname" class="form-control" required value="<?php echo htmlspecialchars($student['fullname']); ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Course</label>
                        <select name="course" class="form-select" required>
                            <option value="BSCS" <?php echo $student['course'] == 'BSCS' ? 'selected' : ''; ?>>BS Computer Science</option>
                            <option value="BSIT" <?php echo $student['course'] == 'BSIT' ? 'selected' : ''; ?>>BS Information Technology</option>
                            <option value="BSEE" <?php echo $student['course'] == 'BSEE' ? 'selected' : ''; ?>>BS Electronics Engineering</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Year Level</label>
                        <select name="year_level" class="form-select" required>
                            <option value="1st Year" <?php echo $student['year_level'] == '1st Year' ? 'selected' : ''; ?>>1st Year</option>
                            <option value="2nd Year" <?php echo $student['year_level'] == '2nd Year' ? 'selected' : ''; ?>>2nd Year</option>
                            <option value="3rd Year" <?php echo $student['year_level'] == '3rd Year' ? 'selected' : ''; ?>>3rd Year</option>
                            <option value="4th Year" <?php echo $student['year_level'] == '4th Year' ? 'selected' : ''; ?>>4th Year</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Section</label>
                        <input type="text" name="section" class="form-control" required value="<?php echo htmlspecialchars($student['section']); ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($student['email']); ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control" required value="<?php echo htmlspecialchars($student['contact_number']); ?>">
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" required value="<?php echo htmlspecialchars($student['address']); ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="view_students.php" class="btn btn-light me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
