<?php
class ProjectAssignment {
    private $db;
    private $table = 'project_assignment';

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllProjects() {
        $query = "SELECT * FROM {$this->table}";
        $result = $this->db->getConnection()->query($query);
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        } else {
            return [];
        }
    }

    public function getProjectById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        } else {
            return null;
        }
    }

    public function createProject($projectName, $projectDescription, $projectLocation) {
        $query = "INSERT INTO {$this->table} (project_name, project_description, project_location) VALUES (?, ?, ?)";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("sss", $projectName, $projectDescription, $projectLocation);
        return $stmt->execute();
    }

    public function updateProject($id, $projectName, $projectDescription, $projectLocation) {
        $query = "UPDATE {$this->table} SET project_name = ?, project_description = ?, project_location = ? WHERE id = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("sssi", $projectName, $projectDescription, $projectLocation, $id);
        return $stmt->execute();
    }

    public function deleteProject($id) {
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}