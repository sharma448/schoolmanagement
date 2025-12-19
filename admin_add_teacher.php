<?php
require 'config.php';

// Security Check: Role-based access control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { 
    header("Location: login.php"); 
    exit; 
}

$message = "";

// Handle the Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $salary = $_POST['annual_salary'];
    $background_check = isset($_POST['background_check']) ? 1 : 0;
    
    // For a real system, we also need to create a User account for the teacher
    $username = strtolower(str_replace(' ', '', $name)) . rand(10, 99);
    $default_password = "Password123"; // In production, this should be hashed

    if (!empty($name) && !empty($salary)) {
        try {
            // Start Transaction to ensure both User and Teacher records are created
            $pdo->beginTransaction();

            // 1. Create User account first
            $stmtUser = $pdo->prepare("INSERT INTO Users (username, password_hash, role) VALUES (?, ?, 'Teacher')");
            $stmtUser->execute([$username, $default_password]);
            $user_id = $pdo->lastInsertId();

            // 2. Create Teacher profile linked to that User
            $stmtTeacher = $pdo->prepare("INSERT INTO Teachers (user_id, name, annual_salary, background_check) VALUES (?, ?, ?, ?)");
            $stmtTeacher->execute([$user_id, $name, $salary, $background_check]);
            
            $pdo->commit();
            $message = "<div class='alert success'>Teacher added! Username: <strong>$username</strong> | Temporary Password: <strong>$default_password</strong></div>";
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "<div class='alert error'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert error'>Please provide both Name and Salary.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Teacher | Admin</title>
    <style>
        :root {
            --sidebar-bg: #1e293b;
            --primary: #3b82f6;
            --bg: #f1f5f9;
            --white: #ffffff;
        }

        body { font-family: 'Inter', sans-serif; margin: 0; display: flex; background: var(--bg); }

        .sidebar {
            width: 250px;
            background: var(--sidebar-bg);
            height: 100vh;
            color: white;
            position: fixed;
            padding: 2rem 1.5rem;
            box-sizing: border-box;
        }

        .sidebar h2 { color: var(--primary); font-size: 1.2rem; margin-bottom: 2rem; }
        .sidebar nav a {
            display: block;
            color: #94a3b8;
            text-decoration: none;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }

        .main-content { margin-left: 250px; padding: 3rem; width: 100%; }

        .form-card {
            background: var(--white);
            max-width: 500px;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: #475569; }
        
        input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .checkbox-group { display: flex; align-items: center; gap: 10px; }
        .checkbox-group input { width: auto; }

        .btn-submit {
            background: var(--primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin-top: 1rem;
        }

        .alert { padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; }
        .success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>St. Peter's Admin</h2>
    <nav>
        <a href="admin_home.php">Dashboard</a>
        <a href="admin_manage_pupils.php">Pupils</a>
        <a href="admin_manage_teachers.php" style="background: #334155; color: white;">Teachers</a>
        <a href="admin_manage_parents.php">Parents</a>
    </nav>
</div>

<div class="main-content">
    <h1>Onboard New Teacher</h1>
    <p>Use this form to create a teacher profile and system login.</p>

    <div class="form-card">
        <?= $message ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="e.g. Sarah Jenkins" required>
            </div>

            <div class="form-group">
                <label>Annual Salary (£)</label>
                <input type="number" name="annual_salary" placeholder="e.g. 32000" required>
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" id="dbs" name="background_check">
                <label for="dbs" style="margin:0;">DBS / Background Check Cleared</label>
            </div>

            <button type="submit" class="btn-submit">Add Teacher & Generate Login</button>
        </form>
        
        <a href="admin_manage_teachers.php" style="display: block; text-align: center; margin-top: 1.5rem; color: #64748b; text-decoration: none;">← Back to Teacher List</a>
    </div>
</div>

</body>
</html>