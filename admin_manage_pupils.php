<?php
require 'config.php';

// Security Check: Only Admins can see this
if ($_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

// Handle Search
$search = $_GET['search'] ?? '';

// SQL with JOINs to show Class and Teacher names (High-level SQL)
$sql = "SELECT p.pupil_id, p.name, p.medical_info, c.class_name, t.name as teacher_name 
        FROM Pupils p 
        LEFT JOIN Classes c ON p.class_id = c.class_id
        LEFT JOIN Teachers t ON c.teacher_id = t.teacher_id
        WHERE p.name LIKE :search OR c.class_name LIKE :search
        ORDER BY p.pupil_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['search' => "%$search%"]);
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Pupils | Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #34495e; color: white; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 13px; color: white; }
        .btn-edit { background: #f39c12; }
        .btn-delete { background: #e74c3c; }
        .btn-add { background: #27ae60; padding: 10px 20px; }
        .search-input { padding: 10px; width: 300px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <h1>Pupil Management</h1>
        <a href="admin_add_pupil.php" class="btn btn-add">+ Add New Student</a>
    </div>

    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="search" class="search-input" placeholder="Search by name or year group..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" style="padding: 10px; cursor:pointer;">Search</button>
        <a href="admin_home.php" style="margin-left: 15px; color: #7f8c8d;">Back to Home</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Year Group</th>
                <th>Teacher</th>
                <th>Medical Info</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $s): ?>
            <tr>
                <td>#<?= $s['pupil_id'] ?></td>
                <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                <td><?= htmlspecialchars($s['class_name'] ?? 'Unassigned') ?></td>
                <td><?= htmlspecialchars($s['teacher_name'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($s['medical_info'] ?: 'None') ?></td>
                <td>
                    <a href="admin_edit_pupil.php?id=<?= $s['pupil_id'] ?>" class="btn btn-edit">Edit</a>
                    <a href="admin_delete_action.php?id=<?= $s['pupil_id'] ?>" 
                       class="btn btn-delete" 
                       onclick="return confirm('Permanently delete this student?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>