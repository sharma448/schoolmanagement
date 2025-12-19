<?php
require 'config.php';
if ($_SESSION['role'] !== 'Admin') { header("Location: login.php"); exit; }

$id = $_GET['id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE Teachers SET name = ?, annual_salary = ?, background_check = ? WHERE teacher_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['salary'], $_POST['dbs'], $id]);
    header("Location: admin_manage_teachers.php?msg=Teacher Updated");
}

$stmt = $pdo->prepare("SELECT * FROM Teachers WHERE teacher_id = ?");
$stmt->execute([$id]);
$teacher = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        input, select, button { padding: 8px; margin-top: 5px; }
        button { background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
    </style>
<head><title>Edit Teacher</title></head>
<body >
    <h2>Edit Teacher Profile</h2>
    <form method="POST" >
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($teacher['name']) ?>" required style="width:100%;"><br><br>
        
        <label>Annual Salary (£):</label><br>
        <input type="number" name="salary" value="<?= $teacher['annual_salary'] ?>" required style="width:100%;"><br><br>
        
        <label>DBS Background Check:</label><br>
        <select name="dbs" style="width:100%;">
            <option value="1" <?= $teacher['background_check'] ? 'selected' : '' ?>>Cleared</option>
            <option value="0" <?= !$teacher['background_check'] ? 'selected' : '' ?>>Pending/Failed</option>
        </select><br><br>
        
        <button type="submit" >Update Staff Record</button>
    </form>
</body>
</html>