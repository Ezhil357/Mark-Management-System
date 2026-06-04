<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'admin'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Grading System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-graduation-cap"></i> SGS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <h2><i class="fas fa-home"></i> Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>Manage your student grading system efficiently</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="dashboard-grid">
            <!-- Add Student Card -->
            <a href="add_student.php" class="dashboard-card">
                <div class="dashboard-card-icon" style="color: #2563eb;">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h4>Add Student</h4>
                <p>Register new students in the system</p>
            </a>

            <!-- Enter Marks Card -->
            <a href="enter_marks.php" class="dashboard-card">
                <div class="dashboard-card-icon" style="color: #10b981;">
                    <i class="fas fa-pen-fancy"></i>
                </div>
                <h4>Enter Marks</h4>
                <p>Record student marks and grades</p>
            </a>

            <!-- View Reports Card -->
            <a href="view_report.php" class="dashboard-card">
                <div class="dashboard-card-icon" style="color: #f59e0b;">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h4>View Reports</h4>
                <p>View detailed student grade reports</p>
            </a>
        </div>

        <!-- Quick Stats -->
        <div class="row mt-5">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">
                            <i class="fas fa-users" style="color: #2563eb;"></i> Total Students
                        </h5>
                        <p class="card-text" style="font-size: 2rem; font-weight: 700; color: #2563eb;">
                            <?php 
                            include('db.php');
                            $result = $conn->query("SELECT COUNT(*) as count FROM students");
                            $row = $result->fetch_assoc();
                            echo $row['count'];
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2026 Student Grading System. All rights reserved.</p>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
