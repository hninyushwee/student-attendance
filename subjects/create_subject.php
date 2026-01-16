<?php
    include_once("../layouts/navbar.php");
    include_once("../controllers/SubjectController.php");

    if(!isset($_SESSION['id'])){
        header("location:../views/login.php");
    }else{
        $teacherId = $_SESSION['id'];
    }
    $subjectController = new SubjectController();

    if(isset($_POST['create'])){
        if(!empty($_POST['subject_name'])){
            $subject_name = $_POST['subject_name'];
            $result = $subjectController->createSubject($teacherId,$subject_name);
            if($result){
                header("location:subjects.php?msg=create_success");
            }
        }else{
            $error = "Please enter subject.";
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
                                <h4 class="text-center mt-4 mb-4">Create New Subject</h4>
                                <div class="row error">
                                </div>
                                <form action="" method="post">
                                    <div class="mt-3">
                                        <label for="subject_name" class="form-label">Subject Name</label>
                                        <input type="text" name="subject_name" id="subject_name" value ="<?= $subject_name ?? ''?>" class="form-control" placeholder="enter subject name.">
                                        <?php
                                            if(isset($error)){
                                        ?>
                                            <span class="text-danger"><?php echo $error?></span>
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
