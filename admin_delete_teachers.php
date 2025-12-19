<?php
require 'config.php';

if (isset($_GET['id'])) {
    $teacher_id = $_GET['id'];

    // 1. Find the user_id associated with this teacher first
    $stmt = $pdo->prepare("SELECT user_id FROM Teachers WHERE teacher_id = ?");
    $stmt->execute([$teacher_id]);
    $teacher = $stmt->fetch();

    if ($teacher) {
        // 2. Delete the Teacher record 
        // (The SQL 'ON DELETE SET NULL' we added above handles the Class table)
        $deleteTeacher = $pdo->prepare("DELETE FROM Teachers WHERE teacher_id = ?");
        $deleteTeacher->execute([$teacher_id]);

        // 3. Delete the User account so they can't log in anymore
        if ($teacher['user_id']) {
            $deleteUser = $pdo->prepare("DELETE FROM Users WHERE user_id = ?");
            $deleteUser->execute([$teacher['user_id']]);
        }
        
        header("Location: teacher_list.php?msg=TeacherRemoved");
    }
}
?>