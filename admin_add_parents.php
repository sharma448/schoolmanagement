<?php
require 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { 
    header("Location: login.php"); 
    exit; 
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    // Auto-generate a username based on email
    $username = explode('@', $email)[0] . rand(10, 99);
    $temp_pass = "Parent123"; 

    if (!empty($name) && !empty($email)) {
        try {
            $pdo->beginTransaction();

            // 1. Create Login Account
            $stmtUser = $pdo->prepare("INSERT INTO Users (username, password_hash, role) VALUES (?, ?, 'Parent')");
            $stmtUser->execute([$username, $temp_pass]);
            $user_id = $pdo->lastInsertId();

            // 2. Create Parent Profile
            $stmtParent = $pdo->prepare("INSERT INTO Parents (user_id, name, email, phone) VALUES (?, ?, ?, ?)");
            $stmtParent->execute([$user_id, $name, $email, $phone]);

            $pdo->commit();
            $message = "<div class='alert success'>Account Created! <br>User: <strong>$username</strong> | Pass: <strong>$temp_pass</strong></div>";
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "<div class='alert error'>Error: Email might already exist.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Parent | Admin</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #475569; }
        input { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

<div class="form-card">
    <h2 style="margin-top:0;">New Parent Account</h2>
    <?= $message ?>
    <form method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" required placeholder="e.g. Robert Wilson">
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="wilson@example.com">
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" required placeholder="07123 456789">
        </div>
        <button type="submit" class="btn-submit">Create Portal Access</button>
    </form>
    <a href="admin_manage_parents.php" style="display:block; text-align:center; margin-top:15px; color:#64748b; text-decoration:none; font-size:14px;">← Back to List</a>
</div>

</body>
</html>