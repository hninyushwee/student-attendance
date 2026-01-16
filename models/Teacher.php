<?php
include_once("../includes/Database.php");

class Teacher {
    public $con;

    public function __construct() {
        $this->con = Database::connect();
        $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // Validate teacher login by email and password
    public function login($email, $password) {
        if ($this->con) {
            $sql = "SELECT * FROM teachers WHERE email = :email AND deleted_at IS NULL LIMIT 1";
            $statement = $this->con->prepare($sql);
            $statement->bindParam(":email", $email);
            $result = $statement->execute();

            if ($result) {
                $teacher = $statement->fetch(PDO::FETCH_ASSOC);
                if ($teacher) {
                    // Verify the password
                    if (password_verify($password,$teacher['password'])) {
                        return $teacher; // Return the teacher data on successful login
                    } else {
                        return null; // Incorrect password
                    }
                } else {
                    return null; // Teacher not found
                }
            } else {
                return null; // Query failed
            }
        } else {
            return null; // Database connection failed
        }
    }

    public function create($name, $email, $phone,$password){
        if ($this->con) {
            $sql = "INSERT INTO teachers(userName,email,phone,password) VALUES (:name,:email,:phone,:password)";
            $statement = $this->con->prepare($sql);
            $statement->bindParam(":name",$name);
            $statement->bindParam(":email",$email);
            $statement->bindParam(":phone",$phone);
            $statement->bindParam(":password",$password);
            $result = $statement->execute();
            return $result;
        } else {
            return null;
        }
    }
    // Get all teachers (optional, can be used for other functionalities)
    public function getAllTeachers() {
        if ($this->con) {
            $sql = "SELECT * FROM teachers WHERE deleted_at IS NULL ORDER BY teacher_id DESC";
            $statement = $this->con->prepare($sql);
            $result = $statement->execute();
            if ($result) {
                return $statement->fetchAll();
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    // Get teacher by ID (optional, can be used for other functionalities)
    public function getTeacherById($id) {
        if ($this->con) {
            $sql = "SELECT * FROM teachers WHERE teacher_id = :id AND deleted_at IS NULL";
            $statement = $this->con->prepare($sql);
            $statement->bindParam(":id", $id);
            $result = $statement->execute();
            if ($result) {
                return $statement->fetch();
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    // Get teacher by email
    public function getTeacherByEmail($email) {
        if ($this->con) {
            $sql = "SELECT * FROM teachers WHERE email = :email AND deleted_at IS NULL";
            $statement = $this->con->prepare($sql);
            $statement->bindParam(":email", $email);
            $result = $statement->execute();
            if ($result) {
                return $statement->fetch(PDO::FETCH_ASSOC); // Return the teacher data if found
            } else {
                return null; // Query failed
            }
        } else {
            return null; // Database connection failed
        }
    }
}
?>
