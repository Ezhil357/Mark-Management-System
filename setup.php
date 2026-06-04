<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$password = "";

// Create connection WITHOUT selecting database
$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }
    .container {
        background: white;
        border-radius: 12px;
        padding: 40px;
        max-width: 500px;
        margin: 0 auto;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    h1 { color: #2563eb; margin-top: 0; }
    h2 { color: #333; font-size: 1.2rem; margin-top: 20px; }
    .status { 
        padding: 15px; 
        margin: 10px 0; 
        border-radius: 8px;
        font-weight: 600;
    }
    .success { background: #dcfce7; color: #166534; border-left: 4px solid #10b981; }
    .error { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
    .info { background: #dbeafe; color: #1e40af; border-left: 4px solid #2563eb; }
    .button-group { margin-top: 30px; }
    a, button {
        display: inline-block;
        padding: 12px 24px;
        margin: 10px 10px 10px 0;
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        color: white;
        text-decoration: none;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    a:hover, button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    code {
        background: #f1f5f9;
        padding: 3px 8px;
        border-radius: 4px;
        font-family: 'Courier New', monospace;
    }
    .credentials {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
        padding: 15px;
        border-radius: 8px;
        margin: 20px 0;
    }
</style>";

echo "<div class='container'>";
echo "<h1>🎓 Student Grading System Setup</h1>";

$setup_complete = false;

// Step 1: Create Database
echo "<h2>Step 1: Creating Database...</h2>";

if($conn->query("CREATE DATABASE IF NOT EXISTS student_grading") === TRUE) {
    echo "<div class='status success'>✓ Database created/exists successfully</div>";
} else {
    echo "<div class='status error'>✗ Error creating database: " . $conn->error . "</div>";
}

// Select the database
if($conn->select_db("student_grading") === TRUE) {
    echo "<div class='status success'>✓ Database selected successfully</div>";
} else {
    echo "<div class='status error'>✗ Error selecting database: " . $conn->error . "</div>";
    echo "</div></body></html>";
    exit();
}

// Step 2: Create Users Table
echo "<h2>Step 2: Creating Tables...</h2>";

$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if($conn->query($sql_users) === TRUE) {
    echo "<div class='status success'>✓ Users table created/exists</div>";
} else {
    echo "<div class='status error'>✗ Error in users table: " . $conn->error . "</div>";
}

// Step 3: Create Students Table
$sql_students = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(50) NOT NULL,
    student_password VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if($conn->query($sql_students) === TRUE) {
    echo "<div class='status success'>✓ Students table created/exists</div>";
    
    // Add student_password column if it doesn't exist
    $check_column = $conn->query("SHOW COLUMNS FROM students LIKE 'student_password'");
    if($check_column->num_rows == 0) {
        $conn->query("ALTER TABLE students ADD COLUMN student_password VARCHAR(255)");
        echo "<div class='status success'>✓ Added student_password column</div>";
    }
} else {
    echo "<div class='status error'>✗ Error in students table: " . $conn->error . "</div>";
}

// Step 4: Create Marks Table
$sql_marks = "CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(50) NOT NULL,
    assignment_marks INT,
    internal_marks INT,
    final_exam_marks INT,
    total_marks INT,
    grade VARCHAR(5),
    FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if($conn->query($sql_marks) === TRUE) {
    echo "<div class='status success'>✓ Marks table created/exists</div>";
} else {
    echo "<div class='status error'>✗ Error in marks table: " . $conn->error . "</div>";
}

// Step 5: Insert Test Users
echo "<h2>Step 3: Adding Test User...</h2>";

$admin_username = "admin";
$admin_password = md5("admin123");

$check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$check_stmt->bind_param("s", $admin_username);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if($check_result->num_rows == 0) {
    $insert_stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $insert_stmt->bind_param("ss", $admin_username, $admin_password);
    
    if($insert_stmt->execute()) {
        echo "<div class='status success'>✓ Admin user created successfully</div>";
    } else {
        echo "<div class='status error'>✗ Error creating admin user: " . $conn->error . "</div>";
    }
    $insert_stmt->close();
} else {
    echo "<div class='status info'>ℹ Admin user already exists</div>";
}

$check_stmt->close();

// Step 6: Insert Test Students
echo "<h2>Step 4: Adding Test Students...</h2>";

$test_students = array(
    array('roll_no' => '001', 'name' => 'Ariyan Kumar', 'class' => '10A', 'password' => 'password123'),
    array('roll_no' => '002', 'name' => 'Priya Sharma', 'class' => '10A', 'password' => 'password123'),
    array('roll_no' => '003', 'name' => 'Rahul Patel', 'class' => '10B', 'password' => 'password123'),
    array('roll_no' => '004', 'name' => 'Neha Singh', 'class' => '10B', 'password' => 'password123'),
);

$student_count_before = 0;
$result = $conn->query("SELECT COUNT(*) as count FROM students");
if($result) {
    $row = $result->fetch_assoc();
    $student_count_before = $row['count'];
}

$students_added = 0;
foreach($test_students as $student) {
    $check_stmt = $conn->prepare("SELECT id FROM students WHERE roll_no = ?");
    $check_stmt->bind_param("s", $student['roll_no']);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if($check_result->num_rows == 0) {
        $hashed_pass = md5($student['password']);
        $insert_stmt = $conn->prepare("INSERT INTO students (roll_no, name, class, student_password) VALUES (?, ?, ?, ?)");
        $insert_stmt->bind_param("ssss", $student['roll_no'], $student['name'], $student['class'], $hashed_pass);
        
        if($insert_stmt->execute()) {
            $students_added++;
        }
        $insert_stmt->close();
    }
    $check_stmt->close();
}

if($students_added > 0) {
    echo "<div class='status success'>✓ " . $students_added . " student(s) added successfully</div>";
}
$result = $conn->query("SELECT COUNT(*) as count FROM students");
$student_count_after = $result->fetch_assoc()['count'];
echo "<div class='status info'>ℹ Total students in system: " . $student_count_after . "</div>";

// Display credentials
echo "<div class='credentials'>";
echo "<strong>📝 Test Login Credentials:</strong><br><br>";
echo "<h6 style='margin-top: 15px; color: #0f172a;'><i class='fas fa-user-tie'></i> Admin Login:</h6>";
echo "Username: <code>admin</code><br>";
echo "Password: <code>admin123</code><br><br>";
echo "<h6 style='color: #0f172a;'><i class='fas fa-user-graduate'></i> Student Login (Sample):</h6>";
echo "Roll No: <code>001</code> | Password: <code>password123</code><br>";
echo "Roll No: <code>002</code> | Password: <code>password123</code><br>";
echo "Roll No: <code>003</code> | Password: <code>password123</code><br>";
echo "Roll No: <code>004</code> | Password: <code>password123</code><br>";
echo "</div>";

// Step 7: Verification
echo "<h2>Step 5: Verification...</h2>";

$verify_users = $conn->query("SELECT COUNT(*) as count FROM users");
$users_count = $verify_users->fetch_assoc()['count'];

$verify_students = $conn->query("SELECT COUNT(*) as count FROM students");
$students_total = $verify_students->fetch_assoc()['count'];

if($users_count > 0 && $students_total > 0) {
    echo "<div class='status success'>✓ Setup completed successfully!</div>";
    echo "<div class='status info'>✓ Admin users: " . $users_count . " | Students: " . $students_total . "</div>";
    $setup_complete = true;
} else {
    echo "<div class='status error'>✗ Setup incomplete. Missing users or students.</div>";
}

echo "<div class='button-group'>";
if($setup_complete) {
    echo "<a href='index.php'>🏠 Go to Home</a>";
    echo "<a href='login.php'>🔐 Admin Login</a>";
    echo "<a href='student_login.php'>👨‍🎓 Student Login</a>";
} else {
    echo "<button onclick='location.reload()'>🔄 Retry Setup</button>";
}
echo "</div>";

echo "</div>";

$conn->close();
?>
