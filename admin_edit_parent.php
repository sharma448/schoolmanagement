<?php
require 'config.php';

// Security: Only Admins
if ($_SESSION['role'] !== 'Admin') { header("Location: login.php"); exit; }

$id = $_GET['id'] ?? null;
$message = "";

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE Parents SET name = ?, email = ?, phone = ? WHERE parent_id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $email, $phone, $id])) {
        header("Location: admin_manage_parents.php?msg=Parent Updated");
        exit;
    } else {
        $message = "Error updating record.";
    }
}

// Fetch current data
$stmt = $pdo->prepare("SELECT * FROM Parents WHERE parent_id = ?");
$stmt->execute([$id]);
$parent = $stmt->fetch();

if (!$parent) { die("Parent not found."); }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Parent | Admin</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 40px; }
        .form-card { max-width: 450px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        .btn-save { width: 100%; padding: 12px; background: #3498db; color: white; border: none; cursor: pointer; border-radius: 5px; font-weight: bold; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>Edit Parent Details</h2>
        <?php if($message) echo "<p style='color:red'>$message</p>"; ?>
        
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($parent['name']) ?>" required>
            
            <label>Email Address</label>
            <input type="email" name="email" value="<?= htmlspecialchars($parent['email']) ?>" required>
            
            <label>Phone Number</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($parent['phone']) ?>" required>
            
            <button type="submit" class="btn-save">Update Parent Account</button>
            <a href="admin_manage_parents.php" class="btn-cancel">Cancel</a>
        </form>
    </div>
</body>
</html>