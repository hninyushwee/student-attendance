<?php
    include_once("../models/Student.php");
    class StudentController{
        public $student;
        public function __construct(){
            $this->student = new Student();
        }
        public function getAllStudent($teacherId){
            $result = $this->student->getAllStudent($teacherId);
            return $result;
        }
        public function countStudent($teacherId){
            $result = $this->student->count($teacherId);
            return $result;
        }
        public function create($teacherId,$classroomId,$rollNo,$name,$email,$phone,$gender,$photo,$address){
           $result = $this->student->insert($teacherId,$classroomId,$rollNo,$name,$email,$phone,$gender,$photo,$address);
           return $result;
        }
        public function getStudentById($id){
            $result = $this->student->getStudentById($id);
            return $result;
        }
        public function updateStudent($id,$classroomId,$rollNo,$name,$email,$phone,$gender,$photo,$address){
            $result = $this->student->update($id,$classroomId,$rollNo,$name,$email,$phone,$gender,$photo,$address);
            return $result;
        }
        public function deleteStudent($id){
            $result = $this->student->delete($id);
            return $result;
        }
        public function searchStudent($teacerId,$data,$gender,$classroom){
            $result = $this->student->search($teacerId,$data,$gender,$classroom);
            return $result;
        }
        public function searchCount($teacerId,$data,$gender,$classroom){
            $result = $this->student->searchCount($teacerId,$data,$gender,$classroom);
            return $result;
        }

        public function getAllStudentByTeacherId($id){
            $result = $this->student->getAllStudentByTeacherId($id);
            return $result;
        }

        //
        public function getAllStudentByClassroomId($id){
            $result = $this->student->getAllStudentByClassroomId($id);
            return $result;
        }
    }
?>
