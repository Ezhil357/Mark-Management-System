<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}
include('db.php');

// Get student's marks
$student_id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT m.*, s.name, s.roll_no, s.class FROM marks m JOIN students s ON m.student_id = s.id WHERE m.student_id = ? ORDER BY m.subject");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$marks = $stmt->get_result();

// Fetch all marks into array
$marks_array = array();
$total_marks = 0;
$num_subjects = 0;

while($row = $marks->fetch_assoc()) {
    $marks_array[] = $row;
    $total_marks += $row['total_marks'];
    $num_subjects++;
}

$average_marks = $num_subjects > 0 ? round($total_marks / $num_subjects, 2) : 0;
$stmt->close();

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
    <title>Student Dashboard - Student Grading System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="student_dashboard.php">
                <i class="fas fa-graduation-cap"></i> SGS - Student Portal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['student_name']); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="student_logout.php">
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
            <h2><i class="fas fa-home"></i> Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h2>
            <p>View your marks and academic performance</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mt-5">
        <!-- Student Info Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="card-title">Roll Number</h6>
                        <p class="card-text" style="font-size: 1.5rem; font-weight: 700; color: #2563eb;">
                            <?php echo htmlspecialchars($_SESSION['student_roll_no']); ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="card-title">Class</h6>
                        <p class="card-text" style="font-size: 1.5rem; font-weight: 700; color: #10b981;">
                            <?php echo htmlspecialchars($_SESSION['student_class']); ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="card-title">Subjects</h6>
                        <p class="card-text" style="font-size: 1.5rem; font-weight: 700; color: #f59e0b;">
                            <?php echo $num_subjects; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6 class="card-title">Average Score</h6>
                        <p class="card-text" style="font-size: 1.5rem; font-weight: 700; color: #8b5cf6;">
                            <?php echo $average_marks; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Marks Table -->
        <div class="card mt-4">
            <div class="card-header">
                <h5><i class="fas fa-clipboard-list"></i> Your Marks & Grades</h5>
            </div>
            <div class="card-body">
                <?php if(count($marks_array) > 0) { ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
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
                                foreach($marks_array as $row){ 
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['subject']); ?></strong></td>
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

                    <!-- Grade Scale Info -->
                    <div class="alert alert-info mt-4">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Grading Scale:</strong> A+ (90+) | A (80-89) | B (70-79) | C (60-69) | D (50-59) | F (Below 50)
                    </div>
                <?php } else { ?>
                    <div class="alert alert-info text-center" role="alert">
                        <i class="fas fa-info-circle"></i>
                        <strong> No marks recorded yet.</strong> Please contact your administrator.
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
