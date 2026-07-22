<?php
require_once '../database.php';
require_once '../models/users.php';
require_once '../controllers/usercontroller.php';

$db = new Database();
$userModel = new Users($db);
$userController = new Usercontroller($userModel);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    $role = trim($_POST['role']);
    $status = $_POST['status'];

    $userController->createUser($name, $password, $role, $status);
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register User</title>
    </head>
    <body>
        <h2>Register User</h2>
        <form action="" method="POST">
            <p><input type="text" name="name" placeholder="Name" required></p>
            <p><input type="password" name="password" placeholder="Password" required></p>
            <p><input type="text" name="role" placeholder="Role" required></p>
            <p><input type="text" name="status" placeholder="Status" required></p>
            <p><button type="submit">Create User</button></p>
        </form>
    </body>
</html>