<?php

class ProjectController {
    private $projectModel;

    public function __construct($projectModel) {
        $this->projectModel = $projectModel;
    }

    public function getAllProjects() {
        return $this->projectModel->getAllProjects();
    }

    public function getProjectById($id) {
        return $this->projectModel->getProjectById($id);
    }

    public function createProject($projectName, $projectDescription, $projectLocation) {
        return $this->projectModel->createProject($projectName, $projectDescription, $projectLocation);
    }

    public function updateProject($id, $projectName, $projectDescription, $projectLocation) {
        return $this->projectModel->updateProject($id, $projectName, $projectDescription, $projectLocation);
    }

    public function deleteProject($id) {
        return $this->projectModel->deleteProject($id);
    }
}