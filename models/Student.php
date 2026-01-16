<?php
    include_once("../includes/Database.php");
    class Student{
        public $con;

        public function __construct(){
            $this->con = Database::connect();
            $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        public function getAllStudent($teacherId){
            if($this->con){
               $sql = "select students.* ,classrooms.classroomName, subjects.subjectName
                        from students, classrooms, subjects
                        where students.classroom_id = classrooms.classroom_id
                        and classrooms.subject_id = subjects.subject_id
                        and subjects.teacher_id = :teacherId
                        and students.deleted_at is null
                        and classrooms.deleted_at is null
                        and subjects.deleted_at is null
                        order by students.student_id desc
                    ";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":teacherId",$teacherId);
                $result = $statement->execute();
                if($result){
                   $students = $statement->fetchAll();
                   return $students;
                }
            }else{
                return null;
            }
        }
        public function count($teacherId){
            if($this->con){
                $sql= "select count(student_id) as count
                        from students, classrooms, subjects
                        where students.classroom_id = classrooms.classroom_id
                        and classrooms.subject_id = subjects.subject_id
                        and subjects.teacher_id = :teacherId
                        and students.deleted_at is null
                        and classrooms.deleted_at is null
                        and subjects.deleted_at is null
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
        public function insert($teacherId,$classroomId,$rollNo,$name,$email,$phone,$gender,$photo,$address){
            if($this->con){
                $sql = "insert into
                students(teacher_id,classroom_id,rollNo,studentName,email,phone,gender,photo,address)
                values (:teacherId,:classroomId,:rollNo,:name,:email,:phone,:gender,:photo,:address)";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":teacherId",$teacherId);
                $statement->bindParam(":classroomId",$classroomId);
                $statement->bindParam(":rollNo",$rollNo);
                $statement->bindParam(":name",$name);
                $statement->bindParam(":email",$email);
                $statement->bindParam(":phone",$phone);
                $statement->bindParam(":gender",$gender);
                $statement->bindParam(":photo",$photo);
                $statement->bindParam(":address",$address);
                $result = $statement->execute();
                return $result;
            }else{
                return null;
            }
        }
        public function getStudentById($id){
            if($this->con){
                $sql= "select * , classroomName
                from students join classrooms
                where students.classroom_id = classrooms.classroom_id
                and students.student_id = :id
                ";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":id",$id);
                $result = $statement->execute();
                if($result){
                    return $statement->fetch();
                 }else{
                     return null;
                 }
            }else{
                return null;
            }
        }
        public function update($id,$classroomId,$rollNo,$name,$email,$phone,$gender,$photo,$address){
            if($this->con){
                $sql = "update students set classroom_id=:classroomId,rollNo=:rollNo, studentName=:name, email=:email,
                phone=:phone, gender=:gender,photo=:photo,address=:address where student_id=:id";
                $statement=$this->con->prepare($sql);
                $statement->bindParam(":id",$id);
                $statement->bindParam(":classroomId",$classroomId);
                $statement->bindParam(":rollNo",$rollNo);
                $statement->bindParam(":name",$name);
                $statement->bindParam(":email",$email);
                $statement->bindParam(":phone",$phone);
                $statement->bindParam(":gender",$gender);
                $statement->bindParam(":photo",$photo);
                $statement->bindParam(":address",$address);
                $result=$statement->execute();
                if($result){
                    return $result;
                }else{
                    return null;
                }
            }else{
                return null;
            }
        }
        public function delete($id){
            if($this->con){
                $today = new DateTime();
                $date = $today->format("Y-m-d H:i:s");
                $sql = "update students set deleted_at=:date where student_id=:id";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":date",$date);
                $statement->bindParam(":id",$id);
                $result=$statement->execute();
                return $result;
            }else{
                return null;
            }
        }
        public function search($teacherId,$data,$gender,$classroom){
            if($this->con){
                $sql = "select students.* ,classrooms.classroomName, subjects.subjectName
                        from students, classrooms, subjects
                        where students.classroom_id = classrooms.classroom_id
                        and classrooms.subject_id = subjects.subject_id
                        and subjects.teacher_id = :teacherId
                        and students.studentName like :data
                        and students.gender like :gender
                        and classrooms.classroom_id like :classroom
                        and students.deleted_at is null
                        and classrooms.deleted_at is null
                        and subjects.deleted_at is null
                        order by students.student_id desc
                         ";
                $statement = $this->con->prepare($sql);
                $search_data = "%". $data ."%";
                $search_gender = $gender ."%";
                $search_classroom = "%". $classroom ."%";
                $statement->bindParam(":teacherId",$teacherId);
                $statement->bindParam(":data", $search_data);
                $statement->bindParam(":gender", $search_gender);
                $statement->bindParam(":classroom", $search_classroom);
                $result = $statement->execute();
                if($result){
                    return $statement->fetchAll();
                }
            }else{
                return null;
            }
        }
        public function searchCount($teacherId,$data,$gender,$classroom){
                if($this->con){
                    $sql = "select count(student_id) as count
                        from students, classrooms, subjects
                        where students.classroom_id = classrooms.classroom_id
                        and classrooms.subject_id = subjects.subject_id
                        and subjects.teacher_id = :teacherId
                        and students.studentName like :data
                        and students.gender like :gender
                        and classrooms.classroom_id like :classroom
                        and students.deleted_at is null
                        and classrooms.deleted_at is null
                        and subjects.deleted_at is null
                    ";
                    $statement =  $this->con->prepare($sql);
                    $search_data = "%". $data ."%";
                    $search_gender = $gender ."%";
                    $search_classroom = "%". $classroom ."%";
                    $statement->bindParam(":teacherId", $teacherId);
                    $statement->bindParam(":data", $search_data);
                    $statement->bindParam(":gender", $search_gender);
                    $statement->bindParam(":classroom", $search_classroom);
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
        public function getAllStudentByTeacherId($teacherId){
            if($this->con){
                $sql = "select * from students
                        where teacher_id = :teacherId
                        and deleted_at is null
                        order by student_id desc";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":teacherId", $teacherId);
                $result = $statement->execute();

                if($result){
                    return $statement->fetchAll(); // Fetch all students for the given teacher
                }else{
                    return null; // If query execution fails
                }
            }else{
                return null; // If database connection fails
            }
        }

        public function getAllStudentByClassroomId($classroomId) {
            if ($this->con) {
                $sql = "SELECT * FROM students
                        WHERE classroom_id = :classroomId
                        AND deleted_at IS NULL
                        ORDER BY student_id DESC";
                $statement = $this->con->prepare($sql);
                $statement->bindParam(":classroomId", $classroomId);
                $result = $statement->execute();

                if ($result) {
                    return $statement->fetchAll(); // Fetch all students for the given classroom
                } else {
                    return null; // If query execution fails
                }
            } else {
                return null; // If database connection fails
            }
        }


    }

?>
