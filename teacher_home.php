<?php
session_start();

// =============================================
// 1. DATABASE CONNECTION & SESSION CHECK
// =============================================
$host = 'localhost';
$db   = 'schoolmanagement'; 
$user = 'root';
$pass = ''; 

// Redirect to login if not logged in as a teacher
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit();
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // =============================================
    // 2. FETCH TEACHER SCHEDULE (JOINED WITH CLASSES)
    // =============================================
    // This query pulls the day, subject, time, AND the class name
    $sql = "SELECT t.day_of_week, t.subject_name, t.start_time, c.class_name 
            FROM Timetable t
            JOIN Classes c ON t.class_id = c.class_id
            WHERE t.teacher_id = ? 
            ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), t.start_time";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['teacher_id']]);
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Portal | My Schedule</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #f4f7f6;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        /* Navigation bar with Sign Out */
        .header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background-color: #1a2235;
            color: white;
            box-sizing: border-box;
        }

        .header h2 { margin: 0; font-size: 1.2rem; }

        .signout-btn {
            color: #ff7675;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid #ff7675;
            padding: 8px 15px;
            border-radius: 4px;
            transition: 0.3s;
        }

        .signout-btn:hover {
            background-color: #ff7675;
            color: white;
        }

        /* Main Schedule Container */
        .container {
            width: 90%;
            max-width: 1000px;
            background: white;
            margin-top: 40px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        h1 { color: #333; margin-bottom: 25px; text-align: center; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            text-align: left;
            padding: 15px;
            background-color: #f8f9fa;
            color: #777;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;