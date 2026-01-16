<?php
    include_once("../models/ClassRoom.php");
    class ClassRoomController{
        public $class;
        public function __construct(){
            $this->class = new ClassRoom();
        }
        public function getAllClass($teacherId){
           $result = $this->class->getAllClass($teacherId);
           return $result;
        }
        public function countClassroom($teacherId){
            $result = $this->class->countClassroom($teacherId);
            return $result;
        }
        public function createClassroom($subject_id,$classroom_name){
            $result = $this->class->insert($subject_id,$classroom_name);
            return $result;
        }
        public function getClassroomById($classroom_id){
            $result = $this->class->getClassroomById($classroom_id);
            return $result;
        }
        public function updateClassroom($classroom_id,$subject_id,$classroomName){
            $result = $this->class->update($classroom_id,$subject_id,$classroomName);
            return $result;
        }
        public function deleteClassroom($id){
            $result = $this->class->delete($id);
            return $result;
        }
        public function searchClassroom($teacerId,$data,$subject){
            $result = $this->class->search($teacerId,$data,$subject);
            return $result;
        }
        public function searchCount($teacerId,$data,$subject){
            $result = $this->class->searchCount($teacerId,$data,$subject);
            return $result;
        }

    }
?>
