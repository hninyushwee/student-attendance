<?php
    include_once("../includes/Database.php");
    class Subject{
        public $con;

        public function __construct(){
            $this->con = Database::connect();
            $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        public function insert($teacherId,$subject_name){
            if($this->con){
                $sql = "insert into subjects(teacher_id,subjectName) values(:teacherId,:subject_name)";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":teacherId",$teacherId);
                $statement->bindParam(":subject_name",$subject_name);
                $result = $statement->execute();
                if($result){
                    return $result;
                }else{
                    return false;
                }
            }else{
                return null;
            }
        }
        public function getAllSubject($teacherId){
            if($this->con){
                $sql = "select * from subjects
                        where subjects.teacher_id = :teacherId
                        and deleted_at is null
                        order by subject_id desc
                        ";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":teacherId",$teacherId);
                $result = $statement->execute();
                if($result){
                    return $statement->fetchAll();
                 }else{
                     return false;
                 }
            }else{
                return null;
            }
        }
        public function count($teacherId){
            if($this->con){
                $sql= "select count(subject_id) as count
                from subjects
                where subjects.teacher_id = :teacherId
                and deleted_at is null
                ";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":teacherId",$teacherId);
                $result = $statement->execute();
                if($result){
                    return $statement->fetchAll();
                 }else{
                     return false;
                 }
            }else{
                return null;
            }
        }
        public function getSubjectById($id){
            if($this->con){
                $sql = "select * from subjects where subject_id = :subject_id and deleted_at is null";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":subject_id",$id);
                $result =$statement->execute();
                if($result){
                    return $statement->fetch();
                }
                else{
                    return false;
                }

            }else{
                return null;
            }
        }
        public function update($id,$subject_name){
            if($this->con){
                $sql = "update subjects set subjectName = :subject_name where subject_id = :id";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":id",$id);
                $statement->bindParam(":subject_name",$subject_name);
                $result =$statement->execute();
                if($result){
                    return $result;
                }
                else{
                    return false;
                }

            }else{
                return null;
            }
        }
        public function delete($id){
            if($this->con){
                $today = new DateTime();
                $date = $today->format("Y-m-d H:i:s");
                $sql = "update subjects set deleted_at=:date where subject_id=:id";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":date",$date);
                $statement->bindParam(":id",$id);
                $result=$statement->execute();
                if($result){
                    return $result;
                }else{
                    return false;
                }
            }else{
                return null;
            }
        }
        public function search($teacherId,$data){
            if($this->con){
                $sql = "select * from subjects
                where teacher_id = :teacherId
                and subjectName like :data
                and deleted_at is null
                order by subject_id desc
                ";
                $statement =  $this->con->prepare($sql);
                $search_data = "%". $data ."%";
                $statement->bindParam(":teacherId", $teacherId);
                $statement->bindParam(":data", $search_data);
                $result = $statement->execute();
                if($result){
                    return  $statement->fetchAll();
                }else{
                    return null;
                }
            }else{
                return null;
            }
        }
        public function searchCount($teacherId,$data){
                if($this->con){
                    $sql = "select count(subject_id) as count
                    from subjects
                    where teacher_id = :teacherId
                    and subjectName like :data
                    and deleted_at is null
                    ";
                    $statement =  $this->con->prepare($sql);
                    $search_data = "%". $data ."%";
                    $statement->bindParam(":teacherId", $teacherId);
                    $statement->bindParam(":data", $search_data);
                    $result = $statement->execute();
                    if($result){
                        return $statement->fetchAll();
                    }else{
                        return null;
                    }
                }else{
                    return null;
                }
        }

    }
?>
