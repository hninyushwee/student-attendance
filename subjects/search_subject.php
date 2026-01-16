<?php

include_once "../controllers/SubjectController.php";

if(isset($_POST['teacherId'])){
    $teacherId = $_POST['teacherId'];
}
if(isset($_POST['data'])){
    $data = $_POST['data'];
}
if(isset($_POST['page'])){
    $page = $_POST['page'];
}
$subjectController = new SubjectController();
$totals = $subjectController->searchCount($teacherId,$data);

$output = "";
$no = 1;
$limit =10;

$subjects = $subjectController->searchSubject($teacherId,$data);
if(strlen($data) == 0){
    $start = ($page-1) * $limit;
    $subjects = array_slice($subjects,$start,$limit);
}
foreach($subjects as $subject){
    $output .= "<tr id=".$subject['subject_id'].">";
    $output .= "<td>".$no++."</td>";
    $output .= "<td>". $subject['subjectName']."</td>";
    $output .= "<td>
                <a href='subjects.php?id=" .$subject['subject_id'] ."' class='btn btn-sm btn-outline-success'>
                    <i class='fa fa-edit'></i>
                </a>
                <button class='btn btn-sm btn-outline-danger subject-delete'><i class='fa fa-trash'></i></button>
                </td>";
     $output .= "</tr>";
}
echo $output;
?>
