<?php
    include_once("../layouts/navbar.php");
    include_once("../controllers/SubjectController.php");
    include_once("../controllers/ClassRoomController.php");

    if(!isset($_SESSION['id'])){
        header("location:../views/login.php");
    }else{
        $teacherId = $_SESSION['id'];
    }
    $classroom_id = $_GET['id'];
    $subjectController = new SubjectController();
    $subjects = $subjectController->getAllSubject($teacherId);
    $classroomController = new ClassRoomController();
    $classroom = $classroomController->getClassroomById($classroom_id);

    if(isset($_POST['update'])){
        $subjectId = $_POST['subject'];
        if(!empty($_POST['classroom_name'])){
            $classroom_name = $_POST['classroom_name'];
        }else{
            $error = "Please enter classroom name.";
        }
        if(empty($error)){
            $result = $classroomController->updateClassroom($classroom_id,$subjectId,$classroom_name);
            if($result){
                header("location:classrooms.php?msg=update_success");
            }
        }
    }


?>
<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php") ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid p-5">
                <div class="row container">
                    <div class="col-md-3"></div>
                    <div class="col-md-6 h-100">
                        <div class="card">
                            <div class="px-5 py-2">
                                <h4 class="text-center mt-4 mb-4">Edit Classroom</h4>
                                <div class="row error">
                                </div>
                                <form action="" method="post">
                                    <div class="mt-3">
                                        <label for="subject" class="form-label">Subject</label>
                                        <select name="subject" id="subject" class="form-select">
                                            <option value="" selected disabled>Choose Subject</option>
                                            <?php
                                                foreach($subjects as $subject){
                                            ?>
                                                <option value="<?= $subject['subject_id']?>" <?php if(!empty($classroom['subject_id']) && $classroom['subject_id']== $subject['subject_id']) echo "selected"?>> <?php echo $subject['subjectName'] ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mt-3">
                                        <label for="clasroom_name" class="form-label">Classroom Name</label>
                                        <input type="text" name="classroom_name" id="classroom_name" value ="<?php echo isset($classroom_name) ? $classroom_name : $classroom['classroomName']?>" class="form-control" placeholder="enter classroom name.">
                                        <?php
                                            if(isset($error)){
                                        ?>
                                            <span class="text-danger"><?php echo $error ?></span>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                    <div class="my-4 d-flex justify-content-center">
                                        <button class="btn btn-dark btn-default px-3" name="update">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="classrooms.php" class="btn btn-dark">&laquo; Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
<?php
    include("../layouts/footer.php");
?>
