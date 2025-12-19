<?php
// Connect to the database using the settings saved in your config.php file
require 'config.php';

// Check if the user is logged in and if their account type is "Admin"
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { 
    // If they are not an Admin, send them back to the login page immediately
    header("Location: login.php"); 
    // Stop the script from running any further for security
    exit; 
}

// Ask the database to count how many rows are in the Pupils table
$pupilCount = $pdo->query("SELECT count(*) FROM Pupils")->fetchColumn();
// Ask the database to count how many rows are in the Teachers table
$teacherCount = $pdo->query("SELECT count(*) FROM Teachers")->fetchColumn();
// Ask the database to count how many rows are in the Parents table
$parentCount = $pdo->query("SELECT count(*) FROM Parents")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | St. Alphonsus</title>
    <style>
        /* Define a list of colors to use throughout the page to keep it consistent */
        :root {
            --sidebar-width: 260px; 
            --primary: #1e293b;    
            --accent: #3b82f6;     
            --bg: #f1f5f9;         
            --text-dark: #0f172a;  
            --white: #ffffff;      
        }

        /* Style the main body to use nice fonts and fill the whole screen */
        body { 
            font-family: 'Inter', system-ui, sans-serif; 
            margin: 0; 
            display: flex; 
            background: var(--bg);
            color: var(--text-dark);
        }

        /* Style the dark navigation menu that stays on the left side */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--primary);
            height: 100vh; /* Make it as tall as the browser window */
            color: white;
            position: fixed; /* Keep it pinned to the left so it doesn't move */
            padding: 2rem 1rem;
            box-sizing: border-box; /* Ensures padding doesn't make the box too wide */
        }

        /* Style the school name title in the sidebar */
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 2rem; color: var(--accent); }

        /* Style the clickable links inside the sidebar */
        .sidebar nav a {
            display: block;
            color: #cbd5e1;
            text-decoration: none; /* Remove the underline from links */
            padding: 0.8rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.3s; /* Smoothly change color when hovering */
        }

        /* Change the link color when the mouse moves over it */
        .sidebar nav a:hover { background: #334155; color: white; }

        /* Style the large white area where the main content sits */
        .main-content {
            margin-left: var(--sidebar-width); /* Push the content to the right of the sidebar */
            flex-grow: 1; /* Take up all the remaining space on the screen */
            padding: 2.5rem;
        }

        /* Style the top part of the page with the title and welcome message */
        .header {
            display: flex;
            justify-content: space-between; /* Put title on the left and welcome on the right */
            align-items: center;
            margin-bottom: 2rem;
        }

        /* Create a grid that puts the cards side-by-side */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* Responsive columns */
            gap: 1.5rem; /* Space between the cards */
        }

        /* Style the individual white boxes for the statistics */
        .card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); /* Add a soft shadow under the box */
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }

        /* Style the small grey titles inside the boxes */
        .card h3 { margin: 0; color: #64748b; font-size: 0.9rem; text-transform: uppercase; }
        
        /* Style the large numbers that show the database counts */
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin: 0.5rem 0;
            color: var(--primary);
        }

        /* Style the blue buttons inside the boxes */
        .btn {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.6rem 1.2rem;
            background: var(--accent);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        /* Make the button slightly see-through when hovering */
        .btn:hover { opacity: 0.9; }

        /* Style the red Sign Out link at the very bottom of the sidebar */
        .logout-link {
            position: absolute;
            bottom: 2rem;
            color: #fca5a5;
            text-decoration: none;
            font-size: 0.9rem;
        }

        /* Change the color of the Sign Out link when hovering */
        .logout-link:hover { color: #f87171; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>St alphonsus  Admin</h2>
    <nav>
        <a href="admin_home.php">Dashboard</a>
        <a href="admin_manage_pupils.php">Pupils</a>
        <a href="admin_manage_teachers.php">Teachers</a>
        <a href="admin_manage_parents.php">Parents</a>
        <a href="admin_classes.php">Classes</a>
    </nav>
    <a href="logout.php" class="logout-link">Sign Out</a>
</div>

<div class="main-content">
    <div class="header">
        <h1>Administrator Control Center</h1>
        <div style="color: #64748b;">Welcome back, <strong>Admin</strong></div>
    </div>

    <div class="grid">
        <div class="card">
            <h3>Total Pupils</h3>
            <div class="stat-number"><?= $pupilCount ?></div>
            <a href="admin_manage_pupils.php" class="btn">Manage Database</a>
        </div>

        <div class="card">
            <h3>Academic Staff</h3>
            <div class="stat-number"><?= $teacherCount ?></div>
            <a href="admin_manage_teachers.php" class="btn">Staff Records</a>
        </div>

        <div class="card">
            <h3>Registered Parents</h3>
            <div class="stat-number"><?= $parentCount ?></div>
            <a href="admin_manage_parents.php" class="btn">Parent Accounts</a>
        </div>
    </div>
</div>

</body>
</html>