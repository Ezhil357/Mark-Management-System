<?php
session_start();
include('db.php');

$error = "";

if(isset($_POST['login'])){
    $roll_no = trim($_POST['roll_no']);
    $password = trim($_POST['password']);

    if(empty($roll_no) || empty($password)){
        $error = "Roll number and password are required!";
    } else {
        // Using prepared statements
        $stmt = $conn->prepare("SELECT id, name, roll_no, class FROM students WHERE roll_no = ? AND student_password = ?");
        
        if($stmt){
            $hashed_password = md5($password);
            $stmt->bind_param("ss", $roll_no, $hashed_password);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0){
                $student = $result->fetch_assoc();
                $_SESSION['student_id'] = $student['id'];
                $_SESSION['student_name'] = $student['name'];
                $_SESSION['student_roll_no'] = $student['roll_no'];
                $_SESSION['student_class'] = $student['class'];
                $_SESSION['user_type'] = 'student';
                header("Location: student_dashboard.php");
                exit();
            } else {
                $error = "Invalid roll number or password!";
            }
            $stmt->close();
        } else {
            $error = "Database error. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - Student Grading System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1><i class="fas fa-graduation-cap"></i></h1>
                <h1>SGS</h1>
                <p>Student Portal</p>
            </div>
            <div class="login-body">
                <?php if(isset($error)) { ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php } ?>
                
                <form method="POST" class="login-form">
                    <div class="form-group">
                        <label for="roll_no" class="form-label">
                            <i class="fas fa-id-card"></i> Roll Number
                        </label>
                        <input type="text" class="form-control" id="roll_no" name="roll_no" placeholder="Enter your roll number" required>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary btn-block w-100">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>

                <hr style="margin: 20px 0;">

                <div style="text-align: center;">
                    <p style="margin-bottom: 15px; color: #64748b;">Are you an Admin?</p>
                    <a href="login.php" class="btn btn-secondary w-100">
                        <i class="fas fa-user-tie"></i> Admin Login
                    </a>
                </div>

                <div style="text-align: center; margin-top: 15px;">
                    <a href="index.php" style="color: #2563eb; text-decoration: none; font-size: 0.9rem;">
                        <i class="fas fa-arrow-left"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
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
