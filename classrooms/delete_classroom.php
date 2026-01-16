<?php
    include_once "../controllers/ClassRoomController.php";
    $id = $_POST['id'];

    $classRoomController =new ClassRoomController();
    $result = $classRoomController->deleteClassroom($id);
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
