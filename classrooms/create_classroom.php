<?php
    include_once("../layouts/navbar.php");
    include_once("../controllers/SubjectController.php");
    include_once("../controllers/ClassRoomController.php");

    if(!isset($_SESSION['id'])){
        header("location:../views/login.php");
    }else{
        $teacherId = $_SESSION['id'];
    }
    $subjectController = new SubjectController();
    $subjects = $subjectController->getAllSubject($teacherId);

    $error = [];
    if(isset($_POST['create'])){
        if(!empty($_POST['subject'])){
            $subjectId = $_POST['subject'];
        }else{
            $error['subject'] = "Please choose subject.";
        }
        if(!empty($_POST['classroom_name'])){
            $classroom_name = $_POST['classroom_name'];
        }else{
            $error['classroom'] = "Please enter classroom name.";
        }
        if(empty($error)){
            $classroomController = new ClassRoomController();
            $result = $classroomController->createClassroom($subjectId,$classroom_name);
            if($result){
                header("location:classrooms.php?msg=create_success");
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
                        <div class="row px-2">
                        <?php if(empty($subjects)){ ?>
                        <span class="alert alert-warning">Firstly, You must create subject.</span>
                        <?php } ?>
                        </div>
                        <div class="card">
                            <div class="px-5 py-2">
                                <h4 class="text-center mt-4 mb-4">Create New Classroom</h4>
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
                                                <option value="<?= $subject['subject_id']?>" <?php if(isset($subjectId)) echo "selected"; ?> ><?php echo $subject['subjectName'] ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                        <?php
                                            if(!empty($error['subject'])){
                                        ?>
                                            <span class="text-danger"><?php echo $error['subject'] ?></span>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                    <div class="mt-3">
                                        <label for="clasroom_name" class="form-label">Classroom Name</label>
                                        <input type="text" name="classroom_name" id="classroom_name" value ="<?= $classroom_name ?? ''?>" class="form-control" placeholder="enter classroom name.">
                                        <?php
                                            if(!empty($error['classroom'])){
                                        ?>
                                            <span class="text-danger"><?php echo $error['classroom'] ?></span>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                    <div class="my-4 d-flex justify-content-center">
                                        <button class="btn btn-dark btn-default px-3" name="create">Create</button>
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
