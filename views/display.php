<?php

require_once '../database.php';
require_once '../models/users.php';
require_once '../models/projectassignment.php';
require_once '../controllers/Usercontroller.php';
require_once '../controllers/projectassignmentcontroller.php';

$db = new Database();
$userModel = new Users($db);
$userController = new Usercontroller($userModel);
$users = $userController->getAllUsers();

$projectModel = new ProjectAssignment($db);
$projectController = new ProjectController($projectModel);
$projects = $projectController->getAllProjects();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>User Management</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container my-5">
        <div class="row">

            <div class="col">
                <h2>User Management</h2>
                <h5>User List</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['role']); ?></td>
                                <td><?php echo htmlspecialchars($user['status']); ?></td>
                                <td>
                                    <a class="btn btn-primary btn-sm" href="update_user.php?id=<?php echo $user['id']; ?>">Edit</a>
                                    <a class="btn btn-danger btn-sm" href="delete_user.php?id=<?php echo $user['id']; ?>">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <a class="btn btn-success btn-sm" href="add_user.php">Add User</a>
            </div>

            <div class="col-auto">
                <div style="width: 1px; background-color: #dee2e6; height: 100%;"></div>
            </div>

            <div class="col">
                <h2>Project Management</h2>
                <h5>Project List</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $project): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($project['id']); ?></td>
                                <td><?php echo htmlspecialchars($project['project_name']); ?></td>
                                <td><?php echo htmlspecialchars($project['project_description']); ?></td>
                                <td><?php echo htmlspecialchars($project['project_location']); ?></td>
                                <td>
                                    <a class="btn btn-primary btn-sm" href="update_project.php?id=<?php echo $project['id']; ?>">Edit</a>
                                    <a class="btn btn-danger btn-sm" href="delete_project.php?id=<?php echo $project['id']; ?>">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <a class="btn btn-success btn-sm" href="add_project.php">Add Project</a>
            </div>
        </div>
    </div>
</body>
</html>