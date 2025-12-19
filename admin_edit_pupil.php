<?php
// 1. DATABASE CONNECTION & SESSION MANAGEMENT
require 'config.php';

// This fix prevents the "Notice: session_start(): Ignoring..." error seen in your screenshot
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. SECURITY: Only Admin Omar can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { 
    header("Location: login.php"); 
    exit; 
}

// 3. GET STUDENT ID
$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    die("Error: Student ID is missing from the URL.");
}

// 4. HANDLE FORM SUBMISSION (UPDATE)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE Pupils SET name = ?, medical_info = ? WHERE pupil_id = ?");
    $stmt->execute([$_POST['name'], $_POST['medical'], $id]);
    
    // Redirect back to the list with a success message
    header("Location: admin_manage_pupils.php?msg=Updated");
    exit;
}

// 5. FETCH EXISTING STUDENT DATA
$stmt = $pdo->prepare("SELECT * FROM Pupils WHERE pupil_id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    die("Error: Student record not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student | Admin Portal</title>
    <style>
        /* CSS to match your perfect card style from Screenshot (67) */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f0f4f8; /* Matches the light grey in your screenshots */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center; /* Centers the card horizontally */
            align-items: center;     /* Centers the card vertically */
            min-height: 100vh;       /* Uses full screen height */
        }

        .container {
            background: #ffffff;
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 15px; /* Rounded corners matching your screenshots */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05); /* Soft shadow from Screenshot (61) */
            text-align: left;
        }

        h2 {
            color: #111;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 30px;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        input[type="text"], 
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e6ed;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
            transition: border-color 0.3s ease;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #4285f4; /* Blue focus color */
        }

        textarea {
            height: 120px;
            resize: none; /* Prevents user from breaking layout */
        }

        .btn-submit {
            width: 100%;
            background-color: #4285f4; /* Same blue as your 'Create Portal Access' button */
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s;
        }

        .btn-submit:hover {
            background-color: #357ae8;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            color: #6c757d;
            font-size: 13px;
        }

        .back-link:hover {
            color: #333;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Edit Student Details</h2>
        
        <form action="" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Medical Information</label>
                <textarea name="medical"><?= htmlspecialchars($p['medical_info']) ?></textarea>
            </div>

            <button type="submit" class="btn-submit">Update Student Profile</button>
        </form>

        <a href="admin_manage_pupils.php" class="back-link">← Back to Student List</a>
    </div>

</body>
</html>