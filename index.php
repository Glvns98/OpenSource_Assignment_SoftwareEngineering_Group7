<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? AND project_name LIKE ? ORDER BY created_at DESC");
    $stmt->execute([$user_id, "%$search%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
}

$projects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Project Tracking</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <header>
        <h1>Project Tracking System</h1>
        <div>
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
            <a href="logout.php" style="margin-left: 20px;">Logout</a>
        </div>
    </header>

    <div class="container">
        <h2>Your Projects</h2>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <a href="add_project.php" class="btn">Add New Project</a>
            
            <form method="GET" action="" style="display: flex;">
                <input type="text" name="search" placeholder="Search by project name..." value="<?php echo htmlspecialchars($search); ?>" style="margin: 0; border-radius: 4px 0 0 4px; width: 250px;">
                <button type="submit" class="btn" style="border-radius: 0 4px 4px 0;">Search</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($projects) > 0): ?>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($project['project_name']); ?></td>
                            <td><?php echo htmlspecialchars($project['description']); ?></td>
                            <td class="status-<?php echo str_replace(' ', '-', $project['status']); ?>">
                                <?php echo htmlspecialchars($project['status']); ?>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($project['created_at'])); ?></td>
                            <td>
                                <a href="delete_project.php?id=<?php echo $project['id']; ?>" style="color: red; text-decoration: none;" onclick="return confirm('Are you sure you want to delete this project?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">No projects found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
