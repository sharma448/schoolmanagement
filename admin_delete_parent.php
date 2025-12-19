<?php
require 'config.php';

// Security: Admin check
if ($_SESSION['role'] !== 'Admin') { exit("Unauthorized access."); }

if (isset($_GET['id'])) {
    $parent_id = $_GET['id'];

    // 1. Delete links in the junction table first (to maintain Referential Integrity)
    $stmt1 = $pdo->prepare("DELETE FROM Pupil_Parents WHERE parent_id = ?");
    $stmt1->execute([$parent_id]);

    // 2. Delete the parent record
    $stmt2 = $pdo->prepare("DELETE FROM Parents WHERE parent_id = ?");
    $stmt2->execute([$parent_id]);

    header("Location: admin_manage_parents.php?msg=Parent Record Removed");
    exit;
}
?>