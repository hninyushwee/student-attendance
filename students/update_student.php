<?php

    include_once("../controllers/StudentController.php");

    $studentId = $_POST['studentId'];
    $teacherId = $_POST['teacherId'];

    $attendanceController = new StudentController();
    $students = $attendanceController->getAllStudent($teacherId);
    $result= $attendanceController->getStudentById($studentId);

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $rollNo = $_POST['rollNo'];
    $gender = $_POST['gender'];
    $classroomId = $_POST['classroom'];
    $address = $_POST['address'];
    $photo = $result['photo'];
    // Check email has already exit

    $email_error = false;
    $data = [];
    foreach($students as $student){
        if($student['email'] === $email && $email !== $result['email']){
            $email_error = true;
            $data['status'] = "email_error";
            echo json_encode($data);
        }
    }
    if($email_error === false){
        // Check image is not empty
        if(isset($_FILES['image']) && !empty($_FILES['image']['name'])){
            $dir = "../images/";
            $temp = explode(".",$_FILES['image']['name']);
            $date = new DateTime();
            $current_date = $date->getTimestamp();
            $file_name = $temp[0] . $current_date;
            $update_name = $file_name.".".$temp[1];
            move_uploaded_file($_FILES['image']['tmp_name'], $dir.$update_name);
            $photo = $update_name;
        }
        $new_student = $attendanceController->updateStudent($studentId,$classroomId,$rollNo,$name,$email,$phone,$gender,$photo,$address);
        if(!is_null($new_student)){
            $data['status'] = "update_success";
            echo json_encode($data);
        }else{
            $data['status'] = "fail";
            echo json_encode($data);
        }
    }

?>
