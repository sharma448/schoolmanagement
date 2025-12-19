<?php
// Connect to the database using the settings in config.php
require 'config.php';

// Check if the user has clicked the "Login" button
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Take the username typed in the form and save it to a variable
    $username = $_POST['username'];
    
    // Take the password typed in the form and save it to a variable
    $password = $_POST['password'];

    // Prepare a safe SQL command to look for this user in the Users table
    $stmt = $pdo->prepare("SELECT * FROM Users WHERE username = :user");
    
    // Run the SQL command using the username provided
    $stmt->execute(['user' => $username]);
    
    // Get the user's data from the database and store it in $user
    $user = $stmt->fetch();

    // Check if the user exists and if their typed password matches the database
    if ($user && $password == $user['password_hash']) {
        
        // Save the unique User ID into the session memory
        $_SESSION['user_id'] = $user['user_id'];
        
        // Save the user's Role (Admin, Teacher, or Parent) into the session
        $_SESSION['role'] = $user['role'];
        
        // Start checking the role to decide where to send the user
        // If the user is an Admin, send them to the Class Management dashboard
        if ($user['role'] == 'Admin') header("Location: admin_classes.php");
        
        // If the user is a Teacher, send them to the teacher's home page
        elseif ($user['role'] == 'Teacher') header("Location: teacher_home.php");
        
        // For any other role (like Parent), send them to the parent home page
        else header("Location: parent_home.php");
        
        // Stop the script from running any further after redirecting
        exit;
        
    // If the username or password was wrong, do this instead
    } else {
        
        // Create an error message to show to the user
        $error = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>St Alphonsus | Login</title>
    
    <style>
        /* Style the entire page background and center everything */
        body { font-family: sans-serif; background: #2c3e50; display: flex; justify-content: center; align-items: center; height: 100vh; }
        
        /* Style the white login box with rounded corners */
        .box { background: white; padding: 40px; border-radius: 10px; width: 300px; text-align: center; }
        
        /* Style the input fields to take full width and add spacing */
        input { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        
        /* Style the blue login button */
        button { width: 100%; padding: 10px; background: #3498db; color: white; border: none; cursor: pointer; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="box">
        
        <h2>School Portal</h2>
        
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        
        <form method="POST">
            
            <input type="text" name="username" placeholder="Username" required>
            
            <input type="password" name="password" placeholder="Password" required>
            
            <button type="submit">Login</button>
            
        </form>
    </div>
</body>
</html>