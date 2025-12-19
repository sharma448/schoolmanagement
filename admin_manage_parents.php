<?php
require 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { 
    header("Location: login.php"); 
    exit; 
}

$search = $_GET['search'] ?? '';

$sql = "SELECT p.*, 
        (SELECT COUNT(*) FROM Pupil_Parents pp WHERE pp.parent_id = p.parent_id) as child_count 
        FROM Parents p
        WHERE p.name LIKE :search OR p.email LIKE :search";

$stmt = $pdo->prepare($sql);
$stmt->execute(['search' => "%$search%"]);
$parents = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Parents | Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f1f5f9; padding: 20px; margin:0; display: flex; }
        /* Reuse your Sidebar CSS here for consistency */
        .sidebar { width: 250px; background: #1e293b; height: 100vh; color: white; position: fixed; padding: 2rem 1.5rem; box-sizing: border-box; }
        .main-content { margin-left: 250px; padding: 3rem; width: 100%; }
        
        .container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: #64748b; padding: 12px; text-align: left; border-bottom: 2px solid #edf2f7; font-size: 0.85rem; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #edf2f7; }
        
        .btn { padding: 8px 16px; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 600; color: white; }
        .btn-add { background: #3b82f6; }
        .btn-edit { background: #f59e0b; margin-right: 5px; }
        .btn-delete { background: #ef4444; }
        .count-badge { background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 style="color:#3b82f6"> Admin</h2>
    <nav>
        <a href="admin_home.php" style="color:#cbd5e1; text-decoration:none; display:block; padding:10px 0;">Dashboard</a>
        <a href="admin_manage_parents.php" style="color:white; text-decoration:none; display:block; padding:10px 0; font-weight:bold;">Parents</a>
    </nav>
</div>

<div class="main-content">
    <div class="container">
        <div class="header-flex">
            <h1>Parent Directory</h1>
            <a href="admin_add_parents.php" class="btn btn-add">+ Add New Parent</a>
        </div>

        <form method="GET" style="margin-bottom: 25px;">
            <input type="text" name="search" placeholder="Search by name or email..." value="<?= htmlspecialchars($search) ?>" 
                   style="padding:10px; width:300px; border:1px solid #e2e8f0; border-radius:6px;">
            <button type="submit" style="padding:10px 20px; cursor:pointer; background:#1e293b; color:white; border:none; border-radius:6px;">Filter</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact Info</th>
                    <th>Students</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($parents as $p): ?>
                <tr>
                    <td>#<?= $p['parent_id'] ?></td>
                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                    <td>
                        <div style="font-size: 0.9rem;"><?= htmlspecialchars($p['email']) ?></div>
                        <div style="font-size: 0.8rem; color: #64748b;"><?= htmlspecialchars($p['phone']) ?></div>
                    </td>
                    <td><span class="count-badge"><?= $p['child_count'] ?> Children</span></td>
                    <td>
                        <a href="admin_edit_parent.php?id=<?= $p['parent_id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="admin_delete_parent.php?id=<?= $p['parent_id'] ?>" class="btn btn-delete" 
                           onclick="return confirm('Remove parent portal access?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>