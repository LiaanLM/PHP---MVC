<?php

require_once '../database.php';
require_once '../models/users.php';
require_once  '../controllers/Usercontroller.php';

$db = new Database();
$userModel = new Users($db);
$userController = new Usercontroller($userModel);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $status = $_POST['status'];
    $password = $_POST['password'];

    $userController->createUser($name, $password, $role, $status);
    header("Location: display.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    
</head>
<body>
    <div class="container my-5">
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" placeholder="Name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <input type="text" class="form-control" name="role" placeholder="Role" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <input type="text" class="form-control" name="status" placeholder="Status" required>
            </div>
            <button type="submit" class="btn btn-primary">Create User</button>
            <a href="display.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>

