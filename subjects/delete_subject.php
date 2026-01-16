<?php
    include_once "../controllers/SubjectController.php";
    $id = $_POST['id'];

    $subjectController =new SubjectController();
    $result = $subjectController->deleteSubject($id);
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
