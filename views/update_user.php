<?php

require_once '../database.php';
require_once '../models/users.php';
require_once '../controllers/usercontroller.php';

$db = new Database();
$userModel = new Users($db);
$userController = new Usercontroller($userModel);

if (!isset($_GET['id'])) {
    header('Location: display.php');
    exit;
}

$id = $_GET['id'];
$user = $userController->getUserByID($id);

if (!$user) {
    header('Location: display.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    $userController->updateUser($id, $name, $role, $status);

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
    <title>Update User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

</head>
<body>
    <div class="container my-5">
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="<?php echo $user['name']; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <input type="text" name="role" value="<?php echo $user['role']; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <input type="text" name="status" value="<?php echo $user['status']; ?>" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Update User</button>
            <a href="display.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>