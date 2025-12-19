<?php
require 'config.php';

// Security: Admin check
if ($_SESSION['role'] !== 'Admin') { exit("Unauthorized"); }

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM Pupils WHERE pupil_id = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: admin_manage_pupils.php?msg=Deleted");
exit;
?>