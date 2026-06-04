<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grading System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .hero-section {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: white;
            padding: 20px;
        }
        .hero-content {
            text-align: center;
            animation: fadeInDown 0.8s ease-in;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }
        .login-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .login-btn-card {
            background: white;
            border-radius: 12px;
            padding: 40px 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }
        .login-btn-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
            text-decoration: none;
            color: inherit;
        }
        .login-btn-card-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        .login-btn-card h3 {
            color: #1e293b;
            font-weight: 700;
            margin: 15px 0 10px 0;
        }
        .login-btn-card p {
            color: #64748b;
            font-size: 0.95rem;
            margin: 0;
        }
        .admin-icon { color: #2563eb; }
        .student-icon { color: #10b981; }
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="hero-content">
            <h1>
                <i class="fas fa-graduation-cap" style="margin-right: 15px;"></i>SGS
            </h1>
            <p>Student Grading System</p>
            <p style="font-size: 1rem; opacity: 0.8;">Choose your login type to continue</p>

            <div class="login-buttons">
                <!-- Admin Login Card -->
                <a href="login.php" class="login-btn-card">
                    <div class="login-btn-card-icon admin-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3>Admin Login</h3>
                    <p>Access admin panel to manage students and marks</p>
                </a>

                <!-- Student Login Card -->
                <a href="student_login.php" class="login-btn-card">
                    <div class="login-btn-card-icon student-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3>Student Login</h3>
                    <p>View your marks and academic performance</p>
                </a>
            </div>

            <div style="margin-top: 60px; opacity: 0.8;">
                <p>First time using this system? <a href="setup.php" style="color: white; text-decoration: underline;">Run Setup</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
