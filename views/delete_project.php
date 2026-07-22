<?php

require_once '../database.php';
require_once '../models/projectassignment.php';
require_once '../controllers/projectassignmentcontroller.php';

$db = new Database();
$projectModel = new ProjectAssignment($db);
$projectController = new ProjectController($projectModel);

$projectController->deleteProject($_GET['id']);
header('Location: display.php');
exit;
