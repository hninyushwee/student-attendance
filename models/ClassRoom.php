<?php
    include_once("../includes/Database.php");
    class ClassRoom{
        public $con;

        public function __construct(){
            $this->con = Database::connect();
            $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        public function getAllClass($teacherId){
            if($this->con){
                $sql = "select *, subjects.subjectName
                        from classrooms join subjects
                        where classrooms.subject_id = subjects.subject_id
                        and subjects.teacher_id = :teacherId
                        and subjects.deleted_at is null
                        and classrooms.deleted_at is null
                        order by classroom_id desc
                        ";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":teacherId",$teacherId);
                $result = $statement->execute();
                if($result){
                    return $statement->fetchAll();
                 }else{
                     return null;
                 }
            }
        }
        public function countClassroom($teacherId){
            if($this->con){
                $sql= "select count(classroom_id) as count
                from classrooms join subjects
                where classrooms.subject_id = subjects.subject_id
                and subjects.teacher_id = :teacherId
                and classrooms.deleted_at is null
                ";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":teacherId",$teacherId);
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
        public function insert($subject_id,$classroom_name){
            if($this->con){
                $sql = "insert into classrooms(subject_id,classroomName) values(:subject_id,:classroom_name)";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":subject_id",$subject_id);
                $statement->bindParam(":classroom_name",$classroom_name);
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
        public function getClassroomById($classroom_id){
            if($this->con){
                $sql = "select * from classrooms where classroom_id = :classroom_id and deleted_at is null";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":classroom_id",$classroom_id);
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
        public function update($classroom_id,$subject_id,$classroomName){
            if($this->con){
                $sql = "update classrooms set subject_id =:subject_id, classroomName = :classroomName where classroom_id = :classroom_id";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":classroom_id",$classroom_id);
                $statement->bindParam(":subject_id",$subject_id);
                $statement->bindParam(":classroomName",$classroomName);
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
                $sql = "update classrooms set deleted_at=:date where classroom_id=:id";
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
        public function search($teacherId,$data,$subject){
            if($this->con){
                $sql = "select * ,subjects.subjectName as subjectName
                from classrooms join subjects
                where classrooms.subject_id = subjects.subject_id
                and subjects.teacher_id = :teacherId
                and classrooms.classroomName like :data
                and classrooms.subject_id like :subject
                and subjects.deleted_at is null
                and classrooms.deleted_at is null
                order by classroom_id desc
                ";
                $statement =  $this->con->prepare($sql);
                $search_data = "%". $data ."%";
                $search_subject = "%" .$subject ."%";
                $statement->bindParam(":teacherId", $teacherId);
                $statement->bindParam(":data", $search_data);
                $statement->bindParam(":subject", $search_subject);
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
        public function searchCount($teacherId,$data,$subject){
                if($this->con){
                    $sql = "select count(classroom_id) as count
                    from classrooms join subjects
                    where classrooms.subject_id = subjects.subject_id
                    and subjects.teacher_id = :teacherId
                    and classrooms.subject_id like :subject
                    and classrooms.classroomName like :data
                    and classrooms.deleted_at is null
                    ";
                    $statement =  $this->con->prepare($sql);
                    $search_data = "%". $data ."%";
                    $search_subject ="%". $subject ."%";
                    $statement->bindParam(":teacherId", $teacherId);
                    $statement->bindParam(":data", $search_data);
                    $statement->bindParam(":subject", $search_subject);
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
