<?php

class UserController{
    private $userModel;

    public function __construct($userModel){
        $this->userModel = $userModel;
    }

    public function getAllUsers(){
        return $this->userModel->getAllUsers();
    }

    public function getUserByID($id){
        return $this->userModel->getUserById($id);
    }

    // added password in this function
    public function createUser($name, $password, $role, $status){
        return $this->userModel->createUser($name, $password, $role, $status);
    }

    public function updateUser($id, $name, $role, $status){
        return $this->userModel->updateUser($id, $name, $role, $status);
    }

    public function deleteUser($id){
        return $this->userModel->deleteUser($id);
    }

    // function for the new login page
    public function getUserByUsername($username){
        return $this->userModel->getUserByUsername($username);
    }
}