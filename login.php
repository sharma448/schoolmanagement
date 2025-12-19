<?php
/**
 * STEP 1: Connect to the database.
 * I DO NOT use session_start() here because your 'config.php' 
 * already starts it on line 17.
 */
require 'config.php';

// STEP 2: Process the login when the user clicks the button
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get the login details from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // STEP 3: Search for the user in the database
    // We use the 'users' table name from your database schema
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :user");
    $stmt->execute(['user' => $username]);
    $user = $stmt->fetch();

    // STEP 4: Check if the user exists and the password is correct
    if ($user && $password == $user['password_hash']) {
        
        // Save user info into the active session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        
        // STEP 5: Redirect based on the 'role' column (Admin, Teacher, or Parent)
        if ($user['role'] == 'Admin') {
            // Sends Admins to the Class Management page
            header("Location: admin_home.php"); 
        } elseif ($user['role'] == 'Teacher') {
            header("Location: teacher_home.php");
        } else {
            header("Location: parent_home.php");
        }
        exit;
        
    } else {
        // If login fails, set an error message to show in the box
        $error = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>St Alphonsus | Login</title>
    <style>
        /* This CSS fixes the layout issues seen in your screenshot */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #2c3e50; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        
        .box { 
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            width: 350px; 
            text-align: center; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.4); 
        }

        h2 { margin-bottom: 25px; color: #333; }
        
        input { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            border: 1px solid #ddd; 
            border-radius: 6px; 
            box-sizing: border-box; 
            background: #f8f9fa;
        }
        
        button { 
            width: 100%; 
            padding: 12px; 
            background: #3498db; 
            color: white; 
            border: none; 
            cursor: pointer; 
            border-radius: 6px; 
            font-weight: bold; 
            margin-top: 10px;
        }

        button:hover { background: #2980b9; }
        
        .error-msg { color: #e74c3c; margin-bottom: 15px; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="box">
        <h2>School Portal</h2>
        
        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login.php">
            <input type="text" name="username" placeholder="Username" required autocomplete="off">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>

</body>
</html>
