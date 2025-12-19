<?php
// =============================================
// 1. DATABASE CONNECTION (PHP)
// =============================================
$host = 'localhost';
$db   = 'schoolmanagement'; // Ensure this matches your DB name exactly
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch all 7 classes and join with Teacher names and emails
    $query = "SELECT c.class_id, c.class_name, t.name as teacher_name, t.email as teacher_email 
              FROM Classes c 
              LEFT JOIN Teachers t ON c.teacher_id = t.teacher_id
              ORDER BY c.class_id ASC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Management | Admin</title>
    
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            background-color: #f4f7f6;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        /* Top bar for the Sign Out link */
        .top-nav {
            width: 100%;
            display: flex;
            justify-content: flex-end;
            padding: 20px 40px;
            box-sizing: border-box;
        }

        .signout-link {
            color: #d9534f; /* Red color for warning/logout */
            text-decoration: none;
            font-weight: 600;
            padding: 8px 18px;
            border: 2px solid #d9534f;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .signout-link:hover {
            background-color: #d9534f;
            color: white;
        }

        /* Main Container matching your preferred style */
        .container {
            width: 95%;
            max-width: 1100px;
            background: #ffffff;
            padding: 40px;
            margin-bottom: 50px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        h1 {
            font-size: 28px;
            color: #1a2235; /* Dark navy */
            margin-top: 0;
            margin-bottom: 10px;
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 35px;
        }

        /* Table Design */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th {
            text-align: left;
            padding: 18px;
            background-color: #fafafa;
            color: #888;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #f0f0f0;
        }

        td {
            padding: 20px 18px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 15px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #fcfcfc;
        }

        .class-name {
            font-weight: 700;
            color: #333;
        }

        .teacher-assigned {
            color: #1a2235;
            font-weight: 500;
        }

        .unassigned {
            color: #d9534f;
            font-style: italic;
        }

        .email-cell {
            color: #777;
        }

        .id-badge {
            background: #eef2f7;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 13px;
            color: #555;
        }
    </style>
</head>
<body>

    <div class="top-nav">
        <a href="logout.php" class="signout-link">Sign Out</a>
    </div>

    <div class="container">
        <h1>Class Management</h1>
        <p class="subtitle">Detailed list of year groups and their assigned teaching staff.</p>

        <table>
            <thead>
                <tr>
                    <th>Class ID</th>
                    <th>Class Name</th>
                    <th>Assigned Teacher</th>
                    <th>Teacher Email</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($classes) > 0): ?>
                    <?php foreach ($classes as $class): ?>
                    <tr>
                        <td><span class="id-badge">#<?= $class['class_id'] ?></span></td>
                        <td class="class-name"><?= htmlspecialchars($class['class_name']) ?></td>
                        <td class="teacher-assigned">
                            <?= $class['teacher_name'] ? htmlspecialchars($class['teacher_name']) : '<span class="unassigned">No Teacher Linked</span>' ?>
                        </td>
                        <td class="email-cell">
                            <?= $class['teacher_email'] ? htmlspecialchars($class['teacher_email']) : '-' ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding: 30px; color: #999;">
                            No class data found in the system.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>