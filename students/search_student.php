<?php

include_once "../controllers/StudentController.php";

if(isset($_POST['teacherId'])){
    $teacherId = $_POST['teacherId'];
}
if(isset($_POST['data'])){
    $data = $_POST['data'];
}
if(isset($_POST['gender'])){
    $gender = $_POST['gender'];
}
if(isset($_POST['classroom'])){
    $classroom = $_POST['classroom'];
}
if(isset($_POST['page'])){
    $page = $_POST['page'];
}
$attendanceController = new StudentController();
$totals = $attendanceController->searchCount($teacherId,$data,$gender,$classroom);

$output = "";
$no = 1;
$limit =10;

$students = $attendanceController->searchStudent($teacherId,$data,$gender,$classroom);
if(strlen($data) == 0 && strlen($gender) == 0 && strlen($classroom) == 0){
    $start = ($page-1) * $limit;
    $students = array_slice($students,$start,$limit);
}
foreach($students as $student){
    $output .= "<tr id=".$student['student_id'].">";
    $output .= "<td>".$no++."</td>";
    $output .= "<td>
                <img src='../images/".$student['photo']."' alt='image' class='img-fluid rounded mx-auto d-block'></td>";
    $output .= "<td>" .$student['rollNo']."</td>";
    $output .= "<td>" .$student['studentName']."</td>";
    $output .= "<td>" .$student['email']."</td>";
    $output .= "<td>" .$student['phone']."</td>";
    $output .= "<td>" .$student['gender']."</td>";
    $output .= "<td>" .$student['classroomName']. " - ". $student['subjectName']."</td>";
    $output .= "<td>
                <a href='student_details.php?id=" .$student['student_id']. "' class='btn btn-sm btn-info'>
                    <i class='fa fa-eye'></i>
                </a>
                <a href='edit_student.php?id=" .$student['student_id'] ."' class='btn btn-sm btn-success'>
                    <i class='fa fa-edit'></i>
                </a>
                <button class='btn btn-sm btn-danger btnDelete'><i class='fa fa-trash'></i></button>
                </td>";
     $output .= "</tr>";
}
echo $output;
?>
