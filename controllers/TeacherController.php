<?php
include_once "../models/Teacher.php";

class TeacherController {
    public $teacher;

    public function __construct() {
        $this->teacher = new Teacher();
    }

    // Method for teacher login
    public function login($email, $password) {
        // Assuming the Teacher model has a method named `login` for authentication
        $result = $this->teacher->login($email, $password);
        return $result; // true if login is successful, false otherwise
    }

    public function register($name,$email,$phone,$password){
        $result = $this->teacher->create($name,$email,$phone,$password);
        return $result;
    }
    public function getAllTeachers() {
        $result = $this->teacher->getAllTeachers();
        return $result;
    }

    public function getTeacherById($id) {
        $result = $this->teacher->getTeacherById($id);
        return $result;
    }

    // Additional methods can be added as needed

    public function getTeacherByEmail($email) {
        $result = $this->teacher->getTeacherByEmail($email);
        return $result;
    }
}
?>
