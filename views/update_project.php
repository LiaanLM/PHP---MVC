<?php

require_once '../database.php';
require_once '../models/projectassignment.php';
require_once '../controllers/projectassignmentcontroller.php';

$db = new Database();
$projectModel = new ProjectAssignment($db);
$projectController = new ProjectController($projectModel);

if (!isset($_GET['id'])) {
    header('Location: display.php');
    exit;
}

$id = $_GET['id'];
$project = $projectController->getProjectById($id);

if (!$project) {
    header('Location: display.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $projectName = $_POST['project_name'];
    $projectDescription = $_POST['project_description'];
    $projectLocation = $_POST['project_location'];

    $projectController->updateProject($id, $projectName, $projectDescription, $projectLocation);
    header('Location: display.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container my-5">
        <h2>Edit Project</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Project Name</label>
                <input type="text" class="form-control" name="project_name" value="<?php echo htmlspecialchars($project['project_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" class="form-control" name="project_description" value="<?php echo htmlspecialchars($project['project_description']); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Location</label>
                <input type="text" class="form-control" name="project_location" value="<?php echo htmlspecialchars($project['project_location']); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update Project</button>
            <a href="display.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
