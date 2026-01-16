<?php

    include_once("../controllers/TeacherController.php");

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $hash_pass = password_hash($password,PASSWORD_BCRYPT);
    $teacherController = new TeacherController();
    $teachers = $teacherController->getAllTeachers();

    $email_error = false;
    $data = [];
    foreach($teachers as $teacher){
        if($teacher['email'] === $email){
            $email_error = true;
            $data['status'] = "email_error";
            echo json_encode($data);
        }
    }
    if($email_error === false){
        $user = $teacherController->register($name,$email,$phone,$hash_pass);
        if(!is_null($user)){
            $data['status'] = "register_success";
            echo json_encode($data);
        }else{
            $data['status'] = "fail";
            echo json_encode($data);
        }
    }
?>
