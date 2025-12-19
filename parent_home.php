<?php
require 'config.php';

// Security: Role-based access control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Parent') { 
    header("Location: login.php"); 
    exit; 
}

// Fetch children linked to this parent account
$stmt = $pdo->prepare("SELECT p.*, c.class_name 
                       FROM Pupils p 
                       JOIN Pupil_Parents pp ON p.pupil_id = pp.pupil_id 
                       JOIN Parents par ON pp.parent_id = par.parent_id 
                       LEFT JOIN Classes c ON p.class_id = c.class_id
                       WHERE par.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$children = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Portal | St. Peter's</title>
    <style>
        /* Professional CSS Framework */
        :root {
            --primary: #2563eb;
            --bg: #f8fafc;
            --text: #1e293b;
            --danger: #ef4444;
            --card-bg: #ffffff;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: var(--bg); 
            color: var(--text);
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: var(--card-bg);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .welcome-section {
            margin-bottom: 2rem;
        }

        .child-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            border-left: 5px solid var(--primary);
        }

        .child-card:hover {
            transform: translateY(-4px);
        }

        .child-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #edf2f7;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }

        .child-name {
            font-size: 1.25rem;
            font-weight: bold;
            color: var(--primary);
        }

        .badge {
            background: #dbeafe;
            color: var(--primary);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .info-row {
            margin: 0.5rem 0;
            display: flex;
        }

        .label {
            font-weight: 600;
            width: 120px;
            color: #64748b;
        }

        .medical-alert {
            margin-top: 1rem;
            padding: 0.75rem;
            background-color: #fef2f2;
            border-radius: 6px;
            color: var(--danger);
            font-size: 0.9rem;
        }

        .logout-btn {
            color: var(--danger);
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border: 1px solid var(--danger);
            border-radius: 6px;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: var(--danger);
            color: white;
        }

        .no-data {
            text-align: center;
            padding: 3rem;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div style="font-weight: bold; font-size: 1.2rem; color: var(--primary);">St.alphonsus School</div>
    <a href="logout.php" class="logout-btn">Logout</a>
</nav>

<div class="container">
    <div class="welcome-section">
        <h1>Parent Portal</h1>
        <p>Accessing records for your registered children.</p>
    </div>

    <?php if (count($children) > 0): ?>
        <?php foreach ($children as $child): ?>
            <div class="child-card">
                <div class="child-header">
                    <span class="child-name"><?= htmlspecialchars($child['name']) ?></span>
                    <span class="badge">Student ID: #<?= $child['pupil_id'] ?></span>
                </div>

                <div class="info-row">
                    <span class="label">Year Group:</span>
                    <span><?= htmlspecialchars($child['class_name'] ?? 'Not Assigned') ?></span>
                </div>

                <div class="info-row">
                    <span class="label">Address:</span>
                    <span><?= htmlspecialchars($child['address']) ?></span>
                </div>

                <?php if (!empty($child['medical_info'])): ?>
                    <div class="medical-alert">
                        <strong>⚠️ Medical Note:</strong> <?= htmlspecialchars($child['medical_info']) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-data">
            <p>No student records found linked to your account.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>