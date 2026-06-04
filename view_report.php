<?php
session_start();
include('db.php');

if(!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'admin'){
    header("Location: login.php");
    exit();
}

$marks = $conn->query("SELECT m.*, s.name, s.roll_no FROM marks m JOIN students s ON m.student_id = s.id ORDER BY s.roll_no");

// Function to get grade badge
function getGradeBadge($grade) {
    $badgeClass = 'grade-a';
    switch($grade) {
        case 'A':
        case 'A+':
            $badgeClass = 'grade-a';
            break;
        case 'B':
            $badgeClass = 'grade-b';
            break;
        case 'C':
            $badgeClass = 'grade-c';
            break;
        case 'D':
            $badgeClass = 'grade-d';
            break;
        case 'F':
            $badgeClass = 'grade-f';
            break;
    }
    return '<span class="grade-badge ' . $badgeClass . '">' . htmlspecialchars($grade) . '</span>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Reports - Student Grading System</title>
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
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

    <!-- Main Content -->
    <div class="container mt-5">
        <a href="dashboard.php" class="btn-back mb-3">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>

        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-bar"></i> Student Grade Reports</h5>
            </div>
            <div class="card-body">
                <?php if($marks && $marks->num_rows > 0) { ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Roll No</th>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th class="text-center">Assignment</th>
                                    <th class="text-center">Internal</th>
                                    <th class="text-center">Final Exam</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                while($row = $marks->fetch_assoc()){ 
                                    $gradeClass = '';
                                    if(strpos($row['grade'], 'A') !== false) $gradeClass = 'table-success';
                                    elseif($row['grade'] === 'B') $gradeClass = 'table-info';
                                    elseif($row['grade'] === 'C') $gradeClass = 'table-warning';
                                    elseif($row['grade'] === 'D') $gradeClass = 'table-warning';
                                    else $gradeClass = 'table-danger';
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['roll_no']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($row['assignment_marks']); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($row['internal_marks']); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($row['final_exam_marks']); ?></td>
                                    <td class="text-center"><strong><?php echo htmlspecialchars($row['total_marks']); ?></strong></td>
                                    <td class="text-center"><?php echo getGradeBadge($row['grade']); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h6 class="card-title">Total Records</h6>
                                        <h4 style="color: #2563eb; font-weight: 700;">
                                            <?php echo $marks->num_rows; ?>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-info text-center" role="alert">
                        <i class="fas fa-info-circle"></i>
                        <strong> No records found.</strong> Please add students and enter their marks first.
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer mt-5">
        <p>&copy; 2026 Student Grading System. All rights reserved.</p>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
