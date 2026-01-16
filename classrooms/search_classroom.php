<?php

include_once "../controllers/ClassRoomController.php";

if(isset($_POST['teacherId'])){
    $teacherId = $_POST['teacherId'];
}
if(isset($_POST['data'])){
    $data = $_POST['data'];
}
if(isset($_POST['subject'])){
    $subject = $_POST['subject'];
}
if(isset($_POST['page'])){
    $page = $_POST['page'];
}
$classroomController = new ClassRoomController();
$totals = $classroomController->searchCount($teacherId,$data,$subject);

$output = "";
$no = 1;
$limit =10;

$classrooms = $classroomController->searchClassroom($teacherId,$data,$subject);
if(strlen($data) == 0 && strlen($subject) == 0){
    $start = ($page-1) * $limit;
    $classrooms = array_slice($classrooms,$start,$limit);
}
foreach($classrooms as $classroom){
    $output .= "<tr id=".$classroom['classroom_id'].">";
    $output .= "<td>".$no++."</td>";
    $output .= "<td>" .$classroom['classroomName']."</td>";
    $output .= "<td>". $classroom['subjectName']."</td>";
    $output .= "<td>
                <a href='edit_classroom.php?id=" .$classroom['classroom_id'] ."' class='btn btn-sm btn-outline-success'>
                    <i class='fa fa-edit'></i>
                </a>
                <button class='btn btn-sm btn-outline-danger classroom-delete'><i class='fa fa-trash'></i></button>
                </td>";
     $output .= "</tr>";
}
echo $output;
?>
