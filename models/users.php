<?php

class Users {
    private $db;
    private $table = 'users';

    public function __construct($db){
        $this->db = $db;
    }

    public function getAllUsers(){
        $query = "SELECT * FROM users";
        $result = $this->db->getConnection()->query($query);

        if ($result->num_rows > 0){
            return $result->fetch_all(MYSQLI_ASSOC);
        } else {
            return [];
        }
    }

    public function getUserByID($id){
        $query = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("i", $id); 
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0){
            return $result->fetch_assoc();
        } else {
            return null;
        }
    }

    // added password in the insert
    public function createUser($name, $password, $role, $status){
        $query = "INSERT INTO users (Name, Password, Role, Status) VALUES (?,?,?,?)";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("sssi", $name, $password, $role, $status);
        $stmt->execute();
    }

    public function updateUser($id, $name, $role, $status){
        $query = "UPDATE users SET name=?, role=?, status=? WHERE id=?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("sssi", $name, $role, $status, $id);
        return $stmt->execute();
    }

    public function deleteUser($id){
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // fetches all usernames and check the database contains the username inputted in login
    public function getUserByUsername($username){
        $query = "SELECT * FROM users WHERE Name = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0){
            return $result->fetch_assoc();
        } else {
            return null;
        }
    }
}