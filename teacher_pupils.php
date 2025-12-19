<?php
require 'config.php';

// 1. Security Check: Only Teachers allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Teacher') {
    header("Location: login.php");
    exit;
}

// 2. Identify which class belongs to this teacher
//  I use a JOIN to ensure we only get a class if the teacher exists
$stmt = $pdo->prepare("SELECT c.class_id, c.class_name FROM Classes c 
                       JOIN Teachers t ON c.teacher_id = t.teacher_id 
                       WHERE t.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$classData = $stmt->fetch();

// 3. Robustness Fix: Handle cases where $classData is false (boolean)
if (!$classData) {
    // This prevents the "Trying to access array offset on value of type bool" error
    $error_title = "Assignment Pending";
    $error_msg = "Your teacher profile is active, but you have not been assigned to a specific class yet. Please contact the School Admin.";
    $my_students = []; // Initialize as empty array so count() doesn't fail
} else {
    // 4. Fetch the students for this specific class
    $stmt = $pdo->prepare("SELECT * FROM Pupils WHERE class_id = ? ORDER BY name ASC");
    $stmt->execute([$classData['class_id']]);
    $my_students = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Portal | My Students</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .nav { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .nav a { text-decoration: none; color: #1a73e8; margin-right: 15px; font-weight: bold; }
        .alert { background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; border: 1px solid #ffeeba; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #555; }
        .medical-tag { background: #fff3f3; color: #d93025; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .btn-profile { color: #1a73e8; text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>

<div class="container">
    <div class="nav">
        <a href="teacher_home.php">← Back to Dashboard</a>
        <a href="teacher_timetable.php">My Timetable</a>
        <a href="logout.php" style="float:right; color:#e74c3c;">Logout</a>
    </div>

    <?php if (isset($error_title)): ?>
        <div class="alert">
            <h2><?= $error_title ?></h2>
            <p><?= $error_msg ?></p>
        </div>
    <?php else: ?>
        <h1>Class Roster: <?= htmlspecialchars($classData['class_name']) ?></h1>
        <p>You are managing <strong><?= count($my_students) ?></strong> student records.</p>

        

        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Medical Alerts</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($my_students) > 0): ?>
                    <?php foreach ($my_students as $student): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($student['name']) ?></strong></td>
                        <td>
                            <?php if(!empty($student['medical_info'])): ?>
                                <span class="medical-tag">⚠️ <?= htmlspecialchars($student['medical_info']) ?></span>
                            <?php else: ?>
                                <span style="color: #999;">None</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="pupil_details.php?id=<?= $student['pupil_id'] ?>" class="btn-profile">View Full Profile</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3">No students found for this class.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>