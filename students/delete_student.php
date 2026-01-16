<?php
    include_once "../controllers/StudentController.php";
    $id = $_POST['id'];

    $attendanceController =new StudentController();
    $result = $attendanceController->deleteStudent($id);
    if($result){
        $data = array(
            "status" => "true"
        );
        echo json_encode($data);
    }else{
        $data = array(
            "status" => "false"
        );
        echo json_encode($data);
    }
?>
