<?php
require 'config.php';

// Security: Role-based access control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { 
    header("Location: login.php"); 
    exit; 
}

$message = "";

// 1. Fetch classes for the dropdown menu
$classStmt = $pdo->query("SELECT class_id, class_name FROM Classes ORDER BY class_name");
$classes = $classStmt->fetchAll();

// 2. Handle the Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $medical = trim($_POST['medical_info']);
    $class_id = $_POST['class_id'];

    if (!empty($name) && !empty($address)) {
        try {
            $sql = "INSERT INTO Pupils (name, address, medical_info, class_id) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $address, $medical, $class_id]);
            
            $message = "<div class='alert success'>Student successfully added to the database.</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert error'>Database Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert error'>Please fill in all required fields (Name and Address).</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Pupil | Admin</title>
    <style>
        :root {
            --sidebar-bg: #1e293b;
            --primary: #3b82f6;
            --bg: #f1f5f9;
            --white: #ffffff;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            margin: 0; 
            display: flex; 
            background: var(--bg);
        }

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
            max-width: 600px;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: #475569; }
        
        input, select, textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        textarea { height: 100px; resize: vertical; }

        .btn-submit {
            background: var(--primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background 0.2s;
        }

        .btn-submit:hover { background: #2563eb; }

        .alert { padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; font-weight: 500; }
        .success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>St. Peter's Admin</h2>
    <nav>
        <a href="admin_home.php">Dashboard</a>
        <a href="admin_manage_pupils.php" style="background: #334155; color: white;">Pupils</a>
        <a href="admin_manage_teachers.php">Teachers</a>
        <a href="admin_manage_parents.php">Parents</a>
    </nav>
</div>

<div class="main-content">
    <h1>Register New Pupil</h1>
    <p>Complete the form below to add a new student to the school records.</p>

    <div class="form-card">
        <?= $message ?>

        <form method="POST">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" placeholder="e.g. John Smith" required>
            </div>

            <div class="form-group">
                <label for="class_id">Assigned Class</label>
                <select id="class_id" name="class_id">
                    <option value="">-- Select a Class --</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= $class['class_id'] ?>"><?= htmlspecialchars($class['class_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="address">Home Address *</label>
                <input type="text" id="address" name="address" placeholder="e.g. 123 School Lane, Manchester" required>
            </div>

            <div class="form-group">
                <label for="medical_info">Medical Information & Allergies</label>
                <textarea id="medical_info" name="medical_info" placeholder="Enter any medical conditions or 'None'"></textarea>
            </div>

            <button type="submit" class="btn-submit">Save Student Record</button>
        </form>
        
        <a href="admin_manage_pupils.php" style="display: block; text-align: center; margin-top: 1.5rem; color: #64748b; text-decoration: none;">← Back to Pupil List</a>
    </div>
</div>

</body>
</html>