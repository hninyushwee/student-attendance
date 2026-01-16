<?php
    include_once("../models/Subject.php");
    class SubjectController{
        public $class;
        public function __construct(){
            $this->class = new Subject();
        }
        public function createSubject($teacherId,$subject_name){
            $result = $this->class->insert($teacherId,$subject_name);
            return $result;
        }
        public function getAllSubject($teacherId){
           $result = $this->class->getAllSubject($teacherId);
           return $result;
        }
        public function countSubject($teacherId){
            $result = $this->class->count($teacherId);
            return $result;
        }
        public function getSubjectById($id){
            $result = $this->class->getSubjectById($id);
            return $result;
        }
        public function updateSubject($id,$subject_name){
            $result = $this->class->update($id,$subject_name);
            return $result;
        }
        public function deleteSubject($id,){
            $result = $this->class->delete($id);
            return $result;
        }
        public function searchSubject($teacerId,$data){
            $result = $this->class->search($teacerId,$data);
            return $result;
        }
        public function searchCount($teacerId,$data){
            $result = $this->class->searchCount($teacerId,$data);
            return $result;
        }
    }
?>
