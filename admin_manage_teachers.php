<?php
require 'config.php';

// Security Check: Only Admins
if ($_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

// Handle Search for Teachers
$search = $_GET['search'] ?? '';
$sql = "SELECT t.*, c.class_name 
        FROM Teachers t 
        LEFT JOIN Classes c ON t.teacher_id = c.teacher_id
        WHERE t.name LIKE :search OR c.class_name LIKE :search";

$stmt = $pdo->prepare($sql);
$stmt->execute(['search' => "%$search%"]);
$teachers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Teachers | Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #2c3e50; color: white; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 4px; color: white; font-size: 13px; }
        .btn-edit { background: #f39c12; }
        .btn-delete { background: #e74c3c; }
        .btn-add { background: #34a853; }
        .status-check { color: #27ae60; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-flex">
        <h1>Teacher Management</h1>
        <a href="admin_add_teacher.php" class="btn btn-add">+ Add New Teacher</a>
    </div>

    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="search" placeholder="Search by name or class..." value="<?= htmlspecialchars($search) ?>" style="padding:10px; width:250px;">
        <button type="submit" style="padding:10px;">Filter</button>
        <a href="admin_home.php" style="margin-left:10px; color:#666;">Back to Hub</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Assigned Class</th>
                <th>Salary</th>
                <th>DBS Check</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($teachers as $t): ?>
            <tr>
                <td>#<?= $t['teacher_id'] ?></td>
                <td><strong><?= htmlspecialchars($t['name']) ?></strong></td>
                <td><?= htmlspecialchars($t['class_name'] ?? 'Unassigned') ?></td>
                <td>£<?= number_format($t['annual_salary'], 2) ?></td>
                <td><span class="status-check"><?= $t['background_check'] ? '✅ Clear' : '❌ Pending' ?></span></td>
                <td>
                    <a href="admin_edit_teacher.php?id=<?= $t['teacher_id'] ?>" class="btn btn-edit">Edit</a>
                    <a href="admin_delete_teacher.php?id=<?= $t['teacher_id'] ?>" 
                       class="btn btn-delete" 
                       onclick="return confirm('Remove teacher and unassign their class?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>