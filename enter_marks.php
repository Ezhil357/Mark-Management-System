<?php
session_start();
include('db.php');

if(!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'admin'){
    header("Location: login.php");
    exit();
}

$students = $conn->query("SELECT * FROM students");

if(isset($_POST['submit'])){
    $student_id = intval($_POST['student_id']);
    $subject = trim($_POST['subject']);
    $assignment = floatval($_POST['assignment']);
    $internal = floatval($_POST['internal']);
    $final_exam = floatval($_POST['final_exam']);

    // Validate student exists
    $check_student = $conn->prepare("SELECT id FROM students WHERE id = ?");
    $check_student->bind_param("i", $student_id);
    $check_student->execute();
    $result = $check_student->get_result();
    
    if($result->num_rows == 0) {
        $msg = "Error: Selected student does not exist!";
        $msg_type = "danger";
    } else {
        $total = $assignment + $internal + $final_exam;

        // Grade Calculation
        if($total >= 90) $grade = 'A+';
        elseif($total >= 80) $grade = 'A';
        elseif($total >= 70) $grade = 'B';
        elseif($total >= 60) $grade = 'C';
        elseif($total >= 50) $grade = 'D';
        else $grade = 'F';

        if(empty($subject)) {
            $msg = "Error: Subject name cannot be empty!";
            $msg_type = "danger";
        } else {
            $stmt = $conn->prepare("INSERT INTO marks(student_id, subject, assignment_marks, internal_marks, final_exam_marks, total_marks, grade)
                                    VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isdddds", $student_id, $subject, $assignment, $internal, $final_exam, $total, $grade);

            if($stmt->execute()){
                $msg = "Marks entered successfully!";
                $msg_type = "success";
            } else {
                $msg = "Error: " . $stmt->error;
                $msg_type = "danger";
            }
            $stmt->close();
        }
    }
    $check_student->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Marks - Student Grading System</title>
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <a href="dashboard.php" class="btn-back mb-3">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>

                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-pen-fancy"></i> Enter Student Marks</h5>
                    </div>
                    <div class="card-body">
                        <?php if(isset($msg)) { ?>
                            <div class="alert alert-<?php echo $msg_type; ?>" role="alert">
                                <i class="fas fa-<?php echo ($msg_type === 'success') ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                                <?php echo htmlspecialchars($msg); ?>
                            </div>
                        <?php } ?>

                        <form method="POST" class="needs-validation" novalidate>
                            <div class="form-group mb-3">
                                <label for="student_id" class="form-label">
                                    <i class="fas fa-user"></i> Select Student <span style="color: red;">*</span>
                                </label>
                                <select class="form-select" id="student_id" name="student_id" required>
                                    <option value="">-- Select a Student --</option>
                                    <?php 
                                    $students = $conn->query("SELECT * FROM students ORDER BY name");
                                    while($row = $students->fetch_assoc()){ 
                                    ?>
                                        <option value="<?php echo $row['id']; ?>">
                                            <?php echo htmlspecialchars($row['name']); ?> (Roll: <?php echo htmlspecialchars($row['roll_no']); ?>)
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label for="subject" class="form-label">
                                    <i class="fas fa-book"></i> Subject <span style="color: red;">*</span>
                                </label>
                                <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter subject name" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="assignment" class="form-label">
                                            <i class="fas fa-tasks"></i> Assignment Marks <span style="color: red;">*</span>
                                        </label>
                                        <input type="number" class="form-control" id="assignment" name="assignment" placeholder="0-5" min="0" max="5" required>
                                        <small class="text-muted">0-5 marks</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="internal" class="form-label">
                                            <i class="fas fa-pen"></i> Internal Marks <span style="color: red;">*</span>
                                        </label>
                                        <input type="number" class="form-control" id="internal" name="internal" placeholder="0-20" min="0" max="20" required>
                                        <small class="text-muted">0-20 marks</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="final_exam" class="form-label">
                                    <i class="fas fa-file-alt"></i> Final Exam Marks <span style="color: red;">*</span>
                                </label>
                                <input type="number" class="form-control" id="final_exam" name="final_exam" placeholder="0-75" min="0" max="75" required>
                                <small class="text-muted">0-75 marks</small>
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                <strong>Grading Scale:</strong> A+ (90+) | A (80-89) | B (70-79) | C (60-69) | D (50-59) | F (Below 50)
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check"></i> Submit Marks
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer mt-5">
        <p>&copy; 2026 Student Grading System. All rights reserved.</p>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>
