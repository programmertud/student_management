<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            --glass-bg: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(255, 255, 255, 0.2);
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            transition: background-color 0.3s, color 0.3s;
        }

        body.dark-mode {
            background-color: #0f172a;
            color: #f1f5f9;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #1e293b;
            color: white;
            padding-top: 20px;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: #94a3b8;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 15px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s;
            background: white;
        }

        .dark-mode .card {
            background: #1e293b;
            color: #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .navbar {
            background: white;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 15px 30px;
            border-radius: 15px;
        }

        .dark-mode .navbar {
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            padding: 10px 20px;
            font-weight: 600;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .table-responsive {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .dark-mode .table-responsive {
            background: #1e293b;
        }

        .dark-mode .table {
            color: #f1f5f9;
        }

        .dark-mode .table th {
            color: #94a3b8;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<?php 
// Determine relative path to root by counting directory depth
// Works whether the project is in the root or a subdirectory
$script_path = trim($_SERVER['SCRIPT_NAME'], '/');
$parts = explode('/', $script_path);
// If we are in a subdirectory of the project (e.g., 'students/view.php')
// the count will be at least 2 if project is in root, or more if project is in a subfolder.
// However, since we know our structure, we can just check if the current file is in a subfolder.
$current_page = basename($_SERVER['SCRIPT_NAME']);
$current_dir = strtolower(basename(dirname($_SERVER['SCRIPT_NAME'])));
$base = '';
// List of our subdirectories (lowercase)
$subdirs = array('students', 'grades', 'attendance', 'algorithms', 'reports');
if (in_array($current_dir, $subdirs)) {
    $base = '../';
}
?>

<?php if (isset($_SESSION['admin_logged_in'])): ?>
    <div class="sidebar" id="sidebar">
        <div class="px-4 mb-4">
            <h4 class="fw-bold">StudentSMS</h4>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo $base; ?>dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'students') !== false ? 'active' : ''; ?>" href="<?php echo $base; ?>students/view_students.php">
                <i class="bi bi-people"></i> Students
            </a>
            <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'grades') !== false ? 'active' : ''; ?>" href="<?php echo $base; ?>grades/view_grades.php">
                <i class="bi bi-journal-check"></i> Grades
            </a>
            <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'attendance') !== false ? 'active' : ''; ?>" href="<?php echo $base; ?>attendance/attendance_reports.php">
                <i class="bi bi-calendar-check"></i> Attendance
            </a>

            <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'reports') !== false ? 'active' : ''; ?>" href="<?php echo $base; ?>reports/student_reports.php">
                <i class="bi bi-file-earmark-text"></i> Reports
            </a>
            <hr class="mx-3 text-secondary">
            <a class="nav-link text-danger" href="<?php echo $base; ?>logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </div>
<?php endif; ?>

<div class="main-content">
    <?php if (isset($_SESSION['admin_logged_in'])): ?>
    <nav class="navbar d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <button class="btn btn-light d-md-none me-2" id="toggleSidebar">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="m-0 fw-semibold">Academic Management System</h5>
        </div>
        <div class="d-flex align-items-center">
            <div class="form-check form-switch me-3">
                <input class="form-check-input" type="checkbox" id="darkModeToggle">
                <label class="form-check-label" for="darkModeToggle"><i class="bi bi-moon-stars"></i></label>
            </div>
            <span class="me-3 d-none d-md-inline">Welcome, <strong>Admin</strong></span>
            <img src="https://ui-avatars.com/api/?name=Admin&background=6366f1&color=fff" class="rounded-circle" width="35" alt="Profile">
        </div>
    </nav>
    <?php endif; ?>
