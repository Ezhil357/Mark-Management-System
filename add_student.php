<?php
session_start();
include('db.php');

if(!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'admin'){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit'])){
    $roll_no = $_POST['roll_no'];
    $name = $_POST['name'];
    $class = $_POST['class'];

    $sql = "INSERT INTO students (roll_no, name, class) VALUES ('$roll_no', '$name', '$class')";
    if($conn->query($sql) === TRUE){
        $msg = "Student added successfully!";
        $msg_type = "success";
    } else {
        $msg = "Error: " . $conn->error;
        $msg_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Student Grading System</title>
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
                        <h5><i class="fas fa-user-plus"></i> Add New Student</h5>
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
                                <label for="roll_no" class="form-label">
                                    <i class="fas fa-id-card"></i> Roll Number <span style="color: red;">*</span>
                                </label>
                                <input type="text" class="form-control" id="roll_no" name="roll_no" placeholder="Enter roll number" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user"></i> Student Name <span style="color: red;">*</span>
                                </label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name" required>
                            </div>

                            <div class="form-group mb-4">
                                <label for="class" class="form-label">
                                    <i class="fas fa-book"></i> Class <span style="color: red;">*</span>
                                </label>
                                <input type="text" class="form-control" id="class" name="class" placeholder="Enter class (e.g., 10A, 12B)" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-plus"></i> Add Student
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
