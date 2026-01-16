<?php
    include_once"../models/Attendance.php";
    class AttendanceController{
        public $attendance;
        public function __construct(){
            $this->attendance = new Attendance();
        }
        public function getAllAttendances(){
            $result = $this->attendance->getAllAttendances();
            return $result;
        }
        public function countAttendance(){
            $result = $this->attendance->count();
            return $result;
        }
        public function create($studentId,$classroomId,$date,$status){
           $result = $this->attendance->insert($studentId,$classroomId,$date,$status);
           return $result;
        }
        public function getAttendanceById($id){
            $result = $this->attendance->getAttendanceById($id);
            return $result;
        }
        public function updateAttendance($id,$date,$status){
            $result = $this->attendance->update($id,$date,$status);
            return $result;
        }
        public function deleteAttendance($id){
            $result = $this->attendance->delete($id);
            return $result;
        }
        public function searchAttendance($data){
            $result = $this->attendance->search($data);
            return $result;
        }
        public function searchCount($data){
            $result = $this->attendance->searchCount($data);
            return $result;
        }

        public function getAllAttendancesByTeacherId($teacherId){
            $result = $this->attendance->getAllAttendancesByTeacherId($teacherId);
            return $result;
        }
        public function getClassRoomNameAndSubjectByTeacherId($teacherId){
            $result = $this->attendance->getClassRoomNameAndSubjectByTeacherId($teacherId);
            return $result;
        }
        public function getAllAttendancesByClassroomId($classroomId,$teacherId){
            $result = $this->attendance->getAllAttendancesByClassroomId($classroomId,$teacherId);
            return $result;
        }



        public function getClassroomsByTeacherId($teacherId){
            $result = $this->attendance->getClassroomsByTeacherId($teacherId);
            return $result;
        }



        public function getAttendanceByClassroom($classroomId,$teacherId){
            $result = $this->attendance->getAllAttendancesByClassroomId($classroomId,$teacherId);
            return $result;
        }



        public function getClassroomsByTeacherIdAndClassroomId($classroomId,$teacherId){
            $result = $this->attendance->getClassroomsByTeacherIdAndClassroomId($classroomId,$teacherId);
            return $result;
        }



        public function getAllStudentByTeacherId($teacherId,$classroomId){
            $result = $this->attendance->getAllStudentByTeacherId($teacherId,$classroomId);
            return $result;
        }

        public function getLastInsertedAttendance(){
            $result=$this->attendance->getLastInsertedAttendance();
            return $result;
        }

        public function getAttendanceByMonthly($class_id){
            $result=$this->attendance->getAttendanceByMonthly($class_id);
            return $result;
        }

        public function getAttendanceByStudentAndDate($student_id,$date){
            $result=$this->attendance->getAttendanceByStudentAndDate($student_id,$date);
            return $result;
        }
     
    }
?>
