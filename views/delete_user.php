<?php

require_once '../database.php';
require_once '../models/users.php';
require_once '../controllers/Usercontroller.php';

$db = new Database();
$userModel = new Users($db);
$userController = new Usercontroller($userModel);

$userController->deleteUser($_GET['id']);
header('Location: display.php');
exit;

