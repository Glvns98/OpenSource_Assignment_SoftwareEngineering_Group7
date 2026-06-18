<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $project_name = trim($_POST['project_name']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    if (empty($project_name)) {
        $error = "Project name is required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO projects (user_id, project_name, description, status) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$_SESSION['user_id'], $project_name, $description, $status])) {
            $success = "Project recorded successfully.";
        } else {
            $error = "Failed to add project.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Project - Project Tracking</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <header>
        <h1>Project Tracking System</h1>
        <div>
            <a href="index.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </header>

    <div class="form-container">
        <h2>Record New Project</h2>
        <?php 
            if($error) echo "<p style='color:red;'>$error</p>"; 
            if($success) echo "<p style='color:green;'>$success</p>"; 
        ?>
        <form method="POST" action="">
            <label>Project Name *</label>
            <input type="text" name="project_name" required>
            
            <label>Description</label>
            <textarea name="description" rows="4"></textarea>
            
            <label>Status</label>
            <select name="status">
                <option value="Planning">Planning</option>
                <option value="In Progress">In Progress</option>
                <option value="Testing">Testing</option>
                <option value="Completed">Completed</option>
            </select>
            
            <button type="submit" class="btn">Save Project</button>
        </form>
    </div>
</body>
</html>
