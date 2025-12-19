<?php
require 'config.php';

// Security Check: Ensure the user is logged in
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

// 1. Get the Pupil ID from the URL (e.g., pupil_details.php?id=4)
$pupil_id = $_GET['id'] ?? null;

if (!$pupil_id) {
    die("<div style='padding:20px; color:red;'>Error: No Student ID was provided in the request.</div>");
}

// 2. Advanced SQL Join: Fetch student details, class name, teacher name, and parent contact
$sql = "SELECT p.*, c.class_name, t.name as teacher_name, pa.name as parent_name, pa.phone as parent_phone
        FROM Pupils p
        LEFT JOIN Classes c ON p.class_id = c.class_id
        LEFT JOIN Teachers t ON c.teacher_id = t.teacher_id
        LEFT JOIN Pupil_Parents pp ON p.pupil_id = pp.pupil_id
        LEFT JOIN Parents pa ON pp.parent_id = pa.parent_id
        WHERE p.pupil_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$pupil_id]);
$pupil = $stmt->fetch(); // This returns an array OR false if not found

// 3. Error Handling: Check if $pupil is 'false' (This fixes your Screenshot 13/15 error style)
if (!$pupil) {
    die("<div style='padding:20px; background:#fff3cd; border:1px solid #ffeeba;'>
            <h2>Student Record Not Found</h2>
            <p>The student with ID #" . htmlspecialchars($pupil_id) . " does not exist or has been deleted.</p>
            <a href='javascript:history.back()'>Go Back</a>
         </div>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pupil Profile | <?= htmlspecialchars($pupil['name']) ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 40px; margin: 0; }
        .profile-card { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .profile-header { border-bottom: 3px solid #3498db; margin-bottom: 25px; padding-bottom: 10px; display: flex; justify-content: space-between; align-items: flex-end; }
        .profile-header h1 { margin: 0; color: #2c3e50; }
        .id-badge { background: #3498db; color: white; padding: 5px 12px; border-radius: 20px; font-size: 14px; }
        .info-section { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        .info-box { background: #f8f9fa; padding: 15px; border-radius: 8px; }
        .label { font-size: 12px; font-weight: bold; color: #7f8c8d; text-transform: uppercase; margin-bottom: 5px; display: block; }
        .value { font-size: 16px; color: #2c3e50; font-weight: 500; }
        .medical-warning { background: #fff5f5; border-left: 5px solid #e74c3c; padding: 20px; border-radius: 8px; margin-top: 20px; }
        .medical-warning .label { color: #e74c3c; }
        .btn-back { display: inline-block; margin-top: 30px; text-decoration: none; color: #3498db; font-weight: bold; }
        .btn-back:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="profile-card">
    <div class="profile-header">
        <h1><?= htmlspecialchars($pupil['name']) ?></h1>
        <span class="id-badge">ID: #<?= $pupil['pupil_id'] ?></span>
    </div>

    

    <div class="info-section">
        <div class="info-box">
            <span class="label">Class / Year Group</span>
            <div class="value"><?= htmlspecialchars($pupil['class_name'] ?? 'Not Assigned') ?></div>
        </div>
        <div class="info-box">
            <span class="label">Assigned Teacher</span>
            <div class="value"><?= htmlspecialchars($pupil['teacher_name'] ?? 'N/A') ?></div>
        </div>
        <div class="info-box">
            <span class="label">Parent / Guardian</span>
            <div class="value"><?= htmlspecialchars($pupil['parent_name'] ?? 'No Contact Linked') ?></div>
        </div>
        <div class="info-box">
            <span class="label">Emergency Contact</span>
            <div class="value"><?= htmlspecialchars($pupil['parent_phone'] ?? 'N/A') ?></div>
        </div>
    </div>

    <div class="info-box" style="width: 100%; box-sizing: border-box;">
        <span class="label">Home Address</span>
        <div class="value"><?= htmlspecialchars($pupil['address']) ?></div>
    </div>

    <div class="medical-warning">
        <span class="label">Important Medical Information</span>
        <div class="value"><?= htmlspecialchars($pupil['medical_info'] ?: 'No known medical conditions or allergies recorded.') ?></div>
    </div>

    <a href="javascript:history.back()" class="btn-back">← Return to Previous Page</a>
</div>

</body>
</html>